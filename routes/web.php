<?php

use App\Http\Controllers\AjustesController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PachalabCmsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecursosCmsController;
use App\Http\Controllers\RecursosCommerceController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — PachaDash Ecosistema Central
|--------------------------------------------------------------------------
*/

// Entrada Inicial — Ingreso obligatorio por Login
Route::get('/', function () {
    if (Illuminate\Support\Facades\Auth::check()) {
        if (Illuminate\Support\Facades\Auth::user()->must_change_password) {
            return redirect()->route('password.first_login');
        }
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// Dashboard Principal
Route::get('/dashboard', function () {
    return view('dashboard.index');
})->name('dashboard');

// CMS PachaLab — Guardar y Obtener contenidos dinámicos (Base de Datos & Sincronización)
Route::post('/api/pachalab/save-page', [PachalabCmsController::class, 'savePage'])->name('pachalab.save-page');
Route::get('/api/pachalab/get-content', [PachalabCmsController::class, 'getContent'])->name('pachalab.get-content');
Route::get('/api/pachalab/get-mail-config', [PachalabCmsController::class, 'getMailConfig'])->name('pachalab.get-mail-config');
Route::post('/api/pachalab/save-mail-config', [PachalabCmsController::class, 'saveMailConfig'])->name('pachalab.save-mail-config');
Route::post('/api/pachalab/test-mail-config', [PachalabCmsController::class, 'testMailConfig'])->name('pachalab.test-mail-config');

// Bandeja de Cotizaciones PachaLab
Route::get('/api/pachalab/dashboard-stats', [PachalabCmsController::class, 'getDashboardStats'])->name('pachalab.dashboard-stats');
Route::get('/api/pachalab/cotizaciones', [PachalabCmsController::class, 'getCotizaciones'])->name('pachalab.cotizaciones');
Route::post('/api/pachalab/cotizaciones/{id}/estado', [PachalabCmsController::class, 'updateCotizacionEstado'])->name('pachalab.cotizaciones.estado');
Route::delete('/api/pachalab/cotizaciones/{id}', [PachalabCmsController::class, 'deleteCotizacion'])->name('pachalab.cotizaciones.delete');

// CMS Recursos Pachabol — Edición de página, Categorías y Productos por Steps
Route::get('/api/recursos/dashboard-stats', [RecursosCmsController::class, 'getDashboardStats'])->name('recursos.dashboard-stats');
Route::get('/api/recursos/get-content', [RecursosCmsController::class, 'getContent'])->name('recursos.get-content');
Route::post('/api/recursos/save-page', [RecursosCmsController::class, 'savePage'])->name('recursos.save-page');
Route::get('/api/recursos/categories', [RecursosCmsController::class, 'getCategories'])->name('recursos.categories.index');
Route::post('/api/recursos/categories', [RecursosCmsController::class, 'saveCategory'])->name('recursos.categories.save');
Route::delete('/api/recursos/categories/{id}', [RecursosCmsController::class, 'deleteCategory'])->name('recursos.categories.delete');
Route::get('/api/recursos/products', [RecursosCmsController::class, 'getProducts'])->name('recursos.products.index');
Route::post('/api/recursos/products', [RecursosCmsController::class, 'saveProduct'])->name('recursos.products.save');
Route::post('/api/recursos/products/{id}/toggle-featured', [RecursosCmsController::class, 'toggleFeatured'])->name('recursos.products.toggle-featured');
Route::post('/api/recursos/products/{id}/duplicate', [RecursosCmsController::class, 'duplicateProduct'])->name('recursos.products.duplicate');
Route::delete('/api/recursos/products/{id}', [RecursosCmsController::class, 'deleteProduct'])->name('recursos.products.delete');
Route::post('/api/recursos/upload-image', [RecursosCmsController::class, 'uploadImage'])->name('recursos.upload-image');
Route::get('/api/recursos/bunny/tree', [RecursosCmsController::class, 'getBunnyProductTree'])->name('recursos.bunny.tree');
Route::post('/api/recursos/bunny/folder', [RecursosCmsController::class, 'createBunnyFolder'])->name('recursos.bunny.create_folder');
Route::post('/api/recursos/bunny/upload', [RecursosCmsController::class, 'uploadBunnyFile'])->name('recursos.bunny.upload');
Route::post('/api/recursos/bunny/rename', [RecursosCmsController::class, 'renameBunnyObject'])->name('recursos.bunny.rename');
Route::get('/api/recursos/bunny/preview', [RecursosCmsController::class, 'previewBunnyFile'])->name('recursos.bunny.preview');
Route::delete('/api/recursos/bunny/object', [RecursosCmsController::class, 'deleteBunnyObject'])->name('recursos.bunny.delete');
Route::get('/api/recursos/asset-preview/{path}', [RecursosCmsController::class, 'previewAsset'])->where('path', '.*')->name('recursos.asset-preview');

// Marketing Recursos Pachabol — Cupones paginados y Descuentos/Ofertas
Route::get('/api/recursos/coupons', [RecursosCmsController::class, 'getCoupons'])->name('recursos.coupons.index');
Route::post('/api/recursos/coupons', [RecursosCmsController::class, 'saveCoupon'])->name('recursos.coupons.save');
Route::post('/api/recursos/coupons/{id}/toggle', [RecursosCmsController::class, 'toggleCoupon'])->name('recursos.coupons.toggle');
Route::delete('/api/recursos/coupons/{id}', [RecursosCmsController::class, 'deleteCoupon'])->name('recursos.coupons.delete');

Route::get('/api/recursos/discounts', [RecursosCmsController::class, 'getDiscounts'])->name('recursos.discounts.index');
Route::post('/api/recursos/discounts', [RecursosCmsController::class, 'saveDiscount'])->name('recursos.discounts.save');
Route::post('/api/recursos/discounts/{id}/apply', [RecursosCmsController::class, 'applyDiscountToProducts'])->name('recursos.discounts.apply');
Route::delete('/api/recursos/discounts/{id}', [RecursosCmsController::class, 'deleteDiscount'])->name('recursos.discounts.delete');

// Ventas y Clientes de Recursos Pachabol (leídos desde BD de Recursos)
Route::get('/api/recursos/sales', [RecursosCommerceController::class, 'getSales'])->name('recursos.sales.index');
Route::post('/api/recursos/sales/{id}/verify-libelula', [RecursosCommerceController::class, 'verifySaleLibelula'])->name('recursos.sales.verify');
Route::post('/api/recursos/sales/{id}/resend-email', [RecursosCommerceController::class, 'resendSaleEmail'])->name('recursos.sales.resend_email');

Route::get('/api/recursos/clients', [RecursosCommerceController::class, 'getClients'])->name('recursos.clients.index');
Route::post('/api/recursos/clients/{id}/assign-resources', [RecursosCommerceController::class, 'assignClientResources'])->name('recursos.clients.assign_resources');
Route::delete('/api/recursos/clients/{id}/assigned-resources/{slug}', [RecursosCommerceController::class, 'revokeAssignedClientResource'])->name('recursos.clients.revoke_resource');
Route::post('/api/recursos/clients/{id}/reset-password', [RecursosCommerceController::class, 'resetClientPassword'])->name('recursos.clients.reset_password');
Route::delete('/api/recursos/clients/{id}', [RecursosCommerceController::class, 'deleteClient'])->name('recursos.clients.delete');

// Moderación de Aportes de la Comunidad (Recursos Pachabol)
Route::get('/api/recursos/community-contributions', [RecursosCommerceController::class, 'getCommunityContributions'])->name('recursos.community.index');
Route::get('/api/recursos/community-contributions/{id}/download', [RecursosCommerceController::class, 'downloadCommunityContribution'])->name('recursos.community.download');
Route::post('/api/recursos/community-contributions/{id}/approve', [RecursosCommerceController::class, 'approveCommunityContribution'])->name('recursos.community.approve');
Route::post('/api/recursos/community-contributions/{id}/reject', [RecursosCommerceController::class, 'rejectCommunityContribution'])->name('recursos.community.reject');
Route::delete('/api/recursos/community-contributions/{id}', [RecursosCommerceController::class, 'deleteCommunityContribution'])->name('recursos.community.delete');

// Autenticación
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout.get');

// Primer Login — Cambio obligatorio de contraseña
Route::get('/primer-login', [AuthController::class, 'showFirstLoginPasswordChange'])->name('password.first_login');
Route::post('/primer-login', [AuthController::class, 'updateFirstLoginPassword'])->name('password.first_login.update');

// Perfil de Usuario (Datos, Avatar, Contraseña, 2FA, Token Reset)
Route::get('/perfil', [ProfileController::class, 'show'])->name('perfil');
Route::post('/perfil/datos', [ProfileController::class, 'updateData'])->name('perfil.update_data');
Route::post('/perfil/avatar', [ProfileController::class, 'updateAvatar'])->name('perfil.update_avatar');
Route::post('/perfil/password', [ProfileController::class, 'updatePassword'])->name('perfil.update_password');
Route::post('/perfil/2fa', [ProfileController::class, 'toggle2FA'])->name('perfil.toggle_2fa');
Route::post('/perfil/reset-token', [ProfileController::class, 'generateResetToken'])->name('perfil.reset_token');

// Gestión de Usuarios y Accesos en MySQL
Route::get('/usuarios', [UserController::class, 'index'])->name('usuarios');
Route::post('/usuarios', [UserController::class, 'store'])->name('usuarios.store');
Route::put('/usuarios/{id}', [UserController::class, 'update'])->name('usuarios.update');
Route::delete('/usuarios/{id}', [UserController::class, 'destroy'])->name('usuarios.destroy');
Route::post('/usuarios/{id}/reset-password', [UserController::class, 'resetPassword'])->name('usuarios.reset_password');
Route::post('/usuarios/{id}/toggle-2fa', [UserController::class, 'toggle2FA'])->name('usuarios.toggle_2fa');

// Ajustes del Sistema (Guardado 100% en Base de Datos, sin modificar .env)
Route::get('/ajustes', [AjustesController::class, 'index'])->name('ajustes');
Route::get('/api/ajustes', [AjustesController::class, 'getSettings'])->name('ajustes.get');
Route::post('/api/ajustes/save', [AjustesController::class, 'saveSettings'])->name('ajustes.save');
Route::post('/api/ajustes/libelula/test', [AjustesController::class, 'testLibelulaConnection'])->name('ajustes.libelula.test');
Route::post('/api/ajustes/paypal/test', [AjustesController::class, 'testPayPalConnection'])->name('ajustes.paypal.test');
Route::post('/api/ajustes/bunny/test', [AjustesController::class, 'testBunnyConnection'])->name('ajustes.bunny.test');
Route::post('/api/ajustes/notifications/test-mail', [AjustesController::class, 'testNotificationMail'])->name('ajustes.notifications.test_mail');
