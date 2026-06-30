<?php

namespace App\Console\Commands;

use App\Http\Controllers\FeedController;
use Illuminate\Console\Command;


class ConsumeFeed extends Command
{
    protected $signature = 'feed:consume {file}';
    protected $description = 'Konsumsi JSON feed dan simpan ke database';
    public function handle(FeedController $controller): void
    {
        $filePath = storage_path('app/' . $this->argument('file'));
        $response = $controller->consume($filePath);
        $data = json_decode($response->getContent(), true);

        $this->info($data['message']);
    }
}
