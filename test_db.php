<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$product = \App\Models\Product::first();
echo "Product ID: " . $product->id . "\n";
echo "Category ID: " . $product->category_id . "\n";
if ($product->category) {
    echo "Category Name: " . $product->category->name . "\n";
} else {
    echo "Category relation failed.\n";
}
