<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('orders')) {
            return;
        }

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('email')->nullable()->index();
            $table->string('address')->nullable();
            $table->string('item')->nullable();
            $table->integer('quantity')->default(1);
            $table->string('payment')->nullable();
            $table->decimal('subtotal', 10, 2)->nullable();
            $table->decimal('tax', 10, 2)->nullable();
            $table->decimal('total', 10, 2)->nullable();
            $table->string('status', 20)->nullable()->index();
            $table->string('payment_status', 32)->nullable()->default('pending');
            $table->string('gcash_reference')->nullable();
            $table->string('gcash_receipt')->nullable();
            $table->unsignedBigInteger('deliverer_id')->nullable();
            $table->timestamp('assigned_at')->nullable();
            $table->string('courier', 50)->nullable();
            $table->string('rider_status', 30)->nullable();
            $table->string('payment_method', 30)->nullable();
            $table->decimal('total_amount', 10, 2)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};