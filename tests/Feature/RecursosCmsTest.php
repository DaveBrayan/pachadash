<?php

namespace Tests\Feature;

use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class RecursosCmsTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_renders_recursos_cms_and_5_step_product_wizard(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/dashboard?sys=recursos');

        $response->assertStatus(200);
        $response->assertSee('id="tabview-recursos"', false);
        $response->assertSee('id="sidebar-recursos-cluster"', false);
        $response->assertSee('data-rec-tab="marketing"', false);
        $response->assertSee('id="recursos-panel-edicion"', false);
        $response->assertSee('id="recursos-panel-categorias"', false);
        $response->assertSee('id="recursos-panel-productos"', false);
        $response->assertSee('id="recursos-panel-producto-editor"', false);
        $response->assertSee('id="recursos-panel-marketing"', false);
        $response->assertSee('data-rec-tab="ventas"', false);
        $response->assertSee('data-rec-tab="comunidad"', false);
        $response->assertSee('data-rec-tab="clientes"', false);
        $response->assertSee('id="recursos-panel-ventas"', false);
        $response->assertSee('id="recursos-panel-comunidad"', false);
        $response->assertSee('id="recursos-panel-clientes"', false);
        $response->assertSee('id="recSalesTbody"', false);
        $response->assertSee('id="recCommunityTbody"', false);
        $response->assertSee('id="recProductsPaginationBar"', false);
        $response->assertSee('id="recCommunityPaginationBar"', false);
        $response->assertSee('id="recClientsTbody"', false);
        $response->assertSee('id="modalRecursosCategoria"', false);
        $response->assertSee('id="modalRecursosCupon"', false);
        $response->assertSee('id="modalRecursosDescuento"', false);
        $response->assertSee('id="recWizardStepsBar"', false);
        $response->assertSee('id="recProdNormalPrice"', false);
        $response->assertSee('id="recProdDiscountPrice"', false);
        $response->assertSee('id="recProdVisDraftBtn"', false);
        $response->assertSee('id="recProdVisPublishedBtn"', false);
        $response->assertSee('Módulos del Detalle');
        $response->assertSee('Carpetas y Archivos');
        $response->assertSee('Resumen y Guardar');
        $response->assertSee('id="pachaDriveDropzone"', false);
        $response->assertDontSee('id="modalRecursosProducto"', false);
        $response->assertDontSee('id="recProdFeatured"', false);
        $response->assertDontSee('id="recProdTopSeller"', false);
        $response->assertDontSee('rec-main-tab-btn', false);
        $response->assertDontSee('id="recCategoriesTbody"', false);
        $response->assertDontSee('id="recCouponsEditorList"', false);
        $response->assertDontSee('Editar Steps', false);
        $response->assertDontSee('Editar (Steps)', false);
    }

    public function test_recursos_marketing_coupons_and_discounts_endpoints(): void
    {
        $page1 = $this->getJson('/api/recursos/coupons?page=1&per_page=5');
        $page1->assertStatus(200)
            ->assertJson(['status' => 'success'])
            ->assertJsonPath('pagination.current_page', 1);
        $this->assertCount(5, $page1->json('coupons'));
        $this->assertGreaterThanOrEqual(7, $page1->json('pagination.total'));

        $page2 = $this->getJson('/api/recursos/coupons?page=2&per_page=5');
        $page2->assertStatus(200)
            ->assertJsonPath('pagination.current_page', 2);
        $this->assertGreaterThanOrEqual(2, count($page2->json('coupons')));

        $createCoupon = $this->postJson('/api/recursos/coupons', [
            'code' => 'SYSO25TEST',
            'label' => '25% descuento en SYSO',
            'discount_type' => 'percent',
            'discount_value' => 25,
            'min_purchase_bob' => 50,
            'max_uses' => 50,
            'used_count' => 2,
            'per_user_limit' => 1,
            'scope_type' => 'categories',
            'scope_categories' => ['syso'],
            'is_active' => true,
        ]);
        $createCoupon->assertStatus(200)
            ->assertJson(['status' => 'success'])
            ->assertJsonPath('coupon.code', 'SYSO25TEST');
        $couponId = $createCoupon->json('coupon.id');

        $this->postJson("/api/recursos/coupons/{$couponId}/toggle")
            ->assertStatus(200)
            ->assertJson(['status' => 'success']);

        $this->deleteJson("/api/recursos/coupons/{$couponId}")
            ->assertStatus(200)
            ->assertJson(['status' => 'success']);

        $productsResp = $this->getJson('/api/recursos/products');
        $productsResp->assertStatus(200);
        $firstProdId = $productsResp->json('products.0.id');

        $createDiscount = $this->postJson('/api/recursos/discounts', [
            'name' => 'Oferta Relámpago Producto Test',
            'badge_label' => '-20% OFF',
            'discount_type' => 'percent',
            'discount_value' => 20,
            'target_type' => 'products',
            'target_products' => [$firstProdId],
            'is_active' => true,
            'apply_now' => true,
        ]);
        $createDiscount->assertStatus(200)
            ->assertJson(['status' => 'success']);
        $discountId = $createDiscount->json('discount.id');

        $this->getJson('/api/recursos/discounts?page=1&per_page=5')
            ->assertStatus(200)
            ->assertJsonFragment(['name' => 'Oferta Relámpago Producto Test']);

        $this->postJson("/api/recursos/discounts/{$discountId}/apply")
            ->assertStatus(200)
            ->assertJson(['status' => 'success']);

        $this->deleteJson("/api/recursos/discounts/{$discountId}")
            ->assertStatus(200)
            ->assertJson(['status' => 'success']);
    }

    public function test_recursos_sales_and_clients_endpoints_manage_orders_email_password_and_delete(): void
    {
        config([
            'database.connections.recursos_db' => [
                'driver' => 'sqlite',
                'database' => ':memory:',
                'prefix' => '',
                'foreign_key_constraints' => true,
            ],
        ]);
        DB::purge('recursos_db');

        $schema = Schema::connection('recursos_db');
        $schema->create('users', function ($t) {
            $t->id();
            $t->string('name');
            $t->string('username')->nullable();
            $t->string('email')->unique();
            $t->string('phone')->nullable();
            $t->string('company')->nullable();
            $t->string('nit')->nullable();
            $t->string('city')->nullable();
            $t->string('password');
            $t->boolean('must_change_password')->default(false);
            $t->string('reset_token')->nullable();
            $t->timestamp('reset_token_expires_at')->nullable();
            $t->timestamps();
        });
        $schema->create('orders', function ($t) {
            $t->id();
            $t->unsignedBigInteger('user_id');
            $t->string('invoice_number');
            $t->string('authorization_code');
            $t->string('billing_name');
            $t->string('billing_email');
            $t->string('billing_nit')->nullable();
            $t->string('billing_company')->nullable();
            $t->string('payment_method');
            $t->string('status')->default('Pagado');
            $t->string('coupon_code')->nullable();
            $t->unsignedInteger('discount_percent')->default(0);
            $t->decimal('subtotal_bob', 10, 2);
            $t->decimal('discount_bob', 10, 2)->default(0);
            $t->decimal('total_bob', 10, 2);
            $t->timestamp('purchased_at')->nullable();
            $t->string('libelula_identificador')->nullable();
            $t->string('libelula_transaction_id')->nullable();
            $t->string('libelula_codigo_recaudacion')->nullable();
            $t->string('libelula_invoice_id')->nullable();
            $t->text('libelula_invoice_url')->nullable();
            $t->timestamp('confirmation_email_sent_at')->nullable();
            $t->timestamps();
        });
        $schema->create('order_items', function ($t) {
            $t->id();
            $t->unsignedBigInteger('order_id');
            $t->string('product_slug');
            $t->string('product_title');
            $t->string('category_label');
            $t->decimal('unit_price_bob', 10, 2);
            $t->unsignedInteger('quantity')->default(1);
            $t->decimal('subtotal_bob', 10, 2);
            $t->timestamps();
        });

        $db = DB::connection('recursos_db');
        $clientId = $db->table('users')->insertGetId([
            'name' => 'Ing. Carla Gómez',
            'email' => 'carla@pachabol.com',
            'phone' => '+591 77711223',
            'company' => 'Seguridad Industrial Sur',
            'nit' => '4590123015',
            'city' => 'Santa Cruz',
            'password' => Hash::make('oldpass123'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $orderId = $db->table('orders')->insertGetId([
            'user_id' => $clientId,
            'invoice_number' => 'REC-2026-00099',
            'authorization_code' => '725103918',
            'billing_name' => 'Carla Gómez',
            'billing_email' => 'carla@pachabol.com',
            'billing_nit' => '4590123015',
            'billing_company' => 'Seguridad Industrial Sur',
            'payment_method' => 'Libélula · QR SIMPLE',
            'status' => 'Pagado',
            'subtotal_bob' => 150,
            'discount_bob' => 0,
            'total_bob' => 150,
            'purchased_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $db->table('order_items')->insert([
            'order_id' => $orderId,
            'product_slug' => 'sistema-gerencial-360',
            'product_title' => 'SISTEMA GERENCIAL 360™',
            'category_label' => 'Gestión & ISO',
            'unit_price_bob' => 150,
            'quantity' => 1,
            'subtotal_bob' => 150,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $salesResp = $this->getJson('/api/recursos/sales');
        $salesResp->assertStatus(200)
            ->assertJson(['status' => 'success'])
            ->assertJsonPath('stats.paid_orders', 1)
            ->assertJsonFragment(['product_title' => 'SISTEMA GERENCIAL 360™']);

        SystemSetting::ensureDefaults();
        SystemSetting::setMany('notifications_mail', [
            'mail_host' => 'mail.pachabol.com',
            'mail_username' => 'notificaciones@pachabol.com',
            'mail_password' => 'smtp-test-pass',
            'mail_from_address' => 'notificaciones@pachabol.com',
        ]);

        Mail::fake();
        $this->postJson("/api/recursos/sales/{$orderId}/resend-email")
            ->assertStatus(200)
            ->assertJson(['status' => 'success']);

        $clientsResp = $this->getJson('/api/recursos/clients');
        $clientsResp->assertStatus(200)
            ->assertJson(['status' => 'success'])
            ->assertJsonFragment([
                'email' => 'carla@pachabol.com',
                'phone' => '+591 77711223',
                'company' => 'Seguridad Industrial Sur',
                'nit' => '4590123015',
                'city' => 'Santa Cruz',
            ]);

        // Asignar recursos sin compra previa al cliente
        $this->getJson('/api/recursos/products')->assertStatus(200);
        \App\Models\RecursosProduct::updateOrCreate(
            ['slug' => 'pack-asignado-prueba'],
            [
                'category_slug' => 'syso',
                'category_label' => 'SYSO / SST',
                'title' => 'Pack SYSO Asignado Directo',
                'price_bob' => 199,
                'is_active' => true,
            ]
        );

        $assignResp = $this->postJson("/api/recursos/clients/{$clientId}/assign-resources", [
            'product_slugs' => ['sistema-gerencial-360', 'pack-asignado-prueba'],
        ]);
        $assignResp->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'assigned_count' => 1,
                'assigned_titles' => ['Pack SYSO Asignado Directo'],
            ]);

        // Verifica que aparezca en clientes y NO altere las ventas reales
        $clientsAfterAssign = $this->getJson('/api/recursos/clients')->assertStatus(200);
        $clientRow = collect($clientsAfterAssign->json('clients'))->firstWhere('id', $clientId);
        $this->assertNotNull($clientRow);
        $this->assertContains('pack-asignado-prueba', $clientRow['assigned_slugs']);
        $this->assertContains('Pack SYSO Asignado Directo', $clientRow['assigned_titles']);
        $this->assertEquals(1, $clientRow['paid_orders_count']);
        $this->assertEquals(150.0, (float) $clientRow['total_spent_bob']);

        $salesAfterAssign = $this->getJson('/api/recursos/sales')->assertStatus(200);
        $this->assertEquals(1, $salesAfterAssign->json('stats.paid_orders'));

        // No debe permitir revocar una compra pagada real, pero sí la asignación directa
        $this->deleteJson("/api/recursos/clients/{$clientId}/assigned-resources/sistema-gerencial-360")
            ->assertStatus(404);
        $this->deleteJson("/api/recursos/clients/{$clientId}/assigned-resources/pack-asignado-prueba")
            ->assertStatus(200)
            ->assertJson(['status' => 'success']);

        $resetResp = $this->postJson("/api/recursos/clients/{$clientId}/reset-password", [
            'mode' => 'manual',
        ]);
        $resetResp->assertStatus(200)
            ->assertJson(['status' => 'success', 'mode' => 'manual']);
        $newPass = $resetResp->json('temp_password');
        $this->assertStringContainsString('*Recursos Pachabol*', (string) $resetResp->json('whatsapp_message'));
        $updatedUser = $db->table('users')->where('id', $clientId)->first();
        $this->assertTrue(Hash::check($newPass, $updatedUser->password));
        $this->assertEquals(1, $updatedUser->must_change_password);

        // Enviar correo con enlace de restablecimiento
        $emailReset = $this->postJson("/api/recursos/clients/{$clientId}/reset-password", [
            'mode' => 'email_link',
        ]);
        $emailReset->assertStatus(200)
            ->assertJson(['status' => 'success', 'mode' => 'email_link', 'email_sent' => true]);
        $this->assertNotNull($db->table('users')->where('id', $clientId)->first()->reset_token);

        $this->deleteJson("/api/recursos/clients/{$clientId}")
            ->assertStatus(200)
            ->assertJson(['status' => 'success']);
        $this->assertNull($db->table('users')->where('id', $clientId)->first());
        $this->assertNull($db->table('orders')->where('id', $orderId)->first());
    }

    public function test_recursos_cms_endpoints_manage_pages_categories_and_products(): void
    {
        $stats = $this->getJson('/api/recursos/dashboard-stats');
        $stats->assertStatus(200)
            ->assertJson(['status' => 'success'])
            ->assertJsonPath('kpis.total_categories', 4);
        $this->assertGreaterThanOrEqual(3, $stats->json('kpis.total_products'));

        // Guardar página de inicio
        $savePage = $this->postJson('/api/recursos/save-page', [
            'page' => 'home',
            'fields' => [
                'recSiteTitle' => 'Recursos Pachabol Editado',
                'recHeroTag' => 'Aprende · Trabaja · Crece',
                'recFaqsJson' => [
                    ['q' => '¿Pregunta test?', 'a' => 'Respuesta test.'],
                ],
            ],
        ]);
        $savePage->assertStatus(200)->assertJson(['status' => 'success']);

        $content = $this->getJson('/api/recursos/get-content');
        $content->assertStatus(200)
            ->assertJsonPath('recSiteTitle', 'Recursos Pachabol Editado');

        // Crear y eliminar categoría
        $createCat = $this->postJson('/api/recursos/categories', [
            'name' => 'Minería y Metalurgia',
            'short_name' => 'Minería',
            'slug' => 'mineria-metalurgia',
            'icon' => 'hard-hat',
            'color_theme' => 'syso',
            'description' => 'Recursos técnicos para el sector minero.',
            'is_active' => true,
        ]);
        $createCat->assertStatus(200)->assertJson(['status' => 'success']);
        $catId = $createCat->json('category.id');

        $this->getJson('/api/recursos/categories')
            ->assertStatus(200)
            ->assertJsonFragment(['slug' => 'mineria-metalurgia']);

        $adminUser = User::factory()->create(['name' => 'Admin Creacion']);

        // Crear producto completo con precios, galería, módulos y carpetas
        $createProd = $this->actingAs($adminUser)->postJson('/api/recursos/products', [
            'title' => 'Pack Especial Auditoría Ambiental',
            'slug' => 'pack-especial-auditoria-ambiental',
            'category_slug' => 'mineria-metalurgia',
            'subtitle' => 'Formatos completos editables.',
            'price_bob' => 120,
            'old_price_bob' => 200,
            'discount_text' => '-40% OFF',
            'featured' => true,
            'features' => ['Descarga 24/7', 'Editable Excel y Word'],
            'gallery' => [
                ['src' => 'images/card-ambiental-pro.jpg', 'alt' => 'Portada'],
                ['src' => 'images/detalle-excel.jpg', 'alt' => 'Excel'],
            ],
            'modules' => [
                ['num' => '01', 'icon' => 'trees', 'title' => 'Auditoría Campo', 'items' => ['Checklist', 'Informe']],
            ],
            'folders' => [
                [
                    'name' => '01. Auditoría',
                    'files' => [
                        ['name' => 'Checklist_Auditoria.xlsx', 'ext' => 'xlsx', 'size' => '1.4 MB', 'description' => 'Matriz Excel'],
                    ],
                ],
            ],
        ]);
        $createProd->assertStatus(200)
            ->assertJson(['status' => 'success'])
            ->assertJsonPath('product.created_by_name', 'Admin Creacion');
        $prodId = $createProd->json('product.id');

        // El último producto creado aparece primero y luego Sistema Gerencial 360 del catálogo inicial
        $this->getJson('/api/recursos/products')
            ->assertStatus(200)
            ->assertJsonPath('products.0.slug', 'pack-especial-auditoria-ambiental')
            ->assertJsonPath('products.0.created_by_name', 'Admin Creacion')
            ->assertJsonPath('products.1.slug', 'sistema-gerencial-360');

        $this->getJson('/api/recursos/products?q=Auditoria')
            ->assertStatus(200)
            ->assertJsonFragment(['slug' => 'pack-especial-auditoria-ambiental']);

        $this->postJson("/api/recursos/products/{$prodId}/toggle-featured")
            ->assertStatus(200)
            ->assertJson(['status' => 'success', 'featured' => false]);

        $dup = $this->postJson("/api/recursos/products/{$prodId}/duplicate");
        $dup->assertStatus(200)->assertJson(['status' => 'success']);
        $dupId = $dup->json('product.id');

        $this->deleteJson("/api/recursos/products/{$dupId}")->assertStatus(200);
        $this->deleteJson("/api/recursos/products/{$prodId}")->assertStatus(200);
        $this->deleteJson("/api/recursos/categories/{$catId}")->assertStatus(200);
    }

    public function test_recursos_community_contributions_moderation_endpoints(): void
    {
        config(['database.connections.recursos_db' => [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]]);
        DB::purge('recursos_db');

        $schema = Schema::connection('recursos_db');
        $schema->create('users', function ($t) {
            $t->id();
            $t->string('name');
            $t->string('email')->unique();
            $t->timestamps();
        });
        $schema->create('community_contributions', function ($t) {
            $t->id();
            $t->unsignedBigInteger('user_id');
            $t->string('author_name');
            $t->string('slug')->unique();
            $t->string('title');
            $t->string('area');
            $t->string('area_label');
            $t->string('format_label');
            $t->text('description');
            $t->string('file_path');
            $t->string('original_filename');
            $t->unsignedBigInteger('file_size_bytes')->default(0);
            $t->unsignedInteger('downloads_count')->default(0);
            $t->boolean('is_active')->default(false);
            $t->string('status')->default('pendiente');
            $t->string('moderation_note')->nullable();
            $t->timestamp('reviewed_at')->nullable();
            $t->timestamps();
        });

        $db = DB::connection('recursos_db');
        $userId = $db->table('users')->insertGetId([
            'name' => 'Mariela Quispe',
            'email' => 'mariela@pachabol.com',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $contribId = $db->table('community_contributions')->insertGetId([
            'user_id' => $userId,
            'author_name' => 'Mariela Quispe',
            'slug' => 'manual-primeros-auxilios-abc123',
            'title' => 'Manual de Primeros Auxilios en Planta',
            'area' => 'syso',
            'area_label' => 'SYSO · Seguridad',
            'format_label' => 'PDF',
            'description' => 'Procedimiento de primeros auxilios para brigadas industriales.',
            'file_path' => 'comunidad_uploads/test.pdf',
            'original_filename' => 'manual-primeros-auxilios.pdf',
            'file_size_bytes' => 20480,
            'downloads_count' => 0,
            'is_active' => false,
            'status' => 'pendiente',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $list = $this->getJson('/api/recursos/community-contributions?status=pendiente');
        $list->assertStatus(200)
            ->assertJson(['status' => 'success'])
            ->assertJsonPath('stats.pendientes', 1)
            ->assertJsonFragment([
                'title' => 'Manual de Primeros Auxilios en Planta',
                'author_name' => 'Mariela Quispe',
                'status' => 'pendiente',
            ]);

        $this->postJson("/api/recursos/community-contributions/{$contribId}/approve")
            ->assertStatus(200)
            ->assertJson(['status' => 'success']);

        $rowAfterApprove = $db->table('community_contributions')->where('id', $contribId)->first();
        $this->assertSame('aprobado', $rowAfterApprove->status);
        $this->assertEquals(1, $rowAfterApprove->is_active);

        $this->postJson("/api/recursos/community-contributions/{$contribId}/reject", [
            'note' => 'Faltan anexos en PDF',
        ])->assertStatus(200)->assertJson(['status' => 'success']);

        $rowAfterReject = $db->table('community_contributions')->where('id', $contribId)->first();
        $this->assertSame('rechazado', $rowAfterReject->status);
        $this->assertEquals(0, $rowAfterReject->is_active);
        $this->assertSame('Faltan anexos en PDF', $rowAfterReject->moderation_note);

        $this->deleteJson("/api/recursos/community-contributions/{$contribId}")
            ->assertStatus(200)
            ->assertJson(['status' => 'success']);

        $this->assertNull($db->table('community_contributions')->where('id', $contribId)->first());
    }

    public function test_recursos_bunny_folder_upload_tree_and_delete_endpoints(): void
    {
        $admin = User::factory()->create();
        SystemSetting::ensureDefaults();
        SystemSetting::setMany('storage_bunny', [
            'bunny_enabled' => '1',
            'bunny_storage_zone' => 'pachabol-drive',
            'bunny_api_key' => 'bunny-rw-test-key',
            'bunny_storage_host' => 'https://storage.bunnycdn.com',
            'bunny_base_path' => 'PachaDash',
        ], ['bunny_api_key']);

        $prodResp = $this->actingAs($admin)->postJson('/api/recursos/products', [
            'title' => 'Pack Bunny Cloud Test',
            'slug' => 'pack-bunny-cloud-test',
            'category_slug' => 'syso',
            'price_bob' => 120,
            'modules' => [],
            'folders' => [],
        ])->assertStatus(200);
        $productId = $prodResp->json('product.id');

        Http::fake([
            'https://storage.bunnycdn.com/pachabol-drive/PachaDash/pack-bunny-cloud-test/' => Http::response([
                ['ObjectName' => '01. Matrices', 'IsDirectory' => true, 'LastChanged' => '2026-12-12T10:00:00'],
            ], 200),
            'https://storage.bunnycdn.com/pachabol-drive/PachaDash/pack-bunny-cloud-test/01.%20Matrices/' => Http::response([
                ['ObjectName' => 'SubA', 'IsDirectory' => true, 'LastChanged' => '2026-12-12T10:00:00'],
                ['ObjectName' => 'SubB', 'IsDirectory' => true, 'LastChanged' => '2026-12-12T10:00:00'],
                ['ObjectName' => 'Matriz_IPERC.xlsx', 'IsDirectory' => false, 'Length' => 2048, 'LastChanged' => '2026-12-12T10:01:00'],
            ], 200),
            'https://storage.bunnycdn.com/pachabol-drive/PachaDash/pack-bunny-cloud-test/01.%20Matrices/SubA/' => Http::response([
                ['ObjectName' => 'Anexo1.pdf', 'IsDirectory' => false, 'Length' => 1024, 'LastChanged' => '2026-12-12T10:02:00'],
            ], 200),
            'https://storage.bunnycdn.com/pachabol-drive/PachaDash/pack-bunny-cloud-test/01.%20Matrices/SubB/' => Http::response([
                ['ObjectName' => 'Planilla2.xlsx', 'IsDirectory' => false, 'Length' => 1536, 'LastChanged' => '2026-12-12T10:02:00'],
            ], 200),
            'https://storage.bunnycdn.com/pachabol-drive/PachaDash/pack-bunny-cloud-test/01.%20Matrices/SubA/Anexo1.pdf' => Http::response('PDF_SUB_1', 201),
            'https://storage.bunnycdn.com/pachabol-drive/PachaDash/pack-bunny-cloud-test/01.%20Matrices/SubB/Planilla2.xlsx' => Http::response('XLSX_SUB_2', 201),
            'https://storage.bunnycdn.com/pachabol-drive/PachaDash/pack-bunny-cloud-test/01.%20Matrices/Matriz_IPERC.xlsx' => Http::response('EXCEL_CONTENT_XYZ', 201),
            'https://storage.bunnycdn.com/pachabol-drive/PachaDash/pack-bunny-cloud-test/01.%20Matrices/Matriz_Final.xlsx' => Http::response('', 201),
            'https://storage.bunnycdn.com/pachabol-drive/PachaDash/pack-bunny-cloud-test/01.%20Matrices/Logo.png' => Http::response('PNG_FAKE_BYTES', 200, ['Content-Type' => 'image/png']),
            'https://storage.bunnycdn.com/pachabol-drive/PachaDash/pack-bunny-cloud-test/01.%20Matrices' => Http::response('', 200),
        ]);

        // Crear carpeta
        $this->actingAs($admin)->postJson('/api/recursos/bunny/folder', [
            'product_slug' => 'pack-bunny-cloud-test',
            'product_id' => $productId,
            'folder_name' => '01. Matrices',
        ])->assertStatus(200)
            ->assertJson(['status' => 'success'])
            ->assertJsonPath('folders.0.name', '01. Matrices');

        // Subir archivo dentro de la carpeta
        $fakeFile = UploadedFile::fake()->createWithContent('Matriz_IPERC.xlsx', 'EXCEL_CONTENT_XYZ');
        $this->actingAs($admin)->post('/api/recursos/bunny/upload', [
            'product_slug' => 'pack-bunny-cloud-test',
            'product_id' => $productId,
            'target_path' => 'PachaDash/pack-bunny-cloud-test/01. Matrices',
            'file' => $fakeFile,
        ])->assertStatus(200)
            ->assertJson(['status' => 'success'])
            ->assertJsonPath('file.name', 'Matriz_IPERC.xlsx')
            ->assertJsonPath('folders.0.files.0.bunny_path', 'PachaDash/pack-bunny-cloud-test/01. Matrices/Matriz_IPERC.xlsx');

        // Verificar que se guardó en DB el árbol real
        $product = \App\Models\RecursosProduct::findOrFail($productId);
        $this->assertSame('PachaDash/pack-bunny-cloud-test/01. Matrices/Matriz_IPERC.xlsx', $product->folders[0]['files'][0]['bunny_path']);

        // Subir múltiples archivos en subcarpetas anidadas (skip_tree=1 + sync al final)
        $this->actingAs($admin)->post('/api/recursos/bunny/upload', [
            'product_slug' => 'pack-bunny-cloud-test',
            'product_id' => $productId,
            'target_path' => 'PachaDash/pack-bunny-cloud-test',
            'relative_path' => '01. Matrices/SubA/Anexo1.pdf',
            'skip_tree' => '1',
            'file' => UploadedFile::fake()->createWithContent('Anexo1.pdf', 'PDF_SUB_1'),
        ])->assertStatus(200)->assertJson(['status' => 'success']);

        $this->actingAs($admin)->post('/api/recursos/bunny/upload', [
            'product_slug' => 'pack-bunny-cloud-test',
            'product_id' => $productId,
            'target_path' => 'PachaDash/pack-bunny-cloud-test',
            'relative_path' => '01. Matrices/SubB/Planilla2.xlsx',
            'skip_tree' => '1',
            'file' => UploadedFile::fake()->createWithContent('Planilla2.xlsx', 'XLSX_SUB_2'),
        ])->assertStatus(200)->assertJson(['status' => 'success']);

        $this->actingAs($admin)
            ->getJson('/api/recursos/bunny/tree?product_slug=pack-bunny-cloud-test&product_id=' . $productId)
            ->assertStatus(200)
            ->assertJsonPath('folders.0.folders.0.name', 'SubA')
            ->assertJsonPath('folders.0.folders.1.name', 'SubB');

        // Vista previa privada de miniatura en CMS
        $this->actingAs($admin)
            ->get('/api/recursos/bunny/preview?path=PachaDash/pack-bunny-cloud-test/01.%20Matrices/Logo.png')
            ->assertStatus(200)
            ->assertHeader('Content-Type', 'image/png');

        // Renombrar archivo en Bunny.net
        $this->actingAs($admin)->postJson('/api/recursos/bunny/rename', [
            'product_slug' => 'pack-bunny-cloud-test',
            'product_id' => $productId,
            'bunny_path' => 'PachaDash/pack-bunny-cloud-test/01. Matrices/Matriz_IPERC.xlsx',
            'new_name' => 'Matriz_Final.xlsx',
            'is_directory' => false,
        ])->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'new_path' => 'PachaDash/pack-bunny-cloud-test/01. Matrices/Matriz_Final.xlsx',
            ]);

        // Rechaza borrar fuera del slug del producto
        $this->actingAs($admin)->deleteJson('/api/recursos/bunny/object', [
            'product_slug' => 'pack-bunny-cloud-test',
            'bunny_path' => 'PachaDash/otro-producto/secreto.pdf',
            'is_directory' => false,
        ])->assertStatus(422);

        // Permite eliminar objeto dentro del producto
        $this->actingAs($admin)->deleteJson('/api/recursos/bunny/object', [
            'product_slug' => 'pack-bunny-cloud-test',
            'product_id' => $productId,
            'bunny_path' => 'PachaDash/pack-bunny-cloud-test/01. Matrices/Matriz_IPERC.xlsx',
            'is_directory' => false,
        ])->assertStatus(200)->assertJson(['status' => 'success']);
    }
}
