<?php

namespace Tests\Feature;

use App\Models\Catalog;
use App\Models\Category;
use App\Models\User;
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
            'password' => Hash::make('secret123'),
        ]);
        $user->role = $role;
        $user->save();

        return $user;
    }

    public function test_guest_can_view_public_pages_and_is_redirected_from_protected_routes(): void
    {
        $category = Category::create([
            'name' => 'Bracelet',
            'slug' => 'bracelet',
            'description' => 'Handmade bracelets',
        ]);

        $product = Catalog::create([
            'category_id' => $category->id,
            'name' => 'Shadow Bracelet',
            'description' => 'Glass beads bracelet',
            'price' => 120000,
            'image' => 'products/product-10.jpeg',
        ]);

        $this->get('/')->assertStatus(200);
        $this->get('/about')->assertStatus(200);
        $this->get('/contact')->assertStatus(200);
        $this->get('/login')->assertStatus(200);
        $this->get('/catalog')->assertStatus(200)->assertSee('Shadow Bracelet');

        // Route Model Binding + ORM Relationship
        $this->get("/catalog/{$product->id}")
            ->assertStatus(200)
            ->assertSee('Shadow Bracelet')
            ->assertSee('Bracelet');

        $this->get('/categories/bracelet')
            ->assertStatus(200)
            ->assertSee('Shadow Bracelet');

        // Protected routes redirect guest to /login
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/products')->assertRedirect('/login');
    }

    public function test_searching_and_pagination_preserve_query_string(): void
    {
        $category = Category::create(['name' => 'Bracelet', 'slug' => 'bracelet']);

        for ($i = 1; $i <= 7; $i++) {
            Catalog::create([
                'category_id' => $category->id,
                'name' => "Crystal Bracelet {$i}",
                'description' => 'Handmade item',
                'price' => 50000,
                'image' => 'products/test.jpg',
            ]);
        }

        Catalog::create([
            'category_id' => $category->id,
            'name' => 'Red Bag Charm',
            'description' => 'Charm',
            'price' => 40000,
            'image' => 'products/test2.jpg',
        ]);

        $response = $this->get('/catalog?search=Crystal');
        $response->assertStatus(200);
        $response->assertSee('Crystal Bracelet 1');
        $response->assertDontSee('Red Bag Charm');
        $response->assertSee('search=Crystal&amp;page=2', false);

        $page2 = $this->get('/catalog?search=Crystal&page=2');
        $page2->assertStatus(200);
        $page2->assertSee('Crystal Bracelet 6');
        $page2->assertSee('Crystal Bracelet 7');
    }

    public function test_authentication_authorization_and_testimonial_validation(): void
    {
        $user = $this->createUser('user', 'customer@artuscatus.com');
        $category = Category::create(['name' => 'Painting', 'slug' => 'painting']);
        $product = Catalog::create([
            'category_id' => $category->id,
            'name' => 'Strength within solitude',
            'description' => 'Mini painting',
            'price' => 125000,
            'image' => 'products/product-1.jpeg',
        ]);

        // Invalid login
        $this->post('/login', [
            'email' => 'customer@artuscatus.com',
            'password' => 'wrongpass',
        ])->assertSessionHasErrors('email');

        // Valid login (user goes straight to catalog; no Dashboard link in navbar)
        $this->post('/login', [
            'email' => 'customer@artuscatus.com',
            'password' => 'secret123',
        ])->assertRedirect('/catalog');

        $this->assertAuthenticatedAs($user);
        $this->get('/catalog')->assertStatus(200)->assertDontSee('>Dashboard<', false);

        // User can open dashboard but gets 403 on admin routes
        $this->get('/dashboard')->assertStatus(200)->assertSee('User Test');
        $this->get('/admin')->assertStatus(403);
        $this->get('/products')->assertStatus(403);

        // Testimonial validation & insert form
        $this->post('/testimonials', [
            'catalog_id' => $product->id,
            'rating' => 9,
            'message' => 'hi',
        ])->assertSessionHasErrors(['rating', 'message']);

        $this->post('/testimonials', [
            'catalog_id' => $product->id,
            'rating' => 5,
            'message' => 'Really lovely handmade painting!',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('testimonials', [
            'user_id' => $user->id,
            'catalog_id' => $product->id,
            'rating' => 5,
            'message' => 'Really lovely handmade painting!',
        ]);

        // Logout
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_admin_can_create_update_and_delete_product_with_image(): void
    {
        Storage::fake('public');

        $admin = $this->createUser('admin', 'admin@artuscatus.com');
        $category = Category::create(['name' => 'Phone Charm', 'slug' => 'phone-charm']);

        // Admin login redirects directly to /admin
        $this->post('/login', [
            'email' => 'admin@artuscatus.com',
            'password' => 'secret123',
        ])->assertRedirect('/admin');

        // Admin visiting /dashboard redirects to /admin and cannot submit customer reviews
        $this->get('/dashboard')->assertRedirect('/admin');
        $this->get('/admin')->assertStatus(200);
        $this->get('/products')->assertStatus(200);
        $this->get('/products/create')->assertStatus(200);

        // Validation failure check
        $this->post('/products', [
            'name' => '',
            'price' => -10,
        ])->assertSessionHasErrors(['name', 'category_id', 'description', 'price', 'image']);

        // Store with image (1x1 valid PNG, does not require PHP GD extension)
        $pngData = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $file1 = UploadedFile::fake()->createWithContent('charm1.png', $pngData);
        $this->post('/products', [
            'category_id' => $category->id,
            'name' => 'Ocean Charm',
            'description' => 'Blue handmade phone charm',
            'price' => 35000,
            'image' => $file1,
        ])->assertRedirect('/products');

        $product = Catalog::where('name', 'Ocean Charm')->firstOrFail();
        $oldImage = $product->image;
        Storage::disk('public')->assertExists($oldImage);

        // Admin does not see review form on detail page and cannot POST /testimonials
        $this->get("/catalog/{$product->id}")->assertStatus(200)->assertDontSee('Write a Review');
        $this->post('/testimonials', [
            'catalog_id' => $product->id,
            'rating' => 5,
            'message' => 'Admin self review should be blocked',
        ])->assertStatus(403);

        // Edit page & Update with new image (old image must be deleted)
        $this->get("/products/{$product->id}/edit")->assertStatus(200)->assertSee('Ocean Charm');

        $file2 = UploadedFile::fake()->createWithContent('charm2.png', $pngData);
        $this->put("/products/{$product->id}", [
            'category_id' => $category->id,
            'name' => 'Ocean Charm Updated',
            'description' => 'Updated handmade phone charm',
            'price' => 45000,
            'image' => $file2,
        ])->assertRedirect('/products');

        $product->refresh();
        $this->assertEquals('Ocean Charm Updated', $product->name);
        $this->assertNotEquals($oldImage, $product->image);
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($product->image);

        // Delete product & verify image file deleted
        $imageToDelete = $product->image;
        $this->delete("/products/{$product->id}")->assertRedirect('/products');

        $this->assertDatabaseMissing('catalogs', ['id' => $product->id]);
        Storage::disk('public')->assertMissing($imageToDelete);
    }
}
