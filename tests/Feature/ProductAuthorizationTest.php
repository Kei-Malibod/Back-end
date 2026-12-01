<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Shop;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_ignores_submitted_admin_role_and_requires_authentication_for_products(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'New Buyer', 'email' => 'buyer@example.test',
            'password' => 'password123', 'password_confirmation' => 'password123',
            'role' => 'admin',
        ])->assertCreated()->assertJsonPath('user.role', 'buyer')->assertJsonMissingPath('user.password');

        $this->assertSame('buyer', User::where('email', 'buyer@example.test')->firstOrFail()->role);
        $this->getJson('/api/products')->assertUnauthorized();
        $this->withToken($response->json('token'))->getJson('/api/products')->assertOk();
        $this->postJson('/api/products', [])->assertForbidden();
        $this->postJson('/api/logout')->assertOk();
        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_login_rejects_bad_credentials_and_registration_rejects_duplicate_email(): void
    {
        $this->postJson('/api/register', [
            'name' => 'Reader', 'email' => 'reader@example.test',
            'password' => 'password123', 'password_confirmation' => 'password123',
        ])->assertCreated()->assertJsonMissingPath('user.password');

        $this->postJson('/api/register', [
            'name' => 'Reader Two', 'email' => 'reader@example.test',
            'password' => 'password123', 'password_confirmation' => 'password123',
        ])->assertUnprocessable()->assertJsonValidationErrors('email');

        $this->postJson('/api/login', ['email' => 'reader@example.test', 'password' => 'wrong-password'])
            ->assertUnauthorized();
        $this->postJson('/api/login', ['email' => 'reader@example.test', 'password' => 'password123'])
            ->assertOk()->assertJsonPath('user.role', 'buyer')->assertJsonStructure(['token']);
    }

    public function test_buyer_cannot_update_or_delete_products(): void
    {
        $buyer = User::factory()->create(['role' => 'buyer']);
        $shop = Shop::create(['owner_id' => $buyer->id, 'name' => 'Shop', 'slug' => 'buyer-shop']);
        $category = Category::create(['name' => 'Supplies']);
        $product = Product::create(['shop_id' => $shop->id, 'category_id' => $category->id,
            'name' => 'Pen', 'slug' => 'pen', 'price' => 10, 'stock' => 2]);
        $this->withToken($buyer->createToken('buyer-test')->plainTextToken);
        $this->getJson("/api/products/{$product->id}")->assertOk();
        $this->patchJson("/api/products/{$product->id}", ['name' => 'Not Allowed'])->assertForbidden();
        $this->deleteJson("/api/products/{$product->id}")->assertForbidden();
    }

    public function test_admin_can_create_update_and_delete_a_product(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $shop = Shop::create(['owner_id' => $admin->id, 'name' => 'Admin Shop', 'slug' => 'admin-shop']);
        $category = Category::create(['name' => 'Electronics']);
        $token = $admin->createToken('test')->plainTextToken;

        $created = $this->withToken($token)->postJson('/api/products', [
            'shop_id' => $shop->id, 'category_id' => $category->id,
            'name' => 'Mouse', 'slug' => 'mouse', 'price' => 499, 'stock' => 4,
        ])->assertCreated();
        $id = $created->json('data.id');
        $this->getJson("/api/products/{$id}")->assertOk();
        $this->patchJson("/api/products/{$id}", ['name' => 'Updated Mouse'])->assertOk()->assertJsonPath('data.name', 'Updated Mouse');
        $this->deleteJson("/api/products/{$id}")->assertNoContent();
        $this->assertNull(Product::find($id));
    }
}
