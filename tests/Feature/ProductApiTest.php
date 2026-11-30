<?php

use App\Models\User;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

// Helper untuk membuat data master category & idol sebelum test CRUD
beforeEach(function () {
    DB::table('categories')->insert([
        'id' => 1,
        'name' => 'Album',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    DB::table('idols')->insert([
        'id' => 1,
        'name' => 'Hearts2Hearts',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
});

// 1. TEST AUTHENTIKASI
test('user dapat melakukan registrasi dan mendapatkan token', function () {
    $response = $this->postJson('/api/register', [
        'name' => 'Farrelino',
        'email' => 'lino@example.com',
        'password' => 'password123',
    ]);

    $response->assertStatus(201)
             ->assertJsonStructure(['message', 'user', 'access_token', 'token_type']);
});

test('user dapat login dan mendapatkan token', function () {
    $user = User::factory()->create([
        'email' => 'lino@example.com',
        'password' => bcrypt('password123'),
    ]);

    $response = $this->postJson('/api/login', [
        'email' => 'lino@example.com',
        'password' => 'password123',
    ]);

    $response->assertStatus(200)
             ->assertJsonStructure(['access_token']);
});

test('akses endpoint products tanpa token ditolak (401 Unauthenticated)', function () {
    $response = $this->getJson('/api/products');

    $response->assertStatus(401);
});

// 2. TEST OTORISASI (TOKEN ABILITIES)
test('token dengan ability products:read saja ditolak saat menambah produk (403 Forbidden)', function () {
    $user = User::factory()->create();
    Sanctum::actingAs($user, ['products:read']); // Tidak punya ability products:write

    $response = $this->postJson('/api/products', [
        'name' => 'Photocard Set',
        'price' => 150000,
        'stock' => 10,
        'category_id' => 1,
        'idol_id' => 1,
    ]);

    $response->assertStatus(403);
});

// 3. TEST CRUD LENGKAP
test('user dengan ability lengkap dapat melakukan CRUD merchandise', function () {
    $user = User::factory()->create();
    Sanctum::actingAs($user, ['products:read', 'products:write']);

    // CREATE
    $createResponse = $this->postJson('/api/products', [
        'name' => 'Mini Album Ver A',
        'price' => 280000,
        'stock' => 25,
        'category_id' => 1,
        'idol_id' => 1,
    ]);
    $createResponse->assertStatus(201)
                   ->assertJsonPath('data.name', 'Mini Album Ver A');

    $productId = $createResponse->json('data.id');

    // READ (Index & Show)
    $this->getJson('/api/products')->assertStatus(200);
    $this->getJson("/api/products/{$productId}")
         ->assertStatus(200)
         ->assertJsonPath('name', 'Mini Album Ver A');

    // UPDATE
    $this->putJson("/api/products/{$productId}", [
        'name' => 'Mini Album Ver A (Restock)',
        'price' => 300000,
    ])->assertStatus(200)
      ->assertJsonPath('data.price', 300000);

    // DELETE
    $this->deleteJson("/api/products/{$productId}")
         ->assertStatus(200);

    $this->assertDatabaseMissing('products', ['id' => $productId]);
});