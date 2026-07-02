<?php
namespace App\Jobs;

use App\CentralLogics\Helpers;
use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class UpdateOrderDistanceJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 60000;
    public $failOnTimeout = false;
    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $epsilon = 0.00001; // Define a small tolerance value
        $batchSize = 100; // Define a suitable batch size

        Order::with('restaurant')
            ->where('distance', '<', $epsilon)
            ->chunk($batchSize, function ($ordersWithNoDistance) {
                foreach ($ordersWithNoDistance as $order) {
                    $address = json_decode($order->delivery_address);
                    $restaurant = $order->restaurant;

                    Helpers::update_order_status($address, $restaurant, $order);

                    $order->save();
                }
            });
    }
}
