<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Orders previously stored only a total, so customers could not see what they
 * bought. This records contact details, the price breakdown and one row per book.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('email')->nullable()->after('name');
            $table->string('phone')->nullable()->after('email');
            $table->string('province')->nullable()->after('city');
            $table->text('notes')->nullable()->after('country');
            $table->decimal('subtotal', 10, 2)->nullable()->after('notes');
            $table->decimal('discount', 10, 2)->default(0)->after('subtotal');
            $table->decimal('shipping_fee', 10, 2)->default(0)->after('discount');
            $table->string('payment_reference')->nullable()->after('payment_method');
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id')->index();
            $table->unsignedBigInteger('book_id')->nullable()->index();
            $table->string('title');
            $table->string('author')->nullable();
            $table->string('image')->nullable();
            $table->string('condition')->nullable();
            $table->decimal('unit_price', 10, 2);
            $table->decimal('original_price', 10, 2)->nullable();
            $table->unsignedInteger('qty');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['email', 'phone', 'province', 'notes', 'subtotal', 'discount', 'shipping_fee', 'payment_reference']);
        });
    }
};
