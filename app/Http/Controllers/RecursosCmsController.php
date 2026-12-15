<?php

namespace App\Http\Controllers;

use App\Models\RecursosCategory;
use App\Models\RecursosContent;
use App\Models\RecursosCoupon;
use App\Models\RecursosDiscount;
use App\Models\RecursosProduct;
use App\Services\BunnyStorageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class RecursosCmsController extends Controller
{
    /**
     * Resuelve la ruta física de la carpeta Recursos (solo lectura para previsualizar catálogo/imágenes).
     */
    protected function getRecursosPath(): ?string
    {
        if ($custom = env('RECURSOS_PATH')) {
            if (File::isDirectory($custom)) {
                return rtrim($custom, '/\\');
            }
        }

        $candidates = [
            base_path('../recursos.pachabol.com'),
            base_path('../Recursos'),
            base_path('../recursos'),
            dirname(base_path()) . '/recursos.pachabol.com',
            dirname(base_path()) . '/Recursos',
            'D:/Dave/Proyectos/Pachabol/Pachabol/Recursos',
        ];

        foreach ($candidates as $candidate) {
            if (File::isDirectory($candidate)) {
                return realpath($candidate) ?: $candidate;
            }
        }

        return null;
    }

    /**
     * Siembra categorías, productos y textos iniciales de Recursos Pachabol si aún no existen en BD.
     */
    protected function ensureSeeded(): void
    {
        if (RecursosCategory::count() === 0) {
            $defaults = [
                [
                    'slug' => 'syso',
                    'name' => 'SYSO · Seguridad Ocupacional',
                    'short_name' => 'SYSO / SST',
                    'icon' => 'hard-hat',
                    'color_theme' => 'syso',
                    'description' => 'Monitoreos ocupacionales, PGSST, matrices IPER, carga de fuego y normativa SST.',
                    'sort_order' => 1,
                    'is_active' => true,
                ],
                [
                    'slug' => 'medio-ambiente',
                    'name' => 'Medio Ambiente & IRAPs',
                    'short_name' => 'Medio Ambiente',
                    'icon' => 'trees',
                    'color_theme' => 'medio-ambiente',
                    'description' => 'FNCA, Manifiesto Ambiental, RAI, IAA, Licencias y Sistema ISO 14001:2015.',
                    'sort_order' => 2,
                    'is_active' => true,
                ],
                [
                    'slug' => 'inocuidad-alimentaria',
                    'name' => 'Inocuidad Alimentaria',
                    'short_name' => 'Inocuidad',
                    'icon' => 'shield-check',
                    'color_theme' => 'inocuidad-alimentaria',
                    'description' => 'Documentación ISO 22000:2018, Sistema HACCP y Norma NM 324:2010.',
                    'sort_order' => 3,
                    'is_active' => true,
                ],
                [
                    'slug' => 'gestion-empresarial',
                    'name' => 'Sistemas de Gestión & Gerencial',
                    'short_name' => 'Gestión & ISO',
                    'icon' => 'briefcase',
                    'color_theme' => 'gestion-empresarial',
                    'description' => 'Sistema Gerencial 360™ y sistemas ISO 9001, ISO 45001 e ISO 39001.',
                    'sort_order' => 4,
                    'is_active' => true,
                ],
            ];

            foreach ($defaults as $cat) {
                RecursosCategory::updateOrCreate(['slug' => $cat['slug']], $cat);
            }
        }

        if (RecursosContent::count() === 0) {
            $defaultContents = [
                ['page' => 'home', 'key' => 'recSiteTitle', 'value' => 'Recursos Pachabol'],
                ['page' => 'home', 'key' => 'recBrandName', 'value' => 'Recursos Pachabol'],
                ['page' => 'home', 'key' => 'recHeroTag', 'value' => 'Aprende · Trabaja · Crece'],
                ['page' => 'home', 'key' => 'recHeroTitle', 'value' => 'Recursos Digitales Especializados'],
                ['page' => 'home', 'key' => 'recHeroDesc', 'value' => 'Plantillas editables, normativas y herramientas técnicas listas para impulsar tu desarrollo profesional.'],
                ['page' => 'home', 'key' => 'recHeroSearchPlaceholder', 'value' => 'Buscar manuales, matrices IPER, EIA, BPM...'],
                ['page' => 'home', 'key' => 'recHeroImg', 'value' => 'images/hero-recursos-pro.jpg'],
                ['page' => 'home', 'key' => 'recStatTotalRecursos', 'value' => '+33'],
                ['page' => 'home', 'key' => 'recStatTotalArchivos', 'value' => '+1,800'],
                ['page' => 'home', 'key' => 'recStatTotalCategorias', 'value' => '4'],
                ['page' => 'home', 'key' => 'recStatSoporte', 'value' => 'Soporte 24/7'],
                ['page' => 'home', 'key' => 'recFeaturedTitle', 'value' => 'Recursos Más Vendidos'],
                ['page' => 'home', 'key' => 'recFeaturedSubtitle', 'value' => 'Los 3 packs favoritos y más descargados por especialistas para implementar de inmediato.'],
                ['page' => 'home', 'key' => 'recWhyPill', 'value' => 'Respaldo Profesional'],
                ['page' => 'home', 'key' => 'recWhyTitle', 'value' => 'Recursos Pachabol'],
                ['page' => 'home', 'key' => 'recWhyDesc', 'value' => 'Respaldado por los profesionales de la empresa Pachabol. Recursos técnicos actualizados y verificados para elevar la calidad de tus proyectos.'],
                ['page' => 'home', 'key' => 'recWhyImg', 'value' => 'images/why-corporate-pachabol.jpg'],
                ['page' => 'home', 'key' => 'recFaqsJson', 'value' => json_encode([
                    ['q' => '¿Cómo se realizan las descargas?', 'a' => 'Después de completar tu compra podrás acceder a los recursos digitales y descargarlos de forma inmediata.'],
                    ['q' => '¿Qué métodos de pago están disponibles?', 'a' => 'Puedes realizar tu pago mediante QR y tarjeta, según las opciones habilitadas al comprar.'],
                    ['q' => '¿Qué softwares necesito para abrir los recursos?', 'a' => 'Dependiendo de cada recurso, encontrarás archivos en Microsoft Word (.docx), Excel (.xlsx), PDF, paquetes comprimidos WinZip/WinRAR (.zip/.rar) y, en packs específicos de planos o diseño, formatos para AutoCAD (.dwg), Photoshop (.psd) o Illustrator (.ai).'],
                    ['q' => '¿Las plantillas son editables?', 'a' => 'Según el tipo de material, gran parte de los recursos se entrega en formatos editables y otros en archivos de consulta o diseño especializado.'],
                ], JSON_UNESCAPED_UNICODE)],
                ['page' => 'tienda', 'key' => 'recStoreTitle', 'value' => 'Tienda de Recursos Digitales'],
                ['page' => 'tienda', 'key' => 'recStoreTag', 'value' => 'Catálogo Técnico Completo'],
                ['page' => 'tienda', 'key' => 'recStoreDesc', 'value' => 'Explora nuestros packs digitales especializados organizados en mosaico con su categoría distintiva.'],
                ['page' => 'tienda', 'key' => 'recStorePerPage', 'value' => '9'],
                ['page' => 'tienda', 'key' => 'recCouponsJson', 'value' => json_encode([
                    ['code' => 'PACHABOL10', 'percent' => 10, 'label' => '10% de descuento bienvenida'],
                    ['code' => 'PACK360', 'percent' => 15, 'label' => '15% de descuento Pack 360'],
                    ['code' => 'INGENIERO20', 'percent' => 20, 'label' => '20% de descuento especial'],
                ], JSON_UNESCAPED_UNICODE)],
                ['page' => 'comunidad', 'key' => 'recCommunityTag', 'value' => 'Recursos Gratuitos · Acceso Libre'],
                ['page' => 'comunidad', 'key' => 'recCommunityTitle', 'value' => 'Aportes de la Comunidad'],
                ['page' => 'comunidad', 'key' => 'recCommunityDesc', 'value' => 'Materiales técnicos compartidos de forma gratuita por la comunidad y los profesionales de Pachabol para apoyar tu labor diaria.'],
                ['page' => 'contactos', 'key' => 'recContactWhatsapp', 'value' => '+591 76767729'],
                ['page' => 'contactos', 'key' => 'recContactEmail', 'value' => 'contacto@pachabol.com'],
                ['page' => 'contactos', 'key' => 'recContactAddress', 'value' => 'Av. Raúl Salmón #26, Edif. Victoria, Planta Baja Of. 7 · La Paz, Bolivia'],
                ['page' => 'contactos', 'key' => 'recFooterDesc', 'value' => 'Tu aliado en el acceso a recursos técnicos, normativas y herramientas especializadas para profesionales.'],
                ['page' => 'contactos', 'key' => 'recFooterCopy', 'value' => 'Pachabol. Todos los derechos reservados.'],
            ];

            foreach ($defaultContents as $item) {
                RecursosContent::updateOrCreate(
                    ['key' => $item['key']],
                    ['page' => $item['page'], 'value' => $item['value']]
                );
            }
        }

        if (RecursosProduct::count() === 0) {
            $this->seedInitialProducts();
        }

        if (RecursosCoupon::count() === 0) {
            $seedCoupons = [
                ['code' => 'PACHABOL10', 'label' => '10% de descuento bienvenida', 'discount_type' => 'percent', 'discount_value' => 10, 'min_purchase_bob' => 0, 'max_uses' => 200, 'used_count' => 42, 'per_user_limit' => 1, 'scope_type' => 'all', 'scope_categories' => [], 'scope_products' => [], 'starts_at' => now()->subDays(15)->toDateString(), 'expires_at' => now()->addDays(60)->toDateString(), 'is_active' => true],
                ['code' => 'PACK360', 'label' => '15% descuento Pack Gerencial 360', 'discount_type' => 'percent', 'discount_value' => 15, 'min_purchase_bob' => 45, 'max_uses' => 100, 'used_count' => 28, 'per_user_limit' => 2, 'scope_type' => 'products', 'scope_categories' => [], 'scope_products' => ['sistema-gerencial-360'], 'starts_at' => now()->subDays(10)->toDateString(), 'expires_at' => now()->addDays(45)->toDateString(), 'is_active' => true],
                ['code' => 'INGENIERO20', 'label' => '20% especial profesionales', 'discount_type' => 'percent', 'discount_value' => 20, 'min_purchase_bob' => 120, 'max_uses' => 50, 'used_count' => 19, 'per_user_limit' => 1, 'scope_type' => 'all', 'scope_categories' => [], 'scope_products' => [], 'starts_at' => now()->subDays(5)->toDateString(), 'expires_at' => now()->addDays(30)->toDateString(), 'is_active' => true],
                ['code' => 'SYSO15', 'label' => '15% en packs de Seguridad Industrial', 'discount_type' => 'percent', 'discount_value' => 15, 'min_purchase_bob' => 80, 'max_uses' => 80, 'used_count' => 11, 'per_user_limit' => 2, 'scope_type' => 'categories', 'scope_categories' => ['syso'], 'scope_products' => [], 'starts_at' => now()->subDays(7)->toDateString(), 'expires_at' => now()->addDays(30)->toDateString(), 'is_active' => true],
                ['code' => 'AMBIENTAL25', 'label' => 'Bs. 25 de descuento en Medio Ambiente', 'discount_type' => 'fixed', 'discount_value' => 25, 'min_purchase_bob' => 90, 'max_uses' => 60, 'used_count' => 17, 'per_user_limit' => 1, 'scope_type' => 'categories', 'scope_categories' => ['medio-ambiente'], 'scope_products' => [], 'starts_at' => now()->subDays(12)->toDateString(), 'expires_at' => now()->addDays(25)->toDateString(), 'is_active' => true],
                ['code' => 'INOCUIDAD15', 'label' => '15% en Sistemas HACCP / ISO 22000', 'discount_type' => 'percent', 'discount_value' => 15, 'min_purchase_bob' => 150, 'max_uses' => 40, 'used_count' => 6, 'per_user_limit' => 1, 'scope_type' => 'categories', 'scope_categories' => ['inocuidad-alimentaria'], 'scope_products' => [], 'starts_at' => now()->subDays(4)->toDateString(), 'expires_at' => now()->addDays(40)->toDateString(), 'is_active' => true],
                ['code' => 'LANZAMIENTO30', 'label' => 'Campaña lanzamiento (agotado)', 'discount_type' => 'percent', 'discount_value' => 30, 'min_purchase_bob' => 100, 'max_uses' => 30, 'used_count' => 30, 'per_user_limit' => 1, 'scope_type' => 'all', 'scope_categories' => [], 'scope_products' => [], 'starts_at' => now()->subDays(45)->toDateString(), 'expires_at' => now()->subDays(5)->toDateString(), 'is_active' => false],
            ];
            foreach ($seedCoupons as $cp) {
                RecursosCoupon::updateOrCreate(['code' => $cp['code']], $cp);
            }
        }

        if (RecursosDiscount::count() === 0) {
            $seedDiscounts = [
                ['name' => 'Campaña Seguridad Industrial SYSO', 'badge_label' => '-25% OFF', 'discount_type' => 'percent', 'discount_value' => 25, 'target_type' => 'categories', 'target_categories' => ['syso'], 'target_products' => [], 'starts_at' => now()->subDays(3)->toDateString(), 'ends_at' => now()->addDays(30)->toDateString(), 'is_active' => true, 'applied_count' => 19],
                ['name' => 'Oferta Destacada Gerencial + FNCA', 'badge_label' => '-35% OFF', 'discount_type' => 'percent', 'discount_value' => 35, 'target_type' => 'products', 'target_categories' => [], 'target_products' => ['sistema-gerencial-360', 'guia-para-la-elaboracion-del-formulario-de-nivel-de-categorizacion-ambiental-fnca'], 'starts_at' => now()->subDays(2)->toDateString(), 'ends_at' => now()->addDays(20)->toDateString(), 'is_active' => true, 'applied_count' => 2],
                ['name' => 'Descuento Fijo Corporativo Todo Catálogo', 'badge_label' => '-20 Bs.', 'discount_type' => 'fixed', 'discount_value' => 20, 'target_type' => 'all', 'target_categories' => [], 'target_products' => [], 'starts_at' => null, 'ends_at' => null, 'is_active' => false, 'applied_count' => 0],
            ];
            foreach ($seedDiscounts as $ds) {
                RecursosDiscount::create($ds);
            }
        }
    }

    /**
     * Importa el catálogo inicial desde Recursos/storage/app/catalogo_pachabol.json (solo lectura) o usa respaldo.
     */
    protected function seedInitialProducts(): void
    {
        $recursosPath = $this->getRecursosPath();
        $jsonPath = $recursosPath ? $recursosPath . '/storage/app/catalogo_pachabol.json' : null;
        $rawList = ($jsonPath && File::exists($jsonPath))
            ? (json_decode(File::get($jsonPath), true) ?: [])
            : [];

        if (empty($rawList)) {
            $rawList = [
                [
                    'slug' => 'sistema-gerencial-360',
                    'title' => 'SISTEMA GERENCIAL 360™',
                    'subtitle' => 'Documentación técnica editable, normativa vigente y planillas listas para usar.',
                    'files_info' => 'Editable Word / Excel',
                    'price_bob' => 49,
                    'old_price_bob' => 100,
                    'discount' => '-51% OFF',
                    'raw_categories' => [],
                    'gallery' => [['src' => 'images/catalogo/sistema-gerencial-360.png', 'alt' => 'SISTEMA GERENCIAL 360™']],
                ],
                [
                    'slug' => 'guia-para-la-elaboracion-del-formulario-de-nivel-de-categorizacion-ambiental-fnca',
                    'title' => 'GUÍA PARA LA ELABORACIÓN DEL FORMULARIO DE NIVEL DE CATEGORIZACIÓN AMBIENTAL (FNCA)',
                    'subtitle' => 'Documentación técnica editable, normativa vigente y planillas listas para usar.',
                    'files_info' => 'Editable Word / Excel',
                    'price_bob' => 90,
                    'old_price_bob' => 115,
                    'discount' => '-22% OFF',
                    'raw_categories' => ['Medio Ambiente', 'IRAPs'],
                    'gallery' => [['src' => 'images/catalogo/guia-para-la-elaboracion-del-formulario-de-nivel-de-categorizacion-ambiental-fnca.jpg', 'alt' => 'FNCA']],
                ],
                [
                    'slug' => 'estudio-de-carga-de-fuego',
                    'title' => 'ESTUDIO DE CARGA DE FUEGO',
                    'subtitle' => 'Documentación técnica editable, normativa vigente y planillas listas para usar.',
                    'files_info' => 'Editable Word / Excel',
                    'price_bob' => 99,
                    'old_price_bob' => 149,
                    'discount' => '-34% OFF',
                    'raw_categories' => ['Seguridad Ocupacional'],
                    'gallery' => [['src' => 'images/catalogo/estudio-de-carga-de-fuego.jpg', 'alt' => 'ESTUDIO DE CARGA DE FUEGO']],
                ],
            ];
        }

        $featuredMeta = [
            'sistema-gerencial-360' => ['badge' => 'TOP #1 MÁS VENDIDO', 'top' => true],
            'guia-para-la-elaboracion-del-formulario-de-nivel-de-categorizacion-ambiental-fnca' => ['badge' => 'DESTACADO AMBIENTAL', 'top' => false],
            'estudio-de-carga-de-fuego' => ['badge' => 'FAVORITO SYSO / SST', 'top' => false],
        ];

        foreach ($rawList as $idx => $raw) {
            $slug = $raw['slug'] ?? Str::slug($raw['title'] ?? 'recurso-' . ($idx + 1));
            $classif = $this->classifyRawProduct($raw);
            $modules = $this->buildDefaultModules($raw, $classif['category_slug']);
            $folders = $this->buildDefaultFolders($slug, $modules);

            $sub = str_replace('¡EL MATERIAL MAS ACTUALIZADO DEL MERCADO!', '', $raw['subtitle'] ?? '');
            $sub = trim(preg_replace('/^\s*[·•\-]+\s*|\s*[·•\-]+\s*$/u', '', $sub));
            $sub = trim(preg_replace('/\s+/', ' ', $sub));
            if ($sub === '' || strlen($sub) < 10) {
                $sub = 'Documentación técnica editable en Word y Excel con normativa vigente lista para tus proyectos.';
            }

            $meta = $featuredMeta[$slug] ?? null;
            $seedCreatedAt = \Carbon\Carbon::create(2026, 12, 1, 12, 0, 0)->subMinutes($idx + 1);

            $seededProd = RecursosProduct::updateOrCreate(
                ['slug' => $slug],
                [
                    'category_slug' => $classif['category_slug'],
                    'category_label' => $classif['category_label'],
                    'title' => $raw['title'] ?? 'Recurso Técnico',
                    'subtitle' => $sub,
                    'badge' => $meta['badge'] ?? 'PACK RECOMENDADO',
                    'featured' => $meta !== null,
                    'is_top_seller' => $meta['top'] ?? false,
                    'is_active' => true,
                    'files_info' => $raw['files_info'] ?? 'Editable Word / Excel',
                    'format_label' => 'Word / Excel',
                    'size_label' => 'Descarga 24/7',
                    'price_bob' => (float) ($raw['price_bob'] ?? 99),
                    'old_price_bob' => (float) ($raw['old_price_bob'] ?? 150),
                    'discount_text' => $raw['discount'] ?? '',
                    'features' => [
                        'Descarga inmediata 24/7',
                        '100% Editable en Excel y Word',
                        'Pago con QR, Tarjeta o PayPal',
                    ],
                    'gallery' => $raw['gallery'] ?? [['src' => 'images/card-syso-pro.jpg', 'alt' => $raw['title'] ?? 'Recurso']],
                    'modules' => $modules,
                    'folders' => $folders,
                    'bonus' => [
                        'title' => 'BONUS ESTRATÉGICO:',
                        'subtitle' => 'Acceso Inmediato + Soporte Técnico',
                        'desc' => 'Utiliza los recursos en cualquier momento adaptándolos a tus necesidades profesionales.',
                        'badge' => 'Sin costo adicional',
                    ],
                    'sort_order' => $idx + 1,
                    'created_by_name' => 'Catálogo Inicial',
                ]
            );

            if ($seededProd->wasRecentlyCreated) {
                \Illuminate\Support\Facades\DB::table('recursos_products')
                    ->where('id', $seededProd->id)
                    ->update(['created_at' => $seedCreatedAt]);
            }
        }
    }

    protected function classifyRawProduct(array $raw): array
    {
        $titleLower = mb_strtolower($raw['title'] ?? '');
        $catsLower = mb_strtolower(implode(' ', $raw['raw_categories'] ?? []));
        $combined = $titleLower . ' ' . $catsLower;

        if (str_contains($combined, '22000') || str_contains($combined, 'haccp') || str_contains($combined, 'nm 324')) {
            return ['category_slug' => 'inocuidad-alimentaria', 'category_label' => 'Inocuidad Alimentaria'];
        }

        if (
            str_contains($combined, 'medio ambiente') ||
            str_contains($combined, 'irap') ||
            str_contains($combined, 'fnca') ||
            str_contains($combined, 'manifiesto ambiental') ||
            str_contains($combined, 'registro ambiental') ||
            str_contains($combined, 'informe ambiental') ||
            str_contains($combined, 'sustancias peligrosas') ||
            str_contains($combined, '14001')
        ) {
            return ['category_slug' => 'medio-ambiente', 'category_label' => 'Medio Ambiente'];
        }

        if (
            str_contains($combined, 'gerencial') ||
            str_contains($combined, '9001') ||
            str_contains($combined, '39001') ||
            str_contains($combined, '45001') ||
            str_contains($combined, 'sistemas de gestión') ||
            str_contains($combined, '31000')
        ) {
            return ['category_slug' => 'gestion-empresarial', 'category_label' => 'Gestión & ISO'];
        }

        $label = 'SYSO / SST';
        if (str_contains($combined, 'monitoreo') || str_contains($combined, 'ruido') || str_contains($combined, 'ergonom')) {
            $label = 'Monitoreos SST';
        } elseif (str_contains($combined, 'pgsst')) {
            $label = 'PGSST';
        } elseif (str_contains($combined, 'iper')) {
            $label = 'Matrices IPER';
        }

        return ['category_slug' => 'syso', 'category_label' => $label];
    }

    protected function buildDefaultModules(array $raw, string $catSlug): array
    {
        if (($raw['slug'] ?? '') === 'sistema-gerencial-360') {
            return [
                ['num' => '01', 'icon' => 'crown', 'title' => 'Liderazgo Gerencial', 'items' => ['Estrategias de liderazgo', 'Gestión de equipos', 'Mejores prácticas']],
                ['num' => '02', 'icon' => 'users', 'title' => 'Recursos Humanos', 'items' => ['Gestión del talento', 'Planillas y beneficios', 'Normativas laborales']],
                ['num' => '03', 'icon' => 'bar-chart-3', 'title' => 'Control del Negocio con Excel', 'items' => ['Dashboards y reportes', 'Control financiero', 'Análisis de datos']],
                ['num' => '04', 'icon' => 'file-spreadsheet', 'title' => 'Formatos Excel para Negocios', 'items' => ['Plantillas listas para usar', 'Reportes ejecutivos', 'Automatización']],
                ['num' => '05', 'icon' => 'building-2', 'title' => 'Organización de Empresas', 'items' => ['Planificación estratégica', 'Gestión de proyectos', 'Mejora continua']],
                ['num' => '06', 'icon' => 'file-signature', 'title' => 'Contratos y Manuales', 'items' => ['Modelos de contratos', 'Manuales corporativos', 'Documentos legales']],
            ];
        }

        $iconsByCat = [
            'syso' => ['shield-alert', 'hard-hat', 'clipboard-check', 'activity', 'file-spreadsheet', 'book-open'],
            'medio-ambiente' => ['trees', 'sprout', 'waves', 'scale', 'file-check-2', 'book-open'],
            'inocuidad-alimentaria' => ['shield-check', 'sparkles', 'thermometer', 'clipboard-list', 'flask-conical', 'award'],
            'gestion-empresarial' => ['award', 'clipboard-check', 'bar-chart-3', 'file-spreadsheet', 'building-2', 'file-text'],
        ];
        $icons = $iconsByCat[$catSlug] ?? $iconsByCat['syso'];

        return [
            ['num' => '01', 'icon' => $icons[0], 'title' => 'Documentación Técnica Completa', 'items' => ['Estructura profesional editable', 'Adaptable a tu empresa o rubro']],
            ['num' => '02', 'icon' => $icons[1], 'title' => 'Normativa Vigente Aplicada', 'items' => ['Referencias legales actualizadas', 'Criterios técnicos de cumplimiento']],
            ['num' => '03', 'icon' => $icons[2], 'title' => 'Planillas y Matrices en Excel', 'items' => ['Hojas de cálculo prácticas', 'Tablas y registros ordenados']],
            ['num' => '04', 'icon' => $icons[3], 'title' => 'Formatos Word Listos para Uso', 'items' => ['Informes, actas y anexos', 'Personalización rápida']],
        ];
    }

    protected function buildDefaultFolders(string $slug, array $modules): array
    {
        $folders = [
            [
                'name' => '00. Guía de Inicio y Licencia',
                'files' => [
                    ['name' => 'Leeme_Primero_Guia_Rapida.pdf', 'ext' => 'pdf', 'size' => '1.2 MB', 'description' => 'Guía de uso e implementación rápida.'],
                    ['name' => 'Licencia_Uso_Profesional_Pachabol.pdf', 'ext' => 'pdf', 'size' => '420 KB', 'description' => 'Certificado de licencia digital.'],
                ],
            ],
        ];

        $exts = ['xlsx', 'docx', 'pdf'];
        foreach ($modules as $idx => $mod) {
            $num = $mod['num'] ?? str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT);
            $files = [];
            foreach ($mod['items'] ?? [] as $i => $item) {
                $ext = $exts[($idx + $i) % count($exts)];
                $files[] = [
                    'name' => Str::slug($item, '_') . '.' . $ext,
                    'ext' => $ext,
                    'size' => '1.6 MB',
                    'description' => $item,
                ];
            }
            $folders[] = [
                'name' => $num . '. ' . ($mod['title'] ?? 'Módulo ' . $num),
                'files' => $files,
            ];
        }

        return $folders;
    }

    /**
     * Estadísticas y resumen del CMS Recursos Pachabol.
     */
    public function getDashboardStats(): JsonResponse
    {
        $this->ensureSeeded();

        $categories = RecursosCategory::orderBy('sort_order')->orderBy('id')->get();
        $products = RecursosProduct::orderBy('sort_order')->orderByDesc('id')->get();

        $totalModules = 0;
        $totalFolders = 0;
        $totalFiles = 0;
        $catCounts = [];

        foreach ($products as $p) {
            $mods = is_array($p->modules) ? $p->modules : [];
            $fols = is_array($p->folders) ? $p->folders : [];
            $totalModules += count($mods);
            $totalFolders += count($fols);
            foreach ($fols as $f) {
                $totalFiles += count($f['files'] ?? []);
            }
            $cSlug = $p->category_slug;
            $catCounts[$cSlug] = ($catCounts[$cSlug] ?? 0) + 1;
        }

        $categoryStats = $categories->map(function ($cat) use ($catCounts) {
            return [
                'id' => $cat->id,
                'slug' => $cat->slug,
                'name' => $cat->name,
                'short_name' => $cat->short_name,
                'color_theme' => $cat->color_theme,
                'products_count' => $catCounts[$cat->slug] ?? 0,
            ];
        });

        return response()->json([
            'status' => 'success',
            'kpis' => [
                'total_products' => $products->count(),
                'active_products' => $products->where('is_active', true)->count(),
                'featured_products' => $products->where('featured', true)->count(),
                'total_categories' => $categories->count(),
                'active_categories' => $categories->where('is_active', true)->count(),
                'total_modules' => $totalModules,
                'total_folders' => $totalFolders,
                'total_files' => $totalFiles,
                'cms_fields' => RecursosContent::count(),
            ],
            'category_stats' => $categoryStats,
            'recent_products' => $products->take(6)->values(),
        ]);
    }

    /**
     * Devuelve todos los campos guardados de la página Recursos Pachabol.
     */
    public function getContent(): JsonResponse
    {
        $this->ensureSeeded();

        $all = RecursosContent::pluck('value', 'key')->toArray();
        $formatted = [];

        foreach ($all as $k => $v) {
            if (is_string($v) && (str_starts_with($v, '{') || str_starts_with($v, '['))) {
                $decoded = json_decode($v, true);
                $formatted[$k] = json_last_error() === JSON_ERROR_NONE ? $decoded : $v;
            } else {
                $formatted[$k] = $v;
            }
        }

        return response()->json($formatted);
    }

    /**
     * Guarda una sección/pestaña de edición de página de Recursos Pachabol.
     */
    public function savePage(Request $request): JsonResponse
    {
        $this->ensureSeeded();

        $raw = json_decode($request->getContent(), true);
        $payload = is_array($raw) ? $raw : $request->all();
        $page = (string) ($payload['page'] ?? 'home');
        $fields = $payload['fields'] ?? [];

        if (is_object($fields)) {
            $fields = (array) $fields;
        }

        if (!is_array($fields)) {
            return response()->json(['status' => 'error', 'message' => 'Formato de campos no válido.'], 422);
        }

        foreach ($fields as $key => $val) {
            $valStr = is_array($val) ? json_encode($val, JSON_UNESCAPED_UNICODE) : (string) $val;
            RecursosContent::updateOrCreate(
                ['key' => $key],
                ['page' => $page, 'value' => $valStr]
            );
        }

        return response()->json([
            'status' => 'success',
            'message' => "¡Página '{$page}' de Recursos Pachabol guardada correctamente!",
            'updated_count' => count($fields),
        ]);
    }

    /**
     * Lista todas las categorías con conteo de productos.
     */
    public function getCategories(): JsonResponse
    {
        $this->ensureSeeded();

        $counts = RecursosProduct::selectRaw('category_slug, COUNT(*) as total')
            ->groupBy('category_slug')
            ->pluck('total', 'category_slug')
            ->toArray();

        $categories = RecursosCategory::orderBy('sort_order')->orderBy('id')->get()->map(function ($cat) use ($counts) {
            $arr = $cat->toArray();
            $arr['products_count'] = (int) ($counts[$cat->slug] ?? 0);
            return $arr;
        });

        return response()->json([
            'status' => 'success',
            'categories' => $categories,
        ]);
    }

    /**
     * Crea o actualiza una categoría.
     */
    public function saveCategory(Request $request): JsonResponse
    {
        $this->ensureSeeded();

        $id = $request->input('id');
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:140'],
            'short_name' => ['nullable', 'string', 'max:80'],
            'slug' => ['nullable', 'string', 'max:120'],
            'icon' => ['nullable', 'string', 'max:60'],
            'color_theme' => ['nullable', 'string', 'max:40'],
            'description' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'El nombre de la categoría es obligatorio.',
        ]);

        $slug = Str::slug(($validated['slug'] ?? '') ?: $validated['name']);
        if ($slug === '') {
            $slug = 'categoria-' . time();
        }

        $existsSlug = RecursosCategory::where('slug', $slug)
            ->when($id, fn($q) => $q->where('id', '!=', $id))
            ->exists();
        if ($existsSlug) {
            $slug .= '-' . substr((string) time(), -4);
        }

        $data = [
            'slug' => $slug,
            'name' => $validated['name'],
            'short_name' => ($validated['short_name'] ?? '') ?: Str::limit($validated['name'], 24, ''),
            'icon' => ($validated['icon'] ?? '') ?: 'layers',
            'color_theme' => ($validated['color_theme'] ?? '') ?: 'syso',
            'description' => $validated['description'] ?? '',
            'sort_order' => (int) ($validated['sort_order'] ?? (RecursosCategory::max('sort_order') + 1)),
            'is_active' => $request->boolean('is_active', true),
        ];

        if ($id) {
            $cat = RecursosCategory::findOrFail($id);
            $oldSlug = $cat->slug;
            $cat->update($data);
            if ($oldSlug !== $slug) {
                RecursosProduct::where('category_slug', $oldSlug)->update([
                    'category_slug' => $slug,
                    'category_label' => $data['short_name'],
                ]);
            }
            $msg = 'Categoría actualizada correctamente.';
        } else {
            $cat = RecursosCategory::create($data);
            $msg = 'Categoría creada correctamente.';
        }

        return response()->json([
            'status' => 'success',
            'message' => $msg,
            'category' => $cat,
        ]);
    }

    /**
     * Elimina una categoría.
     */
    public function deleteCategory($id): JsonResponse
    {
        $cat = RecursosCategory::findOrFail($id);
        $cat->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Categoría eliminada correctamente.',
        ]);
    }

    /**
     * Lista los productos de Recursos Pachabol con filtros opcionales.
     */
    public function getProducts(Request $request): JsonResponse
    {
        $this->ensureSeeded();

        $q = trim((string) $request->query('q', ''));
        $cat = trim((string) $request->query('category', 'todos'));
        $featuredOnly = $request->boolean('featured', false);

        $query = RecursosProduct::query()->orderByDesc('created_at')->orderByDesc('id');

        if ($cat !== '' && $cat !== 'todos') {
            $query->where('category_slug', $cat);
        }

        if ($featuredOnly) {
            $query->where('featured', true);
        }

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('subtitle', 'like', "%{$q}%")
                    ->orWhere('slug', 'like', "%{$q}%")
                    ->orWhere('category_label', 'like', "%{$q}%");
            });
        }

        $products = $query->get();

        return response()->json([
            'status' => 'success',
            'total' => $products->count(),
            'products' => $products,
        ]);
    }

    /**
     * Crea o actualiza un producto completo (datos de los 5 Steps del wizard).
     */
    public function saveProduct(Request $request): JsonResponse
    {
        $this->ensureSeeded();

        $id = $request->input('id');
        $validated = $request->validate([
            'title' => ['required', 'string', 'min:3', 'max:255'],
            'slug' => ['nullable', 'string', 'max:180'],
            'subtitle' => ['nullable', 'string', 'max:1000'],
            'category_slug' => ['required', 'string', 'max:120'],
            'category_label' => ['nullable', 'string', 'max:120'],
            'badge' => ['nullable', 'string', 'max:100'],
            'files_info' => ['nullable', 'string', 'max:120'],
            'format_label' => ['nullable', 'string', 'max:80'],
            'size_label' => ['nullable', 'string', 'max:80'],
            'price_bob' => ['required', 'numeric', 'min:0'],
            'old_price_bob' => ['nullable', 'numeric', 'min:0'],
            'discount_text' => ['nullable', 'string', 'max:60'],
            'features' => ['nullable', 'array'],
            'gallery' => ['nullable', 'array'],
            'modules' => ['nullable', 'array'],
            'folders' => ['nullable', 'array'],
            'bonus' => ['nullable', 'array'],
        ], [
            'title.required' => 'El título del producto es obligatorio.',
            'category_slug.required' => 'Selecciona una categoría.',
            'price_bob.required' => 'El precio en Bs. es obligatorio.',
        ]);

        $slug = Str::slug(($validated['slug'] ?? '') ?: $validated['title']);
        if ($slug === '') {
            $slug = 'recurso-' . time();
        }
        $existsSlug = RecursosProduct::where('slug', $slug)
            ->when($id, fn($q) => $q->where('id', '!=', $id))
            ->exists();
        if ($existsSlug) {
            $slug .= '-' . substr((string) time(), -4);
        }

        $cat = RecursosCategory::where('slug', $validated['category_slug'])->first();
        $catLabel = ($validated['category_label'] ?? '') ?: ($cat?->short_name ?? 'SYSO / SST');

        $gallery = array_values(array_filter($validated['gallery'] ?? [], fn($g) => !empty($g['src'])));
        if (empty($gallery)) {
            $gallery = [['src' => 'images/card-syso-pro.jpg', 'alt' => $validated['title']]];
        }

        $features = array_values(array_filter($validated['features'] ?? [], fn($f) => trim((string) $f) !== ''));
        if (empty($features)) {
            $features = ['Descarga inmediata 24/7', '100% Editable en Excel y Word', 'Pago con QR, Tarjeta o PayPal'];
        }

        $modules = array_values($validated['modules'] ?? []);
        $folders = array_values($validated['folders'] ?? []);
        if (empty($folders) && !empty($modules)) {
            $folders = $this->buildDefaultFolders($slug, $modules);
        }

        $data = [
            'slug' => $slug,
            'category_slug' => $validated['category_slug'],
            'category_label' => $catLabel,
            'title' => $validated['title'],
            'subtitle' => ($validated['subtitle'] ?? '') ?: 'Documentación técnica editable en Word y Excel con normativa vigente.',
            'badge' => ($validated['badge'] ?? '') ?: 'PACK RECOMENDADO',
            'featured' => $request->boolean('featured', false),
            'is_top_seller' => $request->boolean('is_top_seller', false),
            'is_active' => $request->boolean('is_active', true),
            'files_info' => ($validated['files_info'] ?? '') ?: 'Editable Word / Excel',
            'format_label' => ($validated['format_label'] ?? '') ?: 'Word / Excel',
            'size_label' => ($validated['size_label'] ?? '') ?: 'Descarga 24/7',
            'price_bob' => round((float) $validated['price_bob'], 2),
            'old_price_bob' => round((float) ($validated['old_price_bob'] ?? 0), 2),
            'discount_text' => $validated['discount_text'] ?? '',
            'features' => $features,
            'gallery' => $gallery,
            'modules' => $modules,
            'folders' => $folders,
            'bonus' => $validated['bonus'] ?? [
                'title' => 'BONUS ESTRATÉGICO:',
                'subtitle' => 'Acceso Inmediato + Soporte Técnico',
                'desc' => 'Utiliza los recursos en cualquier momento adaptándolos a tus necesidades profesionales.',
                'badge' => 'Sin costo adicional',
            ],
        ];

        if ($id) {
            $product = RecursosProduct::findOrFail($id);
            $product->update($data);
            $msg = 'Producto actualizado con todos sus módulos, precios, galería y carpetas.';
        } else {
            $data['sort_order'] = (int) (RecursosProduct::max('sort_order') + 1);
            $data['created_by_id'] = $request->user()?->id;
            $data['created_by_name'] = $request->user()?->name ?: 'Administrador PachaDash';
            $product = RecursosProduct::create($data);
            $msg = '¡Nuevo producto creado en Recursos Pachabol!';
        }

        return response()->json([
            'status' => 'success',
            'message' => $msg,
            'product' => $product,
        ]);
    }

    public function toggleFeatured($id): JsonResponse
    {
        $product = RecursosProduct::findOrFail($id);
        $product->featured = !$product->featured;
        $product->save();

        return response()->json([
            'status' => 'success',
            'featured' => $product->featured,
            'message' => $product->featured ? 'Marcado como Destacado en Home.' : 'Quitado de Destacados.',
        ]);
    }

    public function duplicateProduct(Request $request, $id): JsonResponse
    {
        $orig = RecursosProduct::findOrFail($id);
        $copy = $orig->replicate();
        $copy->slug = $orig->slug . '-copia-' . substr((string) time(), -4);
        $copy->title = $orig->title . ' (Copia)';
        $copy->featured = false;
        $copy->sort_order = (int) (RecursosProduct::max('sort_order') + 1);
        $copy->created_by_id = $request->user()?->id;
        $copy->created_by_name = $request->user()?->name ?: 'Administrador PachaDash';
        $copy->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Producto duplicado correctamente.',
            'product' => $copy,
        ]);
    }

    public function deleteProduct($id): JsonResponse
    {
        $product = RecursosProduct::findOrFail($id);
        $product->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Producto eliminado correctamente.',
        ]);
    }

    /**
     * Sube una imagen al directorio público de PachaDash para usarla en Recursos Pachabol.
     */
    public function uploadImage(Request $request): JsonResponse
    {
        $request->validate([
            'image' => ['required', 'image', 'max:5120'],
        ], [
            'image.required' => 'Selecciona una imagen.',
            'image.image' => 'El archivo debe ser una imagen válida (PNG, JPG, WEBP).',
        ]);

        $dir = public_path('uploads/recursos');
        if (!File::isDirectory($dir)) {
            File::makeDirectory($dir, 0755, true, true);
        }

        $file = $request->file('image');
        $ext = strtolower($file->getClientOriginalExtension() ?: 'png');
        $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '-' . time() . '.' . $ext;
        $file->move($dir, $filename);

        $recursosPath = $this->getRecursosPath();
        if ($recursosPath) {
            $recDir = $recursosPath . '/public/uploads/recursos';
            if (!File::isDirectory($recDir)) {
                File::makeDirectory($recDir, 0755, true, true);
            }
            @File::copy($dir . '/' . $filename, $recDir . '/' . $filename);
        }

        return response()->json([
            'status' => 'success',
            'url' => '/uploads/recursos/' . $filename,
        ]);
    }

    /**
     * Lista y sincroniza el árbol de carpetas/archivos reales de un producto en Bunny.net.
     */
    public function getBunnyProductTree(Request $request, BunnyStorageService $bunny): JsonResponse
    {
        $cfg = $bunny->getConfig();
        $slug = $this->resolveProductSlugFromRequest($request);
        if ($slug === '') {
            return response()->json([
                'status' => 'error',
                'message' => 'Define primero el título o slug del producto en el Paso 1.',
            ], 422);
        }

        if (!$bunny->isEnabled($cfg)) {
            return response()->json([
                'status' => 'success',
                'configured' => $bunny->isConfigured($cfg),
                'enabled' => false,
                'root_path' => $bunny->buildProductRootPath($slug, $cfg),
                'folders' => [],
                'message' => $bunny->isConfigured($cfg)
                    ? 'Bunny.net está deshabilitado en Ajustes → Integraciones & API.'
                    : 'Configura Bunny.net en Ajustes → Integraciones & API para habilitar la subida de carpetas.',
            ]);
        }

        $tree = $bunny->buildTreeForProductSlug($slug, $cfg);
        if (empty($tree['ok'])) {
            return response()->json([
                'status' => 'error',
                'configured' => true,
                'enabled' => true,
                'message' => $tree['message'] ?? 'No se pudo consultar Bunny.net.',
            ], 422);
        }

        $this->syncBunnyFoldersToProduct($request->input('product_id'), $slug, $tree['folders'], $tree['stats']);

        return response()->json([
            'status' => 'success',
            'configured' => true,
            'enabled' => true,
            'root_path' => $tree['root_path'],
            'folders' => $tree['folders'],
            'stats' => $tree['stats'],
        ]);
    }

    /**
     * Crea una carpeta o subcarpeta en Bunny.net para un producto.
     */
    public function createBunnyFolder(Request $request, BunnyStorageService $bunny): JsonResponse
    {
        $cfg = $bunny->getConfig();
        if (!$bunny->isEnabled($cfg)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Activa y configura Bunny.net en Ajustes → Integraciones & API antes de crear carpetas en la nube.',
            ], 422);
        }

        $validated = $request->validate([
            'product_slug' => ['required', 'string', 'max:180'],
            'folder_name' => ['required', 'string', 'max:160'],
            'parent_path' => ['nullable', 'string', 'max:450'],
            'product_id' => ['nullable', 'integer'],
        ]);

        $slug = Str::slug((string) $validated['product_slug']);
        if ($slug === '') {
            return response()->json(['status' => 'error', 'message' => 'Slug del producto inválido.'], 422);
        }

        $folderName = $bunny->normalizePath((string) $validated['folder_name']);
        if ($folderName === '') {
            return response()->json(['status' => 'error', 'message' => 'Nombre de carpeta inválido.'], 422);
        }

        $productRoot = $bunny->buildProductRootPath($slug, $cfg);
        $parent = $bunny->normalizePath((string) ($validated['parent_path'] ?? ''));

        if ($parent !== '' && !str_starts_with($parent . '/', $productRoot . '/')) {
            $targetPath = $bunny->normalizePath($productRoot . '/' . $parent . '/' . $folderName);
        } else {
            $base = $parent !== '' ? $parent : $productRoot;
            $targetPath = $bunny->normalizePath($base . '/' . $folderName);
        }

        $res = $bunny->createFolder($targetPath, $cfg);
        if (empty($res['ok'])) {
            return response()->json([
                'status' => 'error',
                'message' => $res['message'] ?? 'No se pudo crear la carpeta en Bunny.net.',
            ], 422);
        }

        $tree = $bunny->buildTreeForProductSlug($slug, $cfg);
        $folders = $tree['folders'] ?? [];
        $stats = $tree['stats'] ?? ['folders' => 0, 'files' => 0, 'total_size_label' => '0 KB'];
        $this->syncBunnyFoldersToProduct($validated['product_id'] ?? null, $slug, $folders, $stats);

        return response()->json([
            'status' => 'success',
            'message' => 'Carpeta creada en Bunny.net: ' . $folderName,
            'path' => $targetPath,
            'folders' => $folders,
            'stats' => $stats,
        ]);
    }

    /**
     * Sube un archivo (o archivo dentro de una carpeta local via webkitRelativePath) directo a Bunny.net.
     */
    public function uploadBunnyFile(Request $request, BunnyStorageService $bunny): JsonResponse
    {
        $cfg = $bunny->getConfig();
        if (!$bunny->isEnabled($cfg)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Activa y configura Bunny.net en Ajustes → Integraciones & API antes de subir archivos.',
            ], 422);
        }

        $validated = $request->validate([
            'product_slug' => ['required', 'string', 'max:180'],
            'file' => ['required', 'file', 'max:204800'],
            'target_path' => ['nullable', 'string', 'max:1000'],
            'relative_path' => ['nullable', 'string', 'max:1500'],
            'product_id' => ['nullable', 'integer'],
            'skip_tree' => ['nullable', 'boolean'],
        ], [
            'file.required' => 'Selecciona un archivo para subir.',
            'file.max' => 'El archivo supera el límite máximo permitido por solicitud (200 MB).',
        ]);

        $slug = Str::slug((string) $validated['product_slug']);
        if ($slug === '') {
            return response()->json(['status' => 'error', 'message' => 'Slug del producto inválido.'], 422);
        }

        $uploadedFile = $request->file('file');
        $originalName = trim((string) $uploadedFile->getClientOriginalName());
        $productRoot = $bunny->buildProductRootPath($slug, $cfg);

        $targetPath = $bunny->normalizePath((string) ($validated['target_path'] ?? ''));
        if ($targetPath !== '' && !str_starts_with($targetPath . '/', $productRoot . '/')) {
            $baseDir = $bunny->normalizePath($productRoot . '/' . $targetPath);
        } else {
            $baseDir = $targetPath !== '' ? $targetPath : $productRoot;
        }

        $relPath = $bunny->normalizePath((string) ($validated['relative_path'] ?? ''));
        if ($relPath !== '') {
            $remoteFilePath = $bunny->normalizePath($baseDir . '/' . $relPath);
        } else {
            $safeName = $bunny->normalizePath($originalName) ?: ('archivo_' . time());
            $remoteFilePath = $bunny->normalizePath($baseDir . '/' . basename($safeName));
        }

        $binary = file_get_contents($uploadedFile->getRealPath());
        if ($binary === false) {
            return response()->json(['status' => 'error', 'message' => 'No se pudo leer el archivo temporal subido.'], 422);
        }

        $mime = (string) ($uploadedFile->getMimeType() ?: 'application/octet-stream');
        $upRes = $bunny->uploadFile($remoteFilePath, $binary, $mime, $cfg);
        if (empty($upRes['ok'])) {
            return response()->json([
                'status' => 'error',
                'message' => $upRes['message'] ?? 'Error al subir archivo a Bunny.net.',
            ], 422);
        }

        $ext = strtolower((string) pathinfo($remoteFilePath, PATHINFO_EXTENSION)) ?: 'file';
        $fileRecord = [
            'id' => 'bn-' . substr(md5($remoteFilePath), 0, 12),
            'name' => basename($remoteFilePath),
            'ext' => $ext,
            'size' => $upRes['size_label'],
            'size_bytes' => $upRes['size_bytes'],
            'updated_at' => date('Y-m-d'),
            'bunny_path' => $remoteFilePath,
            'description' => 'Archivo técnico almacenado en la nube privada de Recursos Pachabol.',
        ];

        $folders = null;
        $stats = null;
        if (!$request->boolean('skip_tree')) {
            $tree = $bunny->buildTreeForProductSlug($slug, $cfg);
            if (!empty($tree['ok'])) {
                $folders = $tree['folders'];
                $stats = $tree['stats'];
                $this->syncBunnyFoldersToProduct($validated['product_id'] ?? null, $slug, $folders, $stats);
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Archivo subido a Bunny.net: ' . $fileRecord['name'],
            'file' => $fileRecord,
            'folders' => $folders,
            'stats' => $stats,
        ]);
    }

    /**
     * Elimina un archivo o carpeta dentro de la ruta del producto en Bunny.net.
     */
    public function deleteBunnyObject(Request $request, BunnyStorageService $bunny): JsonResponse
    {
        $cfg = $bunny->getConfig();
        if (!$bunny->isEnabled($cfg)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Bunny.net no está configurado o habilitado en Ajustes.',
            ], 422);
        }

        $validated = $request->validate([
            'product_slug' => ['required', 'string', 'max:180'],
            'bunny_path' => ['required', 'string', 'max:500'],
            'is_directory' => ['nullable', 'boolean'],
            'product_id' => ['nullable', 'integer'],
        ]);

        $slug = Str::slug((string) $validated['product_slug']);
        $productRoot = $bunny->buildProductRootPath($slug, $cfg);
        $targetPath = $bunny->normalizePath((string) $validated['bunny_path']);

        if ($targetPath === '' || !str_starts_with($targetPath, $productRoot . '/')) {
            return response()->json([
                'status' => 'error',
                'message' => 'Ruta protegida o fuera del producto actual.',
            ], 422);
        }

        $delRes = $bunny->deleteObject($targetPath, $request->boolean('is_directory'), $cfg);
        if (empty($delRes['ok'])) {
            return response()->json([
                'status' => 'error',
                'message' => $delRes['message'] ?? 'No se pudo eliminar en Bunny.net.',
            ], 422);
        }

        $tree = $bunny->buildTreeForProductSlug($slug, $cfg);
        $folders = $tree['folders'] ?? [];
        $stats = $tree['stats'] ?? ['folders' => 0, 'files' => 0, 'total_size_label' => '0 KB'];
        $this->syncBunnyFoldersToProduct($validated['product_id'] ?? null, $slug, $folders, $stats);

        return response()->json([
            'status' => 'success',
            'message' => 'Elemento eliminado de Bunny.net y actualizado en el producto.',
            'folders' => $folders,
            'stats' => $stats,
        ]);
    }

    /**
     * Renombra un archivo o carpeta dentro de la ruta del producto en Bunny.net.
     */
    public function renameBunnyObject(Request $request, BunnyStorageService $bunny): JsonResponse
    {
        $cfg = $bunny->getConfig();
        if (!$bunny->isEnabled($cfg)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Bunny.net no está configurado o habilitado en Ajustes.',
            ], 422);
        }

        $validated = $request->validate([
            'product_slug' => ['required', 'string', 'max:180'],
            'bunny_path' => ['required', 'string', 'max:500'],
            'new_name' => ['required', 'string', 'max:180'],
            'is_directory' => ['nullable', 'boolean'],
            'product_id' => ['nullable', 'integer'],
        ]);

        $slug = Str::slug((string) $validated['product_slug']);
        $productRoot = $bunny->buildProductRootPath($slug, $cfg);
        $targetPath = $bunny->normalizePath((string) $validated['bunny_path']);

        if ($targetPath === '' || !str_starts_with($targetPath, $productRoot . '/')) {
            return response()->json([
                'status' => 'error',
                'message' => 'Ruta protegida o fuera del producto actual.',
            ], 422);
        }

        $res = $bunny->renameObject(
            $targetPath,
            (string) $validated['new_name'],
            $request->boolean('is_directory'),
            $cfg
        );
        if (empty($res['ok'])) {
            return response()->json([
                'status' => 'error',
                'message' => $res['message'] ?? 'No se pudo renombrar en Bunny.net.',
            ], 422);
        }

        $tree = $bunny->buildTreeForProductSlug($slug, $cfg);
        $folders = $tree['folders'] ?? [];
        $stats = $tree['stats'] ?? ['folders' => 0, 'files' => 0, 'total_size_label' => '0 KB'];
        $this->syncBunnyFoldersToProduct($validated['product_id'] ?? null, $slug, $folders, $stats);

        return response()->json([
            'status' => 'success',
            'message' => 'Nombre actualizado correctamente.',
            'new_path' => $res['path'] ?? $targetPath,
            'folders' => $folders,
            'stats' => $stats,
        ]);
    }

    /**
     * Sirve una vista previa (miniatura de imagen) privada desde Bunny.net solo para el CMS de PachaDash.
     */
    public function previewBunnyFile(Request $request, BunnyStorageService $bunny): \Illuminate\Http\Response
    {
        $cfg = $bunny->getConfig();
        abort_unless($bunny->isEnabled($cfg), 404);

        $rawPath = (string) $request->query('path', '');
        $cleanPath = $bunny->normalizePath($rawPath);
        $basePath = $bunny->normalizePath((string) ($cfg['base_path'] ?? ''));

        if ($cleanPath === '' || ($basePath !== '' && !str_starts_with($cleanPath, $basePath . '/'))) {
            abort(403);
        }

        $dl = $bunny->downloadFile($cleanPath, $cfg);
        abort_if(empty($dl['ok']), 404);

        return response((string) ($dl['body'] ?? ''), 200, [
            'Content-Type' => (string) ($dl['content_type'] ?? $bunny->guessMimeType($cleanPath)),
            'Cache-Control' => 'private, max-age=300',
        ]);
    }

    protected function resolveProductSlugFromRequest(Request $request): string
    {
        $raw = trim((string) $request->input('product_slug', ''));
        if ($raw === '' && $request->filled('product_id')) {
            $prod = RecursosProduct::find((int) $request->input('product_id'));
            if ($prod) {
                $raw = (string) $prod->slug;
            }
        }
        return Str::slug($raw);
    }

    protected function syncBunnyFoldersToProduct($productId, string $slug, array $folders, array $stats = []): void
    {
        $product = $productId ? RecursosProduct::find((int) $productId) : RecursosProduct::where('slug', $slug)->first();
        if (!$product) {
            return;
        }
        $product->folders = $folders;
        $product->save();
    }

    /**
     * Previsualiza de forma segura imágenes locales del proyecto Recursos (solo lectura) o de uploads.
     */
    public function previewAsset(string $path): BinaryFileResponse|\Illuminate\Http\Response
    {
        $clean = ltrim(str_replace(['\\', '..'], ['/', ''], $path), '/');
        if (str_starts_with($clean, 'uploads/')) {
            $localFile = public_path($clean);
            if (File::exists($localFile)) {
                return response()->file($localFile);
            }
        }

        $recursosPath = $this->getRecursosPath();
        if ($recursosPath) {
            $basePublic = realpath($recursosPath . '/public');
            $candidate = realpath($recursosPath . '/public/' . $clean);
            if ($basePublic && $candidate && str_starts_with($candidate, $basePublic) && File::isFile($candidate)) {
                return response()->file($candidate);
            }
        }

        abort(404);
    }

    /**
     * Lista paginada de cupones de descuento con métricas de uso y filtros.
     */
    public function getCoupons(Request $request): JsonResponse
    {
        $this->ensureSeeded();

        $q = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', 'all'));
        $scope = trim((string) $request->query('scope', 'all'));
        $perPage = max(1, min(50, (int) $request->query('per_page', 5)));

        $query = RecursosCoupon::query()->orderByDesc('id');

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('code', 'like', "%{$q}%")
                    ->orWhere('label', 'like', "%{$q}%");
            });
        }

        if ($scope !== '' && $scope !== 'all') {
            $query->where('scope_type', $scope);
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        } elseif ($status === 'exhausted') {
            $query->whereNotNull('max_uses')->whereColumn('used_count', '>=', 'max_uses');
        }

        $paginator = $query->paginate($perPage);

        return response()->json([
            'status' => 'success',
            'coupons' => $paginator->items(),
            'pagination' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'from' => $paginator->firstItem() ?? 0,
                'to' => $paginator->lastItem() ?? 0,
            ],
            'stats' => [
                'total' => RecursosCoupon::count(),
                'active' => RecursosCoupon::where('is_active', true)->count(),
                'total_uses' => (int) RecursosCoupon::sum('used_count'),
            ],
        ]);
    }

    /**
     * Crea o actualiza un cupón de descuento con límites de uso, vigencia y alcance.
     */
    public function saveCoupon(Request $request): JsonResponse
    {
        $this->ensureSeeded();

        $id = $request->input('id');
        $validated = $request->validate([
            'code' => ['required', 'string', 'min:2', 'max:60'],
            'label' => ['nullable', 'string', 'max:180'],
            'discount_type' => ['required', 'in:percent,fixed'],
            'discount_value' => ['required', 'numeric', 'min:0.01'],
            'min_purchase_bob' => ['nullable', 'numeric', 'min:0'],
            'max_uses' => ['nullable', 'integer', 'min:1'],
            'used_count' => ['nullable', 'integer', 'min:0'],
            'per_user_limit' => ['nullable', 'integer', 'min:1'],
            'scope_type' => ['required', 'in:all,categories,products'],
            'scope_categories' => ['nullable', 'array'],
            'scope_products' => ['nullable', 'array'],
            'starts_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date'],
        ], [
            'code.required' => 'El código del cupón es obligatorio.',
            'discount_value.required' => 'Ingresa el valor del descuento.',
        ]);

        $code = strtoupper(preg_replace('/\s+/', '', $validated['code']));
        $dup = RecursosCoupon::where('code', $code)
            ->when($id, fn($q) => $q->where('id', '!=', $id))
            ->exists();
        if ($dup) {
            return response()->json(['status' => 'error', 'message' => "El código {$code} ya existe."], 422);
        }

        $data = [
            'code' => $code,
            'label' => ($validated['label'] ?? '') ?: 'Cupón promocional Recursos Pachabol',
            'discount_type' => $validated['discount_type'],
            'discount_value' => round((float) $validated['discount_value'], 2),
            'min_purchase_bob' => round((float) ($validated['min_purchase_bob'] ?? 0), 2),
            'max_uses' => !empty($validated['max_uses']) ? (int) $validated['max_uses'] : null,
            'used_count' => (int) ($validated['used_count'] ?? 0),
            'per_user_limit' => (int) ($validated['per_user_limit'] ?? 1),
            'scope_type' => $validated['scope_type'],
            'scope_categories' => $validated['scope_type'] === 'categories' ? array_values($validated['scope_categories'] ?? []) : [],
            'scope_products' => $validated['scope_type'] === 'products' ? array_values($validated['scope_products'] ?? []) : [],
            'starts_at' => $validated['starts_at'] ?? null,
            'expires_at' => $validated['expires_at'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ];

        if ($id) {
            $coupon = RecursosCoupon::findOrFail($id);
            $coupon->update($data);
            $msg = "Cupón {$code} actualizado correctamente.";
        } else {
            $coupon = RecursosCoupon::create($data);
            $msg = "Cupón {$code} creado correctamente.";
        }

        return response()->json([
            'status' => 'success',
            'message' => $msg,
            'coupon' => $coupon,
        ]);
    }

    public function toggleCoupon($id): JsonResponse
    {
        $coupon = RecursosCoupon::findOrFail($id);
        $coupon->is_active = !$coupon->is_active;
        $coupon->save();

        return response()->json([
            'status' => 'success',
            'is_active' => $coupon->is_active,
            'message' => $coupon->is_active ? "Cupón {$coupon->code} activado." : "Cupón {$coupon->code} pausado.",
        ]);
    }

    public function deleteCoupon($id): JsonResponse
    {
        $coupon = RecursosCoupon::findOrFail($id);
        $coupon->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Cupón eliminado correctamente.',
        ]);
    }

    /**
     * Lista paginada de ofertas / descuentos por catálogo, categoría o productos específicos.
     */
    public function getDiscounts(Request $request): JsonResponse
    {
        $this->ensureSeeded();

        $q = trim((string) $request->query('q', ''));
        $targetType = trim((string) $request->query('target_type', 'all_types'));
        $perPage = max(1, min(50, (int) $request->query('per_page', 5)));

        $query = RecursosDiscount::query()->orderByDesc('id');

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('badge_label', 'like', "%{$q}%");
            });
        }

        if ($targetType !== '' && $targetType !== 'all_types') {
            $query->where('target_type', $targetType);
        }

        $paginator = $query->paginate($perPage);

        return response()->json([
            'status' => 'success',
            'discounts' => $paginator->items(),
            'pagination' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'from' => $paginator->firstItem() ?? 0,
                'to' => $paginator->lastItem() ?? 0,
            ],
            'stats' => [
                'total' => RecursosDiscount::count(),
                'active' => RecursosDiscount::where('is_active', true)->count(),
            ],
        ]);
    }

    /**
     * Crea o actualiza una campaña de descuento / oferta y opcionalmente la aplica a los productos.
     */
    public function saveDiscount(Request $request): JsonResponse
    {
        $this->ensureSeeded();

        $id = $request->input('id');
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:160'],
            'badge_label' => ['nullable', 'string', 'max:60'],
            'discount_type' => ['required', 'in:percent,fixed'],
            'discount_value' => ['required', 'numeric', 'min:0.01'],
            'target_type' => ['required', 'in:all,categories,products'],
            'target_categories' => ['nullable', 'array'],
            'target_products' => ['nullable', 'array'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date'],
        ], [
            'name.required' => 'El nombre de la oferta o descuento es obligatorio.',
            'discount_value.required' => 'Ingresa el monto o porcentaje de descuento.',
        ]);

        $autoBadge = $validated['discount_type'] === 'percent'
            ? '-' . round((float) $validated['discount_value']) . '% OFF'
            : '-' . round((float) $validated['discount_value']) . ' Bs.';

        $data = [
            'name' => $validated['name'],
            'badge_label' => ($validated['badge_label'] ?? '') ?: $autoBadge,
            'discount_type' => $validated['discount_type'],
            'discount_value' => round((float) $validated['discount_value'], 2),
            'target_type' => $validated['target_type'],
            'target_categories' => $validated['target_type'] === 'categories' ? array_values($validated['target_categories'] ?? []) : [],
            'target_products' => $validated['target_type'] === 'products' ? array_values($validated['target_products'] ?? []) : [],
            'starts_at' => $validated['starts_at'] ?? null,
            'ends_at' => $validated['ends_at'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ];

        if ($id) {
            $discount = RecursosDiscount::findOrFail($id);
            $discount->update($data);
            $msg = 'Oferta / descuento actualizado correctamente.';
        } else {
            $discount = RecursosDiscount::create($data);
            $msg = 'Oferta / descuento creado correctamente.';
        }

        if ($request->boolean('apply_now', false)) {
            $applied = $this->applyDiscountLogic($discount);
            $msg .= " Se actualizó el precio en {$applied} producto(s).";
        }

        return response()->json([
            'status' => 'success',
            'message' => $msg,
            'discount' => $discount->fresh(),
        ]);
    }

    public function applyDiscountToProducts($id): JsonResponse
    {
        $discount = RecursosDiscount::findOrFail($id);
        $count = $this->applyDiscountLogic($discount);

        return response()->json([
            'status' => 'success',
            'applied_count' => $count,
            'message' => "Descuento aplicado a {$count} producto(s) del catálogo.",
        ]);
    }

    protected function applyDiscountLogic(RecursosDiscount $discount): int
    {
        $query = RecursosProduct::query();
        if ($discount->target_type === 'categories') {
            $cats = $discount->target_categories ?? [];
            if (empty($cats)) {
                return 0;
            }
            $query->whereIn('category_slug', $cats);
        } elseif ($discount->target_type === 'products') {
            $slugs = $discount->target_products ?? [];
            if (empty($slugs)) {
                return 0;
            }
            $query->whereIn('slug', $slugs);
        }

        $products = $query->get();
        foreach ($products as $prod) {
            $basePrice = (float) ($prod->old_price_bob > 0 ? $prod->old_price_bob : $prod->price_bob);
            if ($basePrice <= 0) {
                continue;
            }

            if ($discount->discount_type === 'percent') {
                $newPrice = max(1, round($basePrice * (1 - ($discount->discount_value / 100)), 2));
                $badge = '-' . round($discount->discount_value) . '% OFF';
            } else {
                $newPrice = max(1, round($basePrice - $discount->discount_value, 2));
                $pct = round((($basePrice - $newPrice) / $basePrice) * 100);
                $badge = $pct > 0 ? "-{$pct}% OFF" : $discount->badge_label;
            }

            $prod->old_price_bob = $basePrice;
            $prod->price_bob = $newPrice;
            $prod->discount_text = $badge;
            $prod->save();
        }

        $discount->applied_count = $products->count();
        $discount->is_active = true;
        $discount->save();

        return $products->count();
    }

    public function deleteDiscount($id): JsonResponse
    {
        $discount = RecursosDiscount::findOrFail($id);
        $discount->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Descuento eliminado correctamente.',
        ]);
    }
}
