<?php

namespace Tests\Feature;

use App\Livewire\Admin\CafeSettingsManager;
use App\Livewire\Admin\CategoryManager;
use App\Livewire\Admin\MenuManager;
use App\Livewire\Admin\OrderManager;
use App\Livewire\Admin\QrCodeGenerator;
use App\Livewire\Admin\TableManager;
use App\Livewire\Admin\UserManager;
use App\Livewire\OrderDetail;
use App\Livewire\PublicMenu;
use App\Mail\OrderReceiptMail;
use App\Models\CafeSetting;
use App\Models\Category;
use App\Models\Menu;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class CafeCmsTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_menu_displays_cafe_info_table_number_and_menus(): void
    {
        CafeSetting::create([
            'cafe_name' => 'Kopi Nusantara',
            'opening_hours' => '09:00 - 21:00 WIB',
            'wifi_info' => 'KopiWiFi / 12345678',
        ]);

        $category = Category::create([
            'name' => 'Signature Coffee',
            'slug' => 'signature-coffee',
            'sort_order' => 1,
        ]);

        Menu::create([
            'category_id' => $category->id,
            'name' => 'Kopi Susu Aren',
            'description' => 'Gula aren asli',
            'price' => 28000,
            'discount_price' => 22000,
            'is_available' => true,
            'is_best_seller' => true,
            'is_promo' => true,
        ]);

        Menu::create([
            'category_id' => $category->id,
            'name' => 'Cold Brew Habis',
            'price' => 30000,
            'is_available' => false,
        ]);

        $response = $this->get('/menu?meja=05');

        $response->assertStatus(200)
            ->assertSee('Kopi Nusantara')
            ->assertSee('Meja 05')
            ->assertSee('Kopi Susu Aren')
            ->assertSee('Best Seller')
            ->assertSee('Promo')
            ->assertSee('Cold Brew Habis')
            ->assertSee('Sold Out');
    }

    public function test_public_menu_search_filters_items(): void
    {
        $category = Category::create(['name' => 'Minuman', 'slug' => 'minuman', 'sort_order' => 1]);
        Menu::create(['category_id' => $category->id, 'name' => 'Matcha Latte', 'price' => 35000]);
        Menu::create(['category_id' => $category->id, 'name' => 'Espresso', 'price' => 20000]);

        Livewire::test(PublicMenu::class)
            ->set('search', 'Matcha')
            ->assertSee('Matcha Latte')
            ->assertDontSee('Espresso');
    }

    public function test_rbac_restricts_staff_from_admin_only_pages_but_allows_stock_toggle(): void
    {
        $staff = User::factory()->create(['role' => User::ROLE_STAFF]);
        $category = Category::create(['name' => 'Pastry', 'slug' => 'pastry', 'sort_order' => 1]);
        $menu = Menu::create([
            'category_id' => $category->id,
            'name' => 'Croissant',
            'price' => 25000,
            'is_available' => true,
        ]);

        $this->actingAs($staff);

        $this->get('/dashboard')->assertStatus(200);
        $this->get('/admin/menus')->assertStatus(200);
        $this->get('/admin/categories')->assertStatus(403);
        $this->get('/admin/qr-code')->assertStatus(403);
        $this->get('/admin/settings')->assertStatus(403);
        $this->get('/admin/users')->assertStatus(403);

        // Staff CAN toggle stock availability
        Livewire::test(MenuManager::class)
            ->call('toggleAvailable', $menu->id)
            ->assertStatus(200);

        $this->assertFalse($menu->fresh()->is_available);

        // Staff CANNOT toggle promo or delete
        Livewire::test(MenuManager::class)
            ->call('togglePromo', $menu->id)
            ->assertStatus(403);
    }

    public function test_admin_can_manage_categories_and_sort_order(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $this->actingAs($admin);

        Livewire::test(CategoryManager::class)
            ->call('openCreate')
            ->set('name', 'Signature Coffee')
            ->set('sort_order', 1)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('categories', [
            'name' => 'Signature Coffee',
            'slug' => 'signature-coffee',
            'sort_order' => 1,
        ]);
    }

    public function test_admin_can_create_menu_and_quick_toggle_flags(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $category = Category::create(['name' => 'Coffee', 'slug' => 'coffee', 'sort_order' => 1]);

        $this->actingAs($admin);

        Livewire::test(MenuManager::class)
            ->call('openCreate')
            ->set('category_id', $category->id)
            ->set('name', 'V60 Manual Brew')
            ->set('description', 'Single origin Gayo')
            ->set('price', '32000')
            ->set('discount_price', '27000')
            ->call('save')
            ->assertHasNoErrors();

        $menu = Menu::where('name', 'V60 Manual Brew')->firstOrFail();
        $this->assertTrue($menu->is_promo);

        Livewire::test(MenuManager::class)
            ->call('toggleAvailable', $menu->id)
            ->call('toggleBestSeller', $menu->id)
            ->call('togglePromo', $menu->id);

        $menu->refresh();
        $this->assertFalse($menu->is_available);
        $this->assertTrue($menu->is_best_seller);
        $this->assertFalse($menu->is_promo);
    }

    public function test_admin_can_generate_dynamic_qr_code_and_update_cafe_settings(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $this->actingAs($admin);

        Livewire::test(QrCodeGenerator::class)
            ->set('mode', 'table')
            ->set('tableNumber', '12')
            ->assertSee('Meja 12')
            ->assertSee('<svg', false);

        Livewire::test(CafeSettingsManager::class)
            ->set('cafe_name', 'Kopi Baru')
            ->set('opening_hours', '07:00 - 23:00 WIB')
            ->set('wifi_info', 'KopiBaru_5G / rahasia')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('cafe_settings', [
            'cafe_name' => 'Kopi Baru',
            'wifi_info' => 'KopiBaru_5G / rahasia',
        ]);
    }

    public function test_admin_can_manage_users_and_cannot_delete_self(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $this->actingAs($admin);

        $this->get('/admin/users')->assertStatus(200);

        Livewire::test(UserManager::class)
            ->call('openCreate')
            ->set('name', 'Kasir Dua')
            ->set('email', 'kasir2@kafe.test')
            ->set('role', User::ROLE_STAFF)
            ->set('password', 'password123')
            ->set('password_confirmation', 'password123')
            ->call('save')
            ->assertHasNoErrors();

        $created = User::where('email', 'kasir2@kafe.test')->firstOrFail();
        $this->assertSame(User::ROLE_STAFF, $created->role);

        Livewire::test(UserManager::class)
            ->call('openEdit', $created->id)
            ->set('role', User::ROLE_ADMIN)
            ->call('save')
            ->assertHasNoErrors();

        $this->assertSame(User::ROLE_ADMIN, $created->fresh()->role);

        // Cannot delete self
        Livewire::test(UserManager::class)
            ->call('delete', $admin->id);
        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        // Can delete other user
        Livewire::test(UserManager::class)
            ->call('delete', $created->id);
        $this->assertDatabaseMissing('users', ['id' => $created->id]);
    }

    public function test_customer_can_order_from_table_and_remotely_and_staff_can_process(): void
    {
        Mail::fake();

        $category = Category::create(['name' => 'Coffee', 'slug' => 'coffee', 'sort_order' => 1]);
        $coffee = Menu::create([
            'category_id' => $category->id,
            'name' => 'Es Kopi Susu',
            'price' => 28000,
            'discount_price' => 24000,
            'is_available' => true,
        ]);

        // 0. QR Umum (/menu without ?meja): hides order methods & table number, sends Gmail receipt
        Livewire::test(PublicMenu::class)
            ->call('addToCart', $coffee->id);

        Livewire::test(OrderDetail::class)
            ->assertSet('isTableMode', false)
            ->assertDontSee('Metode Pemesanan')
            ->assertDontSee('Nomor Meja')
            ->assertSee('Alamat Gmail')
            ->set('customer_name', 'Budi Umum')
            ->set('customer_email', 'budi@gmail.com')
            ->call('placeOrder')
            ->assertHasNoErrors();

        $generalOrder = Order::where('customer_name', 'Budi Umum')->firstOrFail();
        $this->assertSame(Order::TYPE_GENERAL, $generalOrder->order_type);
        $this->assertNull($generalOrder->table_number);
        $this->assertSame('budi@gmail.com', $generalOrder->customer_email);
        Mail::assertSent(OrderReceiptMail::class, fn ($mail) => $mail->hasTo('budi@gmail.com'));

        // 1. Add item on /menu?meja=05, then checkout on /detail (Dine-In)
        Livewire::withQueryParams(['meja' => '05'])
            ->test(PublicMenu::class)
            ->call('addToCart', $coffee->id)
            ->call('incrementCart', $coffee->id);

        $this->get('/detail')->assertStatus(200)->assertSee('Detail Pesanan');

        Livewire::test(OrderDetail::class)
            ->assertSet('isTableMode', true)
            ->assertSet('table_number', '05')
            ->set('customer_name', 'Andi')
            ->set('customer_email', 'andi@gmail.com')
            ->set('notes', 'Less sugar')
            ->call('placeOrder')
            ->assertHasNoErrors();

        $dineInOrder = Order::where('customer_name', 'Andi')->firstOrFail();
        $this->assertSame(Order::TYPE_DINE_IN, $dineInOrder->order_type);
        $this->assertSame('05', $dineInOrder->table_number);
        $this->assertSame('andi@gmail.com', $dineInOrder->customer_email);
        $this->assertSame(48000, $dineInOrder->total_amount);

        // 2. Order remotely in table mode (Delivery -> supports both QRIS & COD + adds delivery fee)
        Livewire::withQueryParams(['meja' => '05'])
            ->test(PublicMenu::class)
            ->call('addToCart', $coffee->id);

        Livewire::test(OrderDetail::class)
            ->call('setOrderType', Order::TYPE_DELIVERY)
            ->assertSee('Lanjut ke Pembayaran')
            ->call('setPaymentMethod', Order::PAYMENT_COD)
            ->assertSet('payment_method', Order::PAYMENT_COD)
            ->assertSee('Kirim Pesanan')
            ->assertSee('Ongkos Kirim')
            ->set('customer_name', 'Siti')
            ->set('customer_email', 'siti@gmail.com')
            ->set('customer_phone', '08123456789')
            ->set('delivery_address', 'Jl. Melati No. 10')
            ->call('placeOrder')
            ->assertHasNoErrors();

        $deliveryOrder = Order::where('customer_name', 'Siti')->firstOrFail();
        $this->assertSame(Order::TYPE_DELIVERY, $deliveryOrder->order_type);
        $this->assertSame(Order::PAYMENT_COD, $deliveryOrder->payment_method);
        $this->assertSame(OrderDetail::DELIVERY_FEE, $deliveryOrder->delivery_fee);
        $this->assertSame('Jl. Melati No. 10', $deliveryOrder->delivery_address);
        $this->assertSame(24000 + OrderDetail::DELIVERY_FEE, $deliveryOrder->total_amount);

        // 2b. Decrementing quantity from 1 removes item completely
        Livewire::test(OrderDetail::class)
            ->call('addToCart', $coffee->id)
            ->call('decrementCart', $coffee->id)
            ->assertSet('cart', []);

        // 3. Staff can view orders and update status
        $staff = User::factory()->create(['role' => User::ROLE_STAFF]);
        $this->actingAs($staff);

        $this->get('/admin/orders')->assertStatus(200);

        Livewire::test(OrderManager::class)
            ->call('updateStatus', $dineInOrder->id, Order::STATUS_PREPARING)
            ->call('updateStatus', $dineInOrder->id, Order::STATUS_COMPLETED);

        $this->assertSame(Order::STATUS_COMPLETED, $dineInOrder->fresh()->status);
    }

    public function test_admin_can_manage_cafe_tables_and_staff_cannot(): void
    {
        $staff = User::factory()->create(['role' => User::ROLE_STAFF]);
        $this->actingAs($staff)->get('/admin/tables')->assertStatus(403);

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $this->actingAs($admin);

        $this->get('/admin/tables')->assertStatus(200);

        Livewire::test(TableManager::class)
            ->call('openCreate')
            ->set('table_number', '10')
            ->set('name', 'Meja Balkon 10')
            ->set('capacity', 6)
            ->set('location', 'Outdoor')
            ->call('save')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('cafe_tables', [
            'table_number' => '10',
            'name' => 'Meja Balkon 10',
            'capacity' => 6,
            'location' => 'Outdoor',
            'is_active' => true,
        ]);
    }
}
