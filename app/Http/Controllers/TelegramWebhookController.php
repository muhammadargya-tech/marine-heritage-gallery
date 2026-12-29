<?php

namespace App\Http\Controllers;

use App\Models\TelegramChat;
use App\Services\TelegramService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class TelegramWebhookController extends Controller
{
    public function __invoke(Request $request, string $secret, TelegramService $telegram): Response
    {
        $expected = (string) config('services.telegram.webhook_secret');
        if ($expected === '' || ! hash_equals($expected, $secret)) {
            abort(404);
        }

        $update = $request->all();
        $message = $update['message'] ?? $update['channel_post'] ?? null;
        $text = $message['text'] ?? '';
        $chat = $message['chat'] ?? null;

        if ($chat && isset($chat['id'])) {
            $chatId = (string) $chat['id'];
            $name = trim(($chat['first_name'] ?? '') . ' ' . ($chat['last_name'] ?? '')) ?: ($chat['title'] ?? null);
            $username = $chat['username'] ?? null;

            if (str_starts_with($text, '/start')) {
                TelegramChat::updateOrCreate(
                    ['chat_id' => $chatId],
                    ['name' => $name, 'username' => $username, 'is_active' => true]
                );
                $telegram->sendMessage($chatId, "✅ Notifikasi Marine Heritage Gallery aktif.\n\nAnda akan menerima update saat ada reservasi baru atau konfirmasi email dari pengunjung.");
            }

            if (str_starts_with($text, '/stop')) {
                TelegramChat::where('chat_id', $chatId)->update(['is_active' => false]);
                $telegram->sendMessage($chatId, "🔕 Notifikasi dinonaktifkan. Kirim /start untuk mengaktifkan lagi.");
            }
        }

        return response('ok');
    }
}
