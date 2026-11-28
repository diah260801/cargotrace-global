<?php

namespace App\Console\Commands;

use App\Services\NewsService;
use Illuminate\Console\Command;

class RefreshNewsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'news:refresh';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetch and synchronize maritime logistics and Indonesian trade RSS news';

    /**
     * Execute the console command.
     */
    public function handle(NewsService $newsService): int
    {
        $this->info('Starting CargoTrace News RSS synchronization...');

        $result = $newsService->refreshFeeds();

        $this->info("Successfully processed and saved {$result['saved']} items. Total active articles: {$result['total_active']}.");

        if (!empty($result['errors'])) {
            $this->warn('Encountered non-fatal feed warnings:');
            foreach ($result['errors'] as $err) {
                $this->line(" - {$err}");
            }
        }

        return Command::SUCCESS;
    }
}
