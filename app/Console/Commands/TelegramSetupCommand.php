<?php

namespace App\Console\Commands;

use App\Services\TelegramService;
use Illuminate\Console\Command;

class TelegramSetupCommand extends Command
{
    protected $signature = 'telegram:setup {--webhook : Set webhook using APP_URL} {--pull : Pull updates and register /start subscribers}';

    protected $description = 'Setup Telegram bot and register admin chat subscribers';

    public function handle(TelegramService $telegram): int
    {
        if (! $telegram->enabled()) {
            $this->error('TELEGRAM_BOT_TOKEN belum diisi di .env');
            $this->line('1. Buka Telegram, cari @BotFather');
            $this->line('2. Ketik /newbot lalu ikuti instruksi');
            $this->line('3. Copy token ke .env: TELEGRAM_BOT_TOKEN=...');
            $this->line('4. Jalankan command ini lagi');
            return self::FAILURE;
        }

        $me = $telegram->getMe();
        if (! $me) {
            $this->error('Token tidak valid atau Telegram API tidak bisa diakses.');
            return self::FAILURE;
        }

        $username = $me['username'] ?? '(unknown)';
        $name = $me['first_name'] ?? 'Bot';
        $this->info("✅ Bot terhubung: {$name} (@{$username})");
        $this->newLine();
        $this->line('Langkah aktivasi notifikasi:');
        $this->line("1. Buka link ini di HP: https://t.me/{$username}");
        $this->line('2. Tekan START / kirim /start ke bot');
        $this->line('3. Jalankan lagi: php artisan telegram:setup --pull');
        $this->newLine();

        if ($this->option('webhook')) {
            $appUrl = rtrim((string) config('app.url'), '/');
            if (! str_starts_with($appUrl, 'https://')) {
                $this->warn('Webhook butuh APP_URL HTTPS. Lewati --webhook untuk local dev, gunakan --pull.');
            } else {
                $secret = config('services.telegram.webhook_secret') ?: 'mhg-telegram';
                $url = $appUrl . '/telegram/webhook/' . $secret;
                $ok = $telegram->setWebhook($url);
                $ok ? $this->info('✅ Webhook diset: ' . $url) : $this->error('Gagal set webhook.');
            }
        }

        if ($this->option('pull') || ! $this->option('webhook')) {
            $this->line('Mengecek update Telegram (/start)...');
            $result = $telegram->syncSubscribersFromUpdates();
            $this->info("Update diproses: {$result['updates']}. Subscriber baru: {$result['new']}. Total chat aktif diproses: {$result['total']}.");

            $count = \App\Models\TelegramChat::active()->count();
            $this->info("Total subscriber aktif di database: {$count}");

            if ($count === 0) {
                $this->warn('Belum ada subscriber. Kirim /start ke bot dulu, lalu jalankan: php artisan telegram:setup --pull');
            }
        }

        return self::SUCCESS;
    }
}
