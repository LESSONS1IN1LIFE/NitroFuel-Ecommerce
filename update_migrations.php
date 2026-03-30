<?php
$files = glob('database/migrations/*.php');
$schemas = [
    'create_users_table' => "\$table->id();\n            \$table->string('name');\n            \$table->string('email')->unique();\n            \$table->timestamp('email_verified_at')->nullable();\n            \$table->string('password');\n            \$table->enum('role', ['Guest', 'Customer', 'Admin', 'Owner'])->default('Customer');\n            \$table->rememberToken();\n            \$table->timestamps();",
    'create_categories_table' => "\$table->id();\n            \$table->string('name');\n            \$table->string('slug')->unique();\n            \$table->boolean('is_active')->default(true);\n            \$table->timestamps();",
    'create_products_table' => "\$table->id();\n            \$table->foreignId('category_id')->constrained()->cascadeOnDelete();\n            \$table->string('name');\n            \$table->string('slug')->unique();\n            \$table->text('description');\n            \$table->decimal('price', 10, 2);\n            \$table->integer('stock')->default(0);\n            \$table->string('image')->nullable();\n            \$table->boolean('is_featured')->default(false);\n            \$table->boolean('is_active')->default(true);\n            \$table->timestamps();",
    'create_product_images_table' => "\$table->id();\n            \$table->foreignId('product_id')->constrained()->cascadeOnDelete();\n            \$table->string('image_path');\n            \$table->boolean('is_primary')->default(false);\n            \$table->timestamps();",
    'create_carts_table' => "\$table->id();\n            \$table->foreignId('user_id')->nullable()->constrained()->cascadeOnDelete();\n            \$table->string('session_id')->nullable();\n            \$table->timestamps();",
    'create_cart_items_table' => "\$table->id();\n            \$table->foreignId('cart_id')->constrained()->cascadeOnDelete();\n            \$table->foreignId('product_id')->constrained()->cascadeOnDelete();\n            \$table->integer('quantity')->default(1);\n            \$table->timestamps();",
    'create_orders_table' => "\$table->id();\n            \$table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();\n            \$table->decimal('total_amount', 10, 2);\n            \$table->enum('status', ['pending', 'shipped', 'delivered', 'cancelled'])->default('pending');\n            \$table->text('shipping_address')->nullable();\n            \$table->string('tracking_number')->nullable();\n            \$table->timestamps();",
    'create_order_items_table' => "\$table->id();\n            \$table->foreignId('order_id')->constrained()->cascadeOnDelete();\n            \$table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();\n            \$table->string('product_name');\n            \$table->decimal('price', 10, 2);\n            \$table->integer('quantity');\n            \$table->timestamps();",
    'create_reviews_table' => "\$table->id();\n            \$table->foreignId('product_id')->constrained()->cascadeOnDelete();\n            \$table->foreignId('user_id')->constrained()->cascadeOnDelete();\n            \$table->integer('rating')->default(5);\n            \$table->text('comment')->nullable();\n            \$table->boolean('is_approved')->default(false);\n            \$table->timestamps();",
    'create_wishlists_table' => "\$table->id();\n            \$table->foreignId('user_id')->constrained()->cascadeOnDelete();\n            \$table->foreignId('product_id')->constrained()->cascadeOnDelete();\n            \$table->timestamps();",
    'create_coupons_table' => "\$table->id();\n            \$table->string('code')->unique();\n            \$table->decimal('discount_amount', 10, 2);\n            \$table->boolean('is_percentage')->default(false);\n            \$table->integer('usage_limit')->nullable();\n            \$table->integer('used_count')->default(0);\n            \$table->boolean('is_active')->default(true);\n            \$table->timestamps();",
];

foreach ($files as $file) {
    if (strpos($file, 'users') !== false && strpos($file, '0001_01_01_000000') !== false) {
        $content = file_get_contents($file);
        $content = preg_replace('/\$table->id\(\);\s*\$table->string\(\'name\'\);\s*\$table->string\(\'email\'\)->unique\(\);\s*\$table->timestamp\(\'email_verified_at\'\)->nullable\(\);\s*\$table->string\(\'password\'\);\s*\$table->rememberToken\(\);\s*\$table->timestamps\(\);/', $schemas['create_users_table'], $content);
        file_put_contents($file, $content);
        echo "Updated users \n";
        continue;
    }

    foreach ($schemas as $key => $schema) {
        if (strpos($file, $key) !== false && $key !== 'create_users_table') {
            $content = file_get_contents($file);
            // Replace the default table content
            $content = preg_replace('/\$table->id\(\);.*\$table->timestamps\(\);/s', $schema, $content);
            file_put_contents($file, $content);
            echo "Updated $file\n";
        }
    }
}
