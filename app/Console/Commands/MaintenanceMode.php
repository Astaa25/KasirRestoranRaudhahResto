<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class MaintenanceMode extends Command
{
    protected $signature = 'system:maintenance {action : up or down} {--message= : Custom maintenance message} {--retry= : Retry after seconds}';
    protected $description = 'Toggle system maintenance mode with custom options';

    public function handle()
    {
        $action = $this->argument('action');
        
        if (!in_array($action, ['up', 'down'])) {
            $this->error('Action must be either "up" or "down"');
            return 1;
        }

        if ($action === 'down') {
            $this->enableMaintenanceMode();
        } else {
            $this->disableMaintenanceMode();
        }

        return 0;
    }

    private function enableMaintenanceMode()
    {
        $message = $this->option('message') ?: 'Sistem sedang dalam pemeliharaan. Silakan coba lagi nanti.';
        $retry = $this->option('retry') ?: 60;

        $options = [
            '--render' => 'errors::503',
            '--retry' => $retry,
        ];

        // Create custom maintenance message
        $this->createMaintenanceView($message);

        Artisan::call('down', $options);

        $this->info('🔧 System is now in maintenance mode');
        $this->info("📝 Message: {$message}");
        $this->info("⏱️  Retry after: {$retry} seconds");
        
        // Log maintenance mode activation
        \Log::info('System maintenance mode activated', [
            'message' => $message,
            'retry' => $retry,
            'activated_by' => 'console',
            'activated_at' => now()
        ]);
    }

    private function disableMaintenanceMode()
    {
        Artisan::call('up');
        
        $this->info('✅ System is now live');
        
        // Log maintenance mode deactivation
        \Log::info('System maintenance mode deactivated', [
            'deactivated_by' => 'console',
            'deactivated_at' => now()
        ]);
    }

    private function createMaintenanceView($message)
    {
        $viewContent = <<<HTML
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Dalam Pemeliharaan - Raudhah Resto</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-orange-50 to-orange-100 min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full mx-4">
        <div class="bg-white rounded-lg shadow-xl p-8 text-center">
            <div class="mb-6">
                <div class="w-20 h-20 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-tools text-orange-600 text-3xl"></i>
                </div>
                <h1 class="text-2xl font-bold text-gray-800 mb-2">Sistem Dalam Pemeliharaan</h1>
                <p class="text-gray-600">{$message}</p>
            </div>
            
            <div class="mb-6">
                <div class="flex items-center justify-center space-x-2 text-orange-600">
                    <div class="w-2 h-2 bg-orange-600 rounded-full animate-bounce"></div>
                    <div class="w-2 h-2 bg-orange-600 rounded-full animate-bounce" style="animation-delay: 0.1s"></div>
                    <div class="w-2 h-2 bg-orange-600 rounded-full animate-bounce" style="animation-delay: 0.2s"></div>
                </div>
            </div>
            
            <div class="text-sm text-gray-500">
                <p class="mb-2">
                    <i class="fas fa-clock mr-2"></i>
                    Estimasi selesai: <span id="countdown">Beberapa menit lagi</span>
                </p>
                <p>
                    <i class="fas fa-envelope mr-2"></i>
                    Hubungi kami jika ada pertanyaan
                </p>
            </div>
            
            <div class="mt-6 pt-6 border-t border-gray-200">
                <p class="text-xs text-gray-400">© 2026 Raudhah Resto - Sistem Manajemen Restoran</p>
            </div>
        </div>
    </div>

    <script>
        // Auto refresh every 30 seconds
        setTimeout(function() {
            window.location.reload();
        }, 30000);
        
        // Simple countdown (visual only)
        let minutes = 5;
        const countdownElement = document.getElementById('countdown');
        
        setInterval(function() {
            if (minutes > 0) {
                countdownElement.textContent = minutes + ' menit lagi';
                minutes--;
            } else {
                countdownElement.textContent = 'Segera selesai...';
            }
        }, 60000);
    </script>
</body>
</html>
HTML;

        // Save to resources/views/errors/503.blade.php
        $viewPath = resource_path('views/errors');
        if (!is_dir($viewPath)) {
            mkdir($viewPath, 0755, true);
        }
        
        file_put_contents($viewPath . '/503.blade.php', $viewContent);
    }
}