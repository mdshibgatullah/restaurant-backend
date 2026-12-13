<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->boolean('is_admin')->default(false)->after('password');
        });

        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->string('name', 80);
            $t->unsignedSmallInteger('sort')->default(0);
            $t->timestamps();
        });

        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->foreignId('category_id')->constrained()->cascadeOnDelete();
            $t->string('name', 120);
            $t->text('description')->nullable();
            $t->decimal('price', 10, 2);
            $t->string('image')->nullable();
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->string('code', 12)->unique();
            $t->string('customer_name', 100);
            $t->string('phone', 20);
            $t->enum('type', ['dine_in', 'takeaway', 'delivery']);
            $t->string('table_no', 20)->nullable();
            $t->string('address')->nullable();
            $t->string('note', 500)->nullable();
            $t->decimal('total', 10, 2);
            $t->enum('status', ['pending', 'preparing', 'ready', 'completed', 'cancelled'])->default('pending');
            $t->timestamps();
        });

        Schema::create('order_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('order_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $t->string('name', 120);
            $t->decimal('price', 10, 2);
            $t->unsignedSmallInteger('qty');
        });

        Schema::create('reservations', function (Blueprint $t) {
            $t->id();
            $t->string('name', 100);
            $t->string('phone', 20);
            $t->unsignedTinyInteger('guests');
            $t->dateTime('reserved_at');
            $t->string('note', 500)->nullable();
            $t->enum('status', ['pending', 'confirmed', 'cancelled'])->default('pending');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('products');
        Schema::dropIfExists('categories');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('is_admin'));
    }
};
