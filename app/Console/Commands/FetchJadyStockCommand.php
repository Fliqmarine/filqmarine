<?php

namespace App\Console\Commands;

use App\Http\Controllers\TestController;
use Illuminate\Console\Command;

class FetchJadyStockCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'jady:fetch-stock';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetch and save Jady stock data every 5 minutes';

    /**
     * Execute the console command.
     */
    public function handle()
    {
//        $controller = new TestController();
//        $controller->fetchAndSaveJadyStock();
//
//        $this->info('✅ Jady stock data fetched successfully.');
        app(\App\Http\Controllers\TestController::class)->fetchAndSaveJadyStock();
    }
}
