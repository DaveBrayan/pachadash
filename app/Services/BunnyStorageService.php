<?php

namespace App\Services;

use App\Models\SystemSetting;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;

class BunnyStorageService
{
    public const DEFAULT_HOST = 'https://storage.bunnycdn.com';

    public function getConfig(array $overrides = []): array
    {
        $saved = SystemSetting::getAllFlat();

        $enabled = array_key_exists('bunny_enabled', $overrides)
            ? filter_var($overrides['bunny_enabled'], FILTER_VALIDATE_BOOLEAN)
            : (($saved['bunny_enabled'] ?? '0') === '1');

        $zone = trim((string) ($overrides['bunny_storage_zone'] ?? $saved['bunny_storage_zone'] ?? ''));
        $apiKey = trim((string) ($overrides['bunny_api_key'] ?? ''));
        if ($apiKey === '') {
            $apiKey = trim((string) ($saved['bunny_api_key'] ?? ''));
        }

        $host = trim((string) ($overrides['bunny_storage_host'] ?? $saved['bunny_storage_host'] ?? self::DEFAULT_HOST));
        if ($host === '') {
            $host = self::DEFAULT_HOST;
        }
        if (!str_starts_with($host, 'http://') && !str_starts_with($host, 'https://')) {
            $host = 'https://' . $host;
        }
        $host = rtrim($host, '/');

        $basePath = $this->normalizePath((string) ($overrides['bunny_base_path'] ?? $saved['bunny_base_path'] ?? 'PachaDash'));

        return [
            'enabled' => $enabled,
            'storage_zone' => $zone,
            'api_key' => $apiKey,
            'storage_host' => $host,
            'base_path' => $basePath,
        ];
    }

    public function isConfigured(?array $config = null): bool
    {
        $cfg = $config ?? $this->getConfig();
        return $cfg['storage_zone'] !== '' && $cfg['api_key'] !== '' && $cfg['storage_host'] !== '';
    }

    public function isEnabled(?array $config = null): bool
    {
        $cfg = $config ?? $this->getConfig();
        return !empty($cfg['enabled']) && $this->isConfigured($cfg);
    }

    public function normalizePath(string $path): string
    {
        $clean = str_replace('\\', '/', trim($path));
        $parts = [];
        foreach (explode('/', $clean) as $segment) {
            $segment = trim($segment);
            if ($segment === '' || $segment === '.' || $segment === '..') {
                continue;
            }
            $parts[] = $segment;
        }
        return implode('/', $parts);
    }

    public function buildProductRootPath(string $productSlug, ?array $config = null): string
    {
        $cfg = $config ?? $this->getConfig();
        $slug = $this->normalizePath($productSlug);
        $base = $this->normalizePath((string) ($cfg['base_path'] ?? ''));
        if ($base === '') {
            return $slug;
        }
        if ($slug === '') {
            return $base;
        }
        return $base . '/' . $slug;
    }

    public function buildObjectUrl(string $remotePath, ?array $config = null, bool $isDirectory = false): string
    {
        $cfg = $config ?? $this->getConfig();
        $clean = $this->normalizePath($remotePath);
        $segments = array_map(static fn (string $seg): string => rawurlencode($seg), array_filter(explode('/', $clean), static fn ($s) => $s !== ''));
        $encoded = implode('/', $segments);

        $url = rtrim((string) $cfg['storage_host'], '/') . '/' . rawurlencode((string) $cfg['storage_zone']);
        if ($encoded !== '') {
            $url .= '/' . $encoded;
        }
        if ($isDirectory) {
            $url .= '/';
        }

        return $url;
    }

    public function testConnection(array $overrides = []): array
    {
        $cfg = $this->getConfig($overrides);
        if ($cfg['storage_zone'] === '' || $cfg['api_key'] === '') {
            return [
                'ok' => false,
                'status_code' => 422,
                'message' => 'Ingresa el nombre de Storage Zone y la Storage Password (AccessKey) de Bunny.net antes de probar.',
            ];
        }

        $targetPath = $cfg['base_path'];
        $url = $this->buildObjectUrl($targetPath, $cfg, true);

        try {
            /** @var Response $response */
            $response = Http::timeout(20)
                ->withHeaders([
                    'AccessKey' => $cfg['api_key'],
                    'Accept' => 'application/json',
                ])
                ->get($url);

            if ($response->successful()) {
                $items = $response->json();
                $count = is_array($items) ? count($items) : 0;
                $folderLabel = $targetPath !== '' ? '/' . $targetPath : '/';
                return [
                    'ok' => true,
                    'status_code' => $response->status(),
                    'count' => $count,
                    'message' => "¡Conexión exitosa con Bunny.net ({$cfg['storage_zone']}{$folderLabel})! Se encontraron {$count} elemento(s) en esa ruta.",
                ];
            }

            // Si la subcarpeta base aún no existe, validar la raíz del Storage Zone
            if ($response->status() === 404 && $targetPath !== '') {
                $rootUrl = $this->buildObjectUrl('', $cfg, true);
                /** @var Response $rootResponse */
                $rootResponse = Http::timeout(20)
                    ->withHeaders([
                        'AccessKey' => $cfg['api_key'],
                        'Accept' => 'application/json',
                    ])
                    ->get($rootUrl);

                if ($rootResponse->successful()) {
                    return [
                        'ok' => true,
                        'status_code' => 200,
                        'count' => is_array($rootResponse->json()) ? count($rootResponse->json()) : 0,
                        'message' => "Conexión autenticada correctamente con la Storage Zone '{$cfg['storage_zone']}'. La carpeta base '/{$targetPath}' se creará automáticamente al subir el primer recurso.",
                    ];
                }
            }

            return [
                'ok' => false,
                'status_code' => $response->status(),
                'message' => $this->formatErrorMessage($response),
            ];
        } catch (\Throwable $e) {
            return [
                'ok' => false,
                'status_code' => 500,
                'message' => 'Error de red conectando con Bunny.net: ' . $e->getMessage(),
            ];
        }
    }

    public function listDirectory(string $remotePath = '', ?array $config = null): array
    {
        $cfg = $config ?? $this->getConfig();
        if (!$this->isConfigured($cfg)) {
            return ['ok' => false, 'items' => [], 'message' => 'Bunny.net no está configurado en Ajustes.'];
        }

        $url = $this->buildObjectUrl($remotePath, $cfg, true);

        try {
            /** @var Response $response */
            $response = Http::timeout(25)
                ->withHeaders([
                    'AccessKey' => $cfg['api_key'],
                    'Accept' => 'application/json',
                ])
                ->get($url);

            if ($response->status() === 404) {
                return ['ok' => true, 'items' => [], 'exists' => false];
            }

            if (!$response->successful()) {
                return [
                    'ok' => false,
                    'items' => [],
                    'message' => $this->formatErrorMessage($response),
                ];
            }

            $raw = $response->json();
            $items = is_array($raw) ? $raw : [];

            usort($items, static function ($a, $b) {
                $aDir = !empty($a['IsDirectory']) ? 0 : 1;
                $bDir = !empty($b['IsDirectory']) ? 0 : 1;
                if ($aDir !== $bDir) {
                    return $aDir <=> $bDir;
                }
                return strnatcasecmp((string) ($a['ObjectName'] ?? ''), (string) ($b['ObjectName'] ?? ''));
            });

            return ['ok' => true, 'items' => $items, 'exists' => true];
        } catch (\Throwable $e) {
            return [
                'ok' => false,
                'items' => [],
                'message' => 'No se pudo listar la carpeta en Bunny.net: ' . $e->getMessage(),
            ];
        }
    }

    public function createFolder(string $remotePath, ?array $config = null): array
    {
        $cfg = $config ?? $this->getConfig();
        if (!$this->isConfigured($cfg)) {
            return ['ok' => false, 'message' => 'Configura primero las credenciales de Bunny.net en Ajustes.'];
        }

        $clean = $this->normalizePath($remotePath);
        if ($clean === '') {
            return ['ok' => false, 'message' => 'La ruta de carpeta no puede estar vacía.'];
        }

        $url = $this->buildObjectUrl($clean, $cfg, true);

        try {
            /** @var Response $response */
            $response = Http::timeout(25)
                ->withHeaders([
                    'AccessKey' => $cfg['api_key'],
                    'Content-Length' => '0',
                ])
                ->withBody('', 'application/octet-stream')
                ->put($url);

            if ($response->successful()) {
                return ['ok' => true, 'path' => $clean];
            }

            return ['ok' => false, 'message' => $this->formatErrorMessage($response)];
        } catch (\Throwable $e) {
            return ['ok' => false, 'message' => 'Error creando carpeta en Bunny.net: ' . $e->getMessage()];
        }
    }

    public function uploadFile(string $remotePath, string $binaryContent, string $mimeType = 'application/octet-stream', ?array $config = null): array
    {
        $cfg = $config ?? $this->getConfig();
        if (!$this->isConfigured($cfg)) {
            return ['ok' => false, 'message' => 'Configura primero las credenciales de Bunny.net en Ajustes.'];
        }

        $clean = $this->normalizePath($remotePath);
        if ($clean === '') {
            return ['ok' => false, 'message' => 'La ruta destino del archivo es inválida.'];
        }

        $url = $this->buildObjectUrl($clean, $cfg, false);

        try {
            /** @var Response $response */
            $response = Http::timeout(120)
                ->withHeaders([
                    'AccessKey' => $cfg['api_key'],
                    'Checksum' => strtoupper(hash('sha256', $binaryContent)),
                ])
                ->withBody($binaryContent, $mimeType ?: 'application/octet-stream')
                ->put($url);

            if ($response->successful()) {
                return [
                    'ok' => true,
                    'path' => $clean,
                    'size_bytes' => strlen($binaryContent),
                    'size_label' => $this->formatBytes(strlen($binaryContent)),
                ];
            }

            return ['ok' => false, 'message' => $this->formatErrorMessage($response)];
        } catch (\Throwable $e) {
            return ['ok' => false, 'message' => 'Error subiendo archivo a Bunny.net: ' . $e->getMessage()];
        }
    }

    public function deleteObject(string $remotePath, bool $isDirectory = false, ?array $config = null): array
    {
        $cfg = $config ?? $this->getConfig();
        if (!$this->isConfigured($cfg)) {
            return ['ok' => false, 'message' => 'Configura primero las credenciales de Bunny.net en Ajustes.'];
        }

        $clean = $this->normalizePath($remotePath);
        if ($clean === '') {
            return ['ok' => false, 'message' => 'No se puede eliminar la ruta raíz.'];
        }

        $url = $this->buildObjectUrl($clean, $cfg, $isDirectory);

        try {
            /** @var Response $response */
            $response = Http::timeout(30)
                ->withHeaders([
                    'AccessKey' => $cfg['api_key'],
                ])
                ->delete($url);

            if ($response->successful() || $response->status() === 404) {
                return ['ok' => true, 'path' => $clean];
            }

            return ['ok' => false, 'message' => $this->formatErrorMessage($response)];
        } catch (\Throwable $e) {
            return ['ok' => false, 'message' => 'Error eliminando en Bunny.net: ' . $e->getMessage()];
        }
    }

    public function downloadFile(string $remotePath, ?array $config = null): array
    {
        $cfg = $config ?? $this->getConfig();
        if (!$this->isConfigured($cfg)) {
            return ['ok' => false, 'message' => 'Configura primero las credenciales de Bunny.net en Ajustes.'];
        }

        $clean = $this->normalizePath($remotePath);
        if ($clean === '') {
            return ['ok' => false, 'message' => 'Ruta de archivo inválida.'];
        }

        $url = $this->buildObjectUrl($clean, $cfg, false);

        try {
            /** @var Response $response */
            $response = Http::timeout(60)
                ->withHeaders([
                    'AccessKey' => $cfg['api_key'],
                ])
                ->get($url);

            if ($response->successful()) {
                return [
                    'ok' => true,
                    'body' => $response->body(),
                    'content_type' => (string) ($response->header('Content-Type') ?: $this->guessMimeType($clean)),
                ];
            }

            return ['ok' => false, 'message' => $this->formatErrorMessage($response)];
        } catch (\Throwable $e) {
            return ['ok' => false, 'message' => 'Error descargando archivo en Bunny.net: ' . $e->getMessage()];
        }
    }

    public function renameObject(string $oldPath, string $newName, bool $isDirectory = false, ?array $config = null): array
    {
        $cfg = $config ?? $this->getConfig();
        if (!$this->isConfigured($cfg)) {
            return ['ok' => false, 'message' => 'Configura primero las credenciales de Bunny.net en Ajustes.'];
        }

        $cleanOld = $this->normalizePath($oldPath);
        $cleanName = trim(str_replace(['\\', '/', '..'], '', $newName));
        if ($cleanOld === '' || $cleanName === '') {
            return ['ok' => false, 'message' => 'El nombre nuevo no puede estar vacío.'];
        }

        $parentDir = dirname($cleanOld);
        $newPath = ($parentDir !== '.' && $parentDir !== '')
            ? $this->normalizePath($parentDir . '/' . $cleanName)
            : $cleanName;

        if ($newPath === $cleanOld) {
            return ['ok' => true, 'path' => $newPath];
        }

        if (!$isDirectory) {
            $dl = $this->downloadFile($cleanOld, $cfg);
            if (empty($dl['ok'])) {
                return $dl;
            }
            $up = $this->uploadFile($newPath, (string) ($dl['body'] ?? ''), (string) ($dl['content_type'] ?? 'application/octet-stream'), $cfg);
            if (empty($up['ok'])) {
                return $up;
            }
            $del = $this->deleteObject($cleanOld, false, $cfg);
            if (empty($del['ok'])) {
                return $del;
            }
            return ['ok' => true, 'path' => $newPath];
        }

        $copyRes = $this->copyDirectoryRecursive($cleanOld, $newPath, $cfg, 0);
        if (empty($copyRes['ok'])) {
            return $copyRes;
        }
        $delRes = $this->deleteObject($cleanOld, true, $cfg);
        if (empty($delRes['ok'])) {
            return $delRes;
        }

        return ['ok' => true, 'path' => $newPath];
    }

    protected function copyDirectoryRecursive(string $sourceDir, string $destDir, array $cfg, int $depth): array
    {
        if ($depth > 15) {
            return ['ok' => true];
        }

        $mk = $this->createFolder($destDir, $cfg);
        if (empty($mk['ok'])) {
            return $mk;
        }

        $listed = $this->listDirectory($sourceDir, $cfg);
        if (empty($listed['ok'])) {
            return $listed;
        }

        foreach ($listed['items'] ?? [] as $entry) {
            $name = trim((string) ($entry['ObjectName'] ?? ''));
            if ($name === '') {
                continue;
            }
            $srcChild = $this->normalizePath($sourceDir . '/' . $name);
            $dstChild = $this->normalizePath($destDir . '/' . $name);

            if (!empty($entry['IsDirectory'])) {
                $subRes = $this->copyDirectoryRecursive($srcChild, $dstChild, $cfg, $depth + 1);
                if (empty($subRes['ok'])) {
                    return $subRes;
                }
            } else {
                $dl = $this->downloadFile($srcChild, $cfg);
                if (empty($dl['ok'])) {
                    return $dl;
                }
                $up = $this->uploadFile($dstChild, (string) ($dl['body'] ?? ''), (string) ($dl['content_type'] ?? 'application/octet-stream'), $cfg);
                if (empty($up['ok'])) {
                    return $up;
                }
            }
        }

        return ['ok' => true];
    }

    public function guessMimeType(string $filename): string
    {
        return match (strtolower((string) pathinfo($filename, PATHINFO_EXTENSION))) {
            'png' => 'image/png',
            'jpg', 'jpeg' => 'image/jpeg',
            'webp' => 'image/webp',
            'gif' => 'image/gif',
            'svg' => 'image/svg+xml',
            'pdf' => 'application/pdf',
            'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'xls' => 'application/vnd.ms-excel',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'doc' => 'application/msword',
            'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'zip' => 'application/zip',
            default => 'application/octet-stream',
        };
    }

    /**
     * Construye el árbol de carpetas y archivos guardado en DB a partir de Bunny.net para un producto.
     */
    public function buildTreeForProductSlug(string $productSlug, ?array $config = null): array
    {
        $cfg = $config ?? $this->getConfig();
        if (!$this->isConfigured($cfg)) {
            return ['ok' => false, 'folders' => [], 'message' => 'Bunny.net no está configurado en Ajustes.'];
        }

        $rootPath = $this->buildProductRootPath($productSlug, $cfg);
        $tree = $this->crawlDirectory($rootPath, $cfg, 0);

        $folders = $tree['folders'];
        if (!empty($tree['files'])) {
            array_unshift($folders, [
                'id' => 'bn-' . substr(md5($rootPath . '/__root__'), 0, 12),
                'name' => 'Material Principal',
                'bunny_path' => $rootPath,
                'updated_at' => date('Y-m-d'),
                'folders' => [],
                'files' => $tree['files'],
            ]);
        }

        return [
            'ok' => true,
            'root_path' => $rootPath,
            'folders' => $folders,
            'stats' => $this->countTreeStats($folders),
        ];
    }

    protected function crawlDirectory(string $remotePath, array $cfg, int $depth): array
    {
        if ($depth > 15) {
            return ['folders' => [], 'files' => []];
        }

        $listed = $this->listDirectory($remotePath, $cfg);
        if (empty($listed['ok'])) {
            return ['folders' => [], 'files' => []];
        }

        $folders = [];
        $files = [];

        foreach ($listed['items'] ?? [] as $entry) {
            $name = trim((string) ($entry['ObjectName'] ?? ''));
            if ($name === '') {
                continue;
            }
            $childPath = $this->normalizePath($remotePath . '/' . $name);
            $updatedRaw = (string) ($entry['LastChanged'] ?? $entry['DateCreated'] ?? '');
            $updatedAt = $updatedRaw !== '' ? substr($updatedRaw, 0, 10) : date('Y-m-d');

            if (!empty($entry['IsDirectory'])) {
                $sub = $this->crawlDirectory($childPath, $cfg, $depth + 1);
                $folders[] = [
                    'id' => 'bn-' . substr(md5($childPath), 0, 12),
                    'name' => $name,
                    'bunny_path' => $childPath,
                    'updated_at' => $updatedAt,
                    'folders' => $sub['folders'],
                    'files' => $sub['files'],
                ];
            } else {
                $bytes = (int) ($entry['Length'] ?? 0);
                $ext = strtolower((string) pathinfo($name, PATHINFO_EXTENSION)) ?: 'file';
                $files[] = [
                    'id' => 'bn-' . substr(md5($childPath), 0, 12),
                    'name' => $name,
                    'ext' => $ext,
                    'size' => $this->formatBytes($bytes),
                    'size_bytes' => $bytes,
                    'updated_at' => $updatedAt,
                    'bunny_path' => $childPath,
                    'description' => 'Archivo técnico almacenado en la nube privada de Recursos Pachabol.',
                ];
            }
        }

        return ['folders' => $folders, 'files' => $files];
    }

    public function countTreeStats(array $folders): array
    {
        $folderCount = 0;
        $fileCount = 0;
        $totalBytes = 0;

        $walk = static function (array $list) use (&$walk, &$folderCount, &$fileCount, &$totalBytes): void {
            foreach ($list as $folder) {
                $folderCount++;
                foreach ($folder['files'] ?? [] as $file) {
                    $fileCount++;
                    $totalBytes += (int) ($file['size_bytes'] ?? 0);
                }
                if (!empty($folder['folders']) && is_array($folder['folders'])) {
                    $walk($folder['folders']);
                }
            }
        };

        $walk($folders);

        return [
            'folders' => $folderCount,
            'files' => $fileCount,
            'total_bytes' => $totalBytes,
            'total_size_label' => $this->formatBytes($totalBytes),
        ];
    }

    public function formatBytes(int $bytes): string
    {
        if ($bytes <= 0) {
            return '0 KB';
        }
        if ($bytes < 1024) {
            return $bytes . ' B';
        }
        if ($bytes < 1048576) {
            return round($bytes / 1024, 1) . ' KB';
        }
        if ($bytes < 1073741824) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }
        return number_format($bytes / 1073741824, 2) . ' GB';
    }

    protected function formatErrorMessage(Response $response): string
    {
        $status = $response->status();
        $json = $response->json();
        $apiMsg = is_array($json) ? (string) ($json['Message'] ?? $json['message'] ?? '') : '';

        if ($status === 401 || $status === 403) {
            return 'Bunny.net rechazó la Storage Password (AccessKey) o el nombre de la Storage Zone (' . $status . '). Copia el Password desde Bunny → Storage → FTP & API Access.';
        }

        if ($status === 404) {
            return 'Ruta o Storage Zone no encontrada en Bunny.net (404). Verifica el nombre exacto de tu Storage Zone y el Regional Host.';
        }

        return 'Error de Bunny.net (HTTP ' . $status . ')' . ($apiMsg !== '' ? ': ' . $apiMsg : '.');
    }
}
