<?php

namespace App\Services;

use App\Models\TelegramChat;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TelegramService
{
    public function enabled(): bool
    {
        return filled(config('services.telegram.bot_token'));
    }

    public function botToken(): ?string
    {
        return config('services.telegram.bot_token');
    }

    public function apiUrl(string $method): string
    {
        return 'https://api.telegram.org/bot' . $this->botToken() . '/' . $method;
    }

    public function getMe(): ?array
    {
        if (! $this->enabled()) {
            return null;
        }

        $response = Http::timeout(10)->get($this->apiUrl('getMe'));

        return $response->successful() ? $response->json('result') : null;
    }

    public function sendMessage(string $chatId, string $text, array $extra = []): bool
    {
        if (! $this->enabled()) {
            return false;
        }

        $payload = array_merge([
            'chat_id' => $chatId,
            'text' => $text,
            'parse_mode' => 'HTML',
            'disable_web_page_preview' => true,
        ], $extra);

        $response = Http::timeout(10)->post($this->apiUrl('sendMessage'), $payload);

        if (! $response->successful()) {
            Log::warning('Telegram sendMessage failed', [
                'chat_id' => $chatId,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
            return false;
        }

        return true;
    }

    public function broadcastToAdmins(string $text): int
    {
        if (! $this->enabled()) {
            return 0;
        }

        $sent = 0;
        TelegramChat::active()->get()->each(function (TelegramChat $chat) use ($text, &$sent) {
            if ($this->sendMessage($chat->chat_id, $text)) {
                $sent++;
            }
        });

        return $sent;
    }

    public function getUpdates(?int $offset = null, int $timeout = 0): array
    {
        if (! $this->enabled()) {
            return [];
        }

        $params = ['timeout' => $timeout];
        if ($offset !== null) {
            $params['offset'] = $offset;
        }

        $response = Http::timeout($timeout + 10)->get($this->apiUrl('getUpdates'), $params);

        if (! $response->successful()) {
            return [];
        }

        return $response->json('result', []);
    }

    public function syncSubscribersFromUpdates(): array
    {
        $updates = $this->getUpdates();
        $new = 0;
        $total = 0;

        foreach ($updates as $update) {
            $message = $update['message'] ?? $update['channel_post'] ?? null;
            $text = $message['text'] ?? '';
            $chat = $message['chat'] ?? null;

            if (! $chat || ! isset($chat['id'])) {
                continue;
            }

            $chatId = (string) $chat['id'];
            $name = trim(($chat['first_name'] ?? '') . ' ' . ($chat['last_name'] ?? '')) ?: ($chat['title'] ?? null);
            $username = $chat['username'] ?? null;

            if (str_starts_with($text, '/start')) {
                $record = TelegramChat::updateOrCreate(
                    ['chat_id' => $chatId],
                    ['name' => $name, 'username' => $username, 'is_active' => true]
                );
                $total++;
                if ($record->wasRecentlyCreated) {
                    $new++;
                }

                $this->sendMessage($chatId, "✅ Notifikasi Marine Heritage Gallery aktif.\n\nAnda akan menerima update saat ada reservasi baru atau konfirmasi email dari pengunjung.");
            }

            if (str_starts_with($text, '/stop')) {
                TelegramChat::where('chat_id', $chatId)->update(['is_active' => false]);
                $this->sendMessage($chatId, "🔕 Notifikasi dinonaktifkan. Kirim /start untuk mengaktifkan lagi.");
            }
        }

        // Mark updates as consumed
        if (! empty($updates)) {
            $lastId = max(array_column($updates, 'update_id'));
            $this->getUpdates($lastId + 1);
        }

        return ['new' => $new, 'total' => $total, 'updates' => count($updates)];
    }

    public function setWebhook(string $url): bool
    {
        if (! $this->enabled()) {
            return false;
        }

        $secret = config('services.telegram.webhook_secret');
        $payload = ['url' => $url];
        if ($secret) {
            $payload['secret_token'] = $secret;
        }

        $response = Http::timeout(10)->post($this->apiUrl('setWebhook'), $payload);
        return $response->successful() && $response->json('ok') === true;
    }
}
