<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class UpdateDeliveryDate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:update-delivery-date';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update delivery_date to today for accepted orders';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        \App\Models\Order::where('order_status', 'accept')->update(['delivery_date' => now()->toDateString()]);
        $this->info('Delivery dates updated to today for accepted orders.');
    }
}
