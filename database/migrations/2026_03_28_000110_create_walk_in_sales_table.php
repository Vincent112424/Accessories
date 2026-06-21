<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('walk_in_sales')) {
            Schema::drop('walk_in_sales');
        }

        Schema::create('walk_in_sales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('walk_in_transactions')->cascadeOnDelete();
            $table->unsignedInteger('product_id');
            $table->unsignedInteger('quantity');
            $table->decimal('unit_price', 10, 2);
            $table->decimal('total_price', 10, 2);
            $table->string('payment_method', 20);
            $table->timestamps();

            $table->index('product_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('walk_in_sales');
    }
};
