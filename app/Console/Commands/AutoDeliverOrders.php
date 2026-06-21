<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Carbon;
use App\Models\Order;

class AutoDeliverOrders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'orders:auto-deliver';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mark assigned orders as delivered after 5 days from assignment when a courier is set.';

    public function handle(): int
    {
        // Safety: required columns must exist.
        if (!Schema::hasColumn('orders', 'assigned_at') || !Schema::hasColumn('orders', 'courier')) {
            $this->warn('orders table missing assigned_at or courier column; skipping.');
            return self::SUCCESS;
        }

        $cutoff = Carbon::now()->subDays(5);
        $eligible = Order::query()
            ->whereNotNull('courier')
            ->where('courier', '!=', '')
            ->whereNotNull('assigned_at')
            ->where('assigned_at', '<=', $cutoff)
            ->whereNotIn('status', ['delivered', 'completed'])
            ->where(function ($q) {
                $q->whereNull('payment_status')->orWhere('payment_status', '!=', 'declined');
            });

        $updated = 0;
        $eligible->chunkById(200, function ($orders) use (&$updated) {
            foreach ($orders as $order) {
                $order->update([
                    'status' => 'delivered',
                    'updated_at' => Carbon::now(),
                ]);
                $updated++;
            }
        });

        if ($updated > 0) {
            Log::info('Auto-deliver marked orders as delivered', ['updated' => $updated]);
        }

        $this->info("Auto-deliver completed. Updated {$updated} orders.");
        return self::SUCCESS;
    }
}
