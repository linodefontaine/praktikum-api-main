<?php

use App\Models\Product;

test('model product memiliki atribut fillable yang sesuai', function () {
    $product = new Product();

    expect($product->getFillable())->toContain(
        'name',
        'price',
        'stock',
        'category_id',
        'idol_id',
        'image'
    );
});

test('perhitungan nilai total aset stok produk berjalan akurat', function () {
    $product = new Product([
        'name' => 'Lightstick Official',
        'price' => 500000,
        'stock' => 4,
    ]);

    $totalAssetValue = $product->price * $product->stock;

    expect($totalAssetValue)->toBe(2000000);
});