<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('phone', 20)->nullable()->unique()->after('email');
        });

        Schema::create('dining_tables', function (Blueprint $t) {
            $t->id();
            $t->string('name', 40);
            $t->timestamps();
        });

        Schema::create('coupons', function (Blueprint $t) {
            $t->id();
            $t->string('code', 30)->unique();
            $t->enum('type', ['percent', 'fixed']);
            $t->decimal('value', 10, 2);
            $t->boolean('active')->default(true);
            $t->timestamps();
        });

        Schema::table('orders', function (Blueprint $t) {
            $t->foreignId('user_id')->nullable()->after('id')->constrained()->nullOnDelete();
            $t->foreignId('dining_table_id')->nullable()->after('table_no')->constrained('dining_tables')->nullOnDelete();
            $t->decimal('subtotal', 10, 2)->default(0)->after('note');
            $t->decimal('delivery_fee', 10, 2)->default(0)->after('subtotal');
            $t->decimal('discount', 10, 2)->default(0)->after('delivery_fee');
            $t->string('coupon_code', 30)->nullable()->after('discount');
            $t->string('payment_method', 20)->default('cash')->after('coupon_code');
            $t->decimal('paid', 10, 2)->default(0)->after('total');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $t) {
            $t->dropConstrainedForeignId('user_id');
            $t->dropConstrainedForeignId('dining_table_id');
            $t->dropColumn(['subtotal', 'delivery_fee', 'discount', 'coupon_code', 'payment_method', 'paid']);
        });
        Schema::dropIfExists('coupons');
        Schema::dropIfExists('dining_tables');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('phone'));
    }
};
