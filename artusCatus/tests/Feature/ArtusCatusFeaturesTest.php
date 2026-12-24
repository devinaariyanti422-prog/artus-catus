<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\User;
use App\Models\VariantOption;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ArtusCatusFeaturesTest extends TestCase
{
    use RefreshDatabase;

    private function createUser(string $role = 'user', string $email = 'user@test.com'): User
    {
        $user = User::create([
            'name' => $role === 'admin' ? 'Admin Test' : 'User Test',
            'email' => $email,
            'phone' => '081234567890',
            'password' => Hash::make('secret123'),
        ]);
        $user->role = $role;
        $user->save();

        return $user;
    }

    private function fakePng(string $name = 'photo.png'): UploadedFile
    {
        $pngData = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');

        return UploadedFile::fake()->createWithContent($name, $pngData);
    }

    public function test_guest_can_view_public_pages_and_is_redirected_from_protected_routes(): void
    {
        $category = Category::create([
            'name' => 'Bracelet',
            'slug' => 'bracelet',
            'description' => 'Handmade bracelets',
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Shadow Bracelet',
            'slug' => 'shadow-bracelet',
            'description' => 'Glass beads bracelet',
            'base_price' => 120000,
            'estimated_days' => 3,
            'is_available' => true,
            'image' => 'products/product-10.jpeg',
        ]);

        $this->get('/')->assertStatus(200);
        $this->get('/about')->assertStatus(200);
        $this->get('/contact')->assertStatus(200);
        $this->get('/login')->assertStatus(200);
        $this->get('/register')->assertStatus(200);
        $this->get('/catalog')->assertStatus(200)->assertSee('Shadow Bracelet');

        $this->get("/catalog/{$product->id}")
            ->assertStatus(200)
            ->assertSee('Shadow Bracelet')
            ->assertSee('Bracelet');

        $this->get('/categories/bracelet')
            ->assertStatus(200)
            ->assertSee('Shadow Bracelet');

        // Guest harus diarahkan ke /login untuk semua route terproteksi
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/products')->assertRedirect('/login');
        $this->get('/admin/variant-options')->assertRedirect('/login');
        $this->get('/admin/inventories')->assertRedirect('/login');
    }

    public function test_searching_and_pagination_preserve_query_string(): void
    {
        $category = Category::create(['name' => 'Bracelet', 'slug' => 'bracelet']);

        for ($i = 1; $i <= 7; $i++) {
            Product::create([
                'category_id' => $category->id,
                'name' => "Crystal Bracelet {$i}",
                'slug' => "crystal-bracelet-{$i}",
                'description' => 'Handmade item',
                'base_price' => 50000,
                'estimated_days' => 3,
                'is_available' => true,
                'image' => 'products/test.jpg',
            ]);
        }

        Product::create([
            'category_id' => $category->id,
            'name' => 'Red Bag Charm',
            'slug' => 'red-bag-charm',
            'description' => 'Charm',
            'base_price' => 40000,
            'estimated_days' => 3,
            'is_available' => true,
            'image' => 'products/test2.jpg',
        ]);

        // Karena urutan terbaru di atas (orderByDesc('id')), halaman 1 memuat 7..3 dan halaman 2 memuat 2..1
        $response = $this->get('/catalog?search=Crystal');
        $response->assertStatus(200);
        $response->assertSee('Crystal Bracelet 7');
        $response->assertDontSee('Red Bag Charm');
        $response->assertSee('search=Crystal&amp;page=2', false);

        $page2 = $this->get('/catalog?search=Crystal&page=2');
        $page2->assertStatus(200);
        $page2->assertSee('Crystal Bracelet 2');
        $page2->assertSee('Crystal Bracelet 1');
    }

    public function test_customer_registration_role_protection_and_login(): void
    {
        // Uji registrasi sekaligus uji keamanan mass-assignment (kirim role=admin harus tetap jadi 'user')
        $this->post('/register', [
            'name' => 'New Customer',
            'email' => 'newcust@artuscatus.com',
            'phone' => '081999888777',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
        ])->assertRedirect('/catalog');

        $this->assertDatabaseHas('users', [
            'email' => 'newcust@artuscatus.com',
            'phone' => '081999888777',
            'role' => 'user',
        ]);

        // Customer biasa tidak boleh akses route admin (harus 403 Forbidden)
        $this->get('/admin')->assertStatus(403);
        $this->get('/admin/products')->assertStatus(403);
        $this->get('/admin/variant-options')->assertStatus(403);
        $this->get('/admin/inventories')->assertStatus(403);

        // Logout & cek tidak bisa login pakai password salah
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();

        $this->post('/login', [
            'email' => 'newcust@artuscatus.com',
            'password' => 'wrongpass',
        ])->assertSessionHasErrors('email');
    }

    public function test_admin_can_crud_product_with_multi_photo_gallery(): void
    {
        $disk = Storage::fake('public');

        $admin = $this->createUser('admin', 'admin@artuscatus.com');
        $category = Category::create(['name' => 'Phone Charm', 'slug' => 'phone-charm']);

        $this->actingAs($admin);

        // Tambah produk baru dengan 2 foto sekaligus
        $this->post('/admin/products', [
            'category_id' => $category->id,
            'name' => 'Ocean Charm',
            'description' => 'Blue handmade phone charm',
            'base_price' => 35000,
            'estimated_days' => 3,
            'is_available' => 1,
            'images' => [$this->fakePng('charm1.png'), $this->fakePng('charm2.png')],
        ])->assertRedirect('/admin/products');

        $product = Product::where('name', 'Ocean Charm')->firstOrFail();
        $images = $product->images()->orderBy('sort_order')->get();

        $this->assertCount(2, $images);
        $this->assertTrue($images[0]->is_primary);
        $this->assertFalse($images[1]->is_primary);
        $disk->assertExists($images[0]->image_url);
        $disk->assertExists($images[1]->image_url);

        // Ganti foto utama ke foto ke-2
        $this->patch("/admin/products/{$product->id}/images/{$images[1]->id}/primary")
            ->assertRedirect();

        $this->assertFalse($images[0]->fresh()->is_primary);
        $this->assertTrue($images[1]->fresh()->is_primary);

        // Hapus foto ke-2 (foto utama) -> foto ke-1 harus otomatis promosi jadi primary lagi
        $deletedPath = $images[1]->image_url;
        $this->delete("/admin/products/{$product->id}/images/{$images[1]->id}")
            ->assertRedirect();

        $disk->assertMissing($deletedPath);
        $this->assertTrue($images[0]->fresh()->is_primary);

        // Hapus produk -> foto tersisa juga terhapus dari storage
        $remainingPath = $images[0]->image_url;
        $this->delete("/admin/products/{$product->id}")
            ->assertRedirect('/admin/products');

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        $disk->assertMissing($remainingPath);
    }

    public function test_admin_can_manage_flexible_variants_and_inventory_alerts(): void
    {
        $admin = $this->createUser('admin', 'admin@artuscatus.com');
        $category = Category::create(['name' => 'Bracelet', 'slug' => 'bracelet']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Matcha Bracelet',
            'slug' => 'matcha-bracelet',
            'description' => 'Green beads bracelet',
            'base_price' => 85000,
            'estimated_days' => 3,
            'is_available' => true,
        ]);

        $this->actingAs($admin);

        // 1. Tambah jenis varian baru (W-11)
        $this->post('/admin/variant-options', ['name' => 'Ukuran'])
            ->assertRedirect('/admin/variant-options');
        $option = VariantOption::where('name', 'Ukuran')->firstOrFail();

        // 2. Tambah varian produk dengan stok awal 3 -> otomatis buat Inventory berstatus 'Hampir habis'
        $this->post("/admin/products/{$product->id}/variants", [
            'sku' => 'AC-MTC-16',
            'name' => 'Ukuran 16cm',
            'price' => 85000,
            'initial_stock' => 3,
            'is_active' => 1,
            'option_ids' => [$option->id],
            'option_values' => ['16cm'],
        ])->assertRedirect("/admin/products/{$product->id}/variants");

        $variant = ProductVariant::where('sku', 'AC-MTC-16')->firstOrFail();
        $inventory = Inventory::where('product_variant_id', $variant->id)->firstOrFail();

        $this->assertEquals('Hampir habis', $inventory->availability);

        // Jenis varian tidak boleh dihapus selama masih dipakai produk
        $this->delete("/admin/variant-options/{$option->id}")
            ->assertSessionHas('error');
        $this->assertDatabaseHas('variant_options', ['id' => $option->id]);

        // 3. Restock di Inventory -> status berubah ke Habis lalu ke Tersedia (W-12)
        $this->patch("/admin/inventories/{$inventory->id}", [
            'quantity' => 0,
            'min_stock' => 5,
        ])->assertRedirect();
        $this->assertEquals('Habis', $inventory->fresh()->availability);

        $this->patch("/admin/inventories/{$inventory->id}", [
            'quantity' => 20,
            'min_stock' => 5,
        ])->assertRedirect();
        $this->assertEquals('Tersedia', $inventory->fresh()->availability);

        // 4. Dashboard Admin menampilkan grafik Chart.js & data (W-09)
        $this->get('/admin')
            ->assertStatus(200)
            ->assertSee('salesTrendChart')
            ->assertSee('inventoryStatusChart')
            ->assertSee('Upcoming Pre-Order Deadlines');

        // 5. Hapus varian -> harus Soft Delete (baris tetap ada dengan deleted_at terisi)
        $this->delete("/admin/products/{$product->id}/variants/{$variant->id}")
            ->assertRedirect("/admin/products/{$product->id}/variants");
        $this->assertSoftDeleted('product_variants', ['id' => $variant->id]);
    }
}