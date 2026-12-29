<?php

namespace App\Services;

use App\Mail\AdminReservationAlert;
use App\Models\User;
use App\Notifications\ReservationEventNotification;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;

class AdminNotifier
{
    public function __construct(public TelegramService $telegram)
    {
    }

    /**
     * @param array{event:string,title:string,message:string,url:?string,meta?:array,email_subject?:string,email_lines?:array} $payload
     */
    public function notify(array $payload): void
    {
        $event = $payload['event'];
        $title = $payload['title'];
        $message = $payload['message'];
        $url = $payload['url'] ?? null;
        $meta = $payload['meta'] ?? [];

        // 1) Web bell notifications for all admin users
        try {
            $users = User::query()->get();
            if ($users->isNotEmpty()) {
                Notification::send($users, new ReservationEventNotification($event, $title, $message, $url, $meta));
            }
        } catch (\Throwable $e) {
            Log::warning('Admin DB notification failed', ['error' => $e->getMessage()]);
        }

        // 2) Email to admin notification address(es)
        $emails = $this->adminEmails();
        if (! empty($emails)) {
            try {
                Mail::to($emails)->queue(new AdminReservationAlert(
                    subjectLine: $payload['email_subject'] ?? $title,
                    title: $title,
                    lines: $payload['email_lines'] ?? [$message],
                    actionUrl: $url,
                ));
            } catch (\Throwable $e) {
                Log::warning('Admin email notification failed', ['error' => $e->getMessage()]);
            }
        }

        // 3) Telegram
        try {
            $text = $this->telegramText($payload);
            $this->telegram->broadcastToAdmins($text);
        } catch (\Throwable $e) {
            Log::warning('Admin telegram notification failed', ['error' => $e->getMessage()]);
        }
    }

    public function adminEmails(): array
    {
        $raw = (string) config('services.admin.notification_email', '');
        $emails = array_filter(array_map('trim', explode(',', $raw)));
        return array_values(array_unique($emails));
    }

    private function telegramText(array $payload): string
    {
        $title = $payload['title'] ?? 'Notifikasi';
        $lines = $payload['email_lines'] ?? [$payload['message'] ?? ''];
        $url = $payload['url'] ?? null;

        $text = "<b>" . e($title) . "</b>\n\n";
        foreach ($lines as $line) {
            $text .= e($line) . "\n";
        }
        if ($url) {
            $text .= "\n👉 <a href=\"" . e($url) . "\">Buka di Dashboard Admin</a>";
        }
        $text .= "\n\n<i>Marine Heritage Gallery</i>";
        return $text;
    }
}
