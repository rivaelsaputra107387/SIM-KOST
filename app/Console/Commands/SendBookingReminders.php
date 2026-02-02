<?php

namespace App\Console\Commands;

use App\Services\WhatsAppService;
use Illuminate\Console\Command;

class SendBookingReminders extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'booking:send-reminders {--force : Force send even if not scheduled}';

    /**
     * The console command description.
     */
    protected $description = 'Send booking reminders to users via WhatsApp';

    protected $whatsappService;

    public function __construct(WhatsAppService $whatsappService)
    {
        parent::__construct();
        $this->whatsappService = $whatsappService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Processing chatbot notifications...');

        $results = $this->whatsappService->processPendingNotifications();

        $this->info("Processed: {$results['processed']} notifications");
        $this->info("Success: {$results['success']}");
        
        if ($results['failed'] > 0) {
            $this->warn("Failed: {$results['failed']}");
        }

        $this->info('Done!');
        
        return Command::SUCCESS;
    }
}