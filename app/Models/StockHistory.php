<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class StockHistory extends Model
{
    use HasFactory;

    protected $table = 'stock_history';

    protected $fillable = [
        'product_id',
        'quantity',
        'added_by',
        'note',
        'created_at',
    ];

    public $timestamps = false; // CI4 used created_at manually

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Helper to ensure table exists (migrated from CI4 logic, though Migration is better)
    public static function ensureTable()
    {
        if (!Schema::hasTable('stock_history')) {
            Schema::create('stock_history', function (Blueprint $table) {
                $table->id();
                $table->foreignId('product_id');
                $table->integer('quantity');
                $table->string('added_by')->nullable();
                $table->text('note')->nullable();
                $table->timestamp('created_at')->useCurrent();
            });
        }
    }
}
