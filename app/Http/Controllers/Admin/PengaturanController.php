<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TelegramChat;
use App\Services\AdminNotifier;
use Illuminate\View\View;

class PengaturanController extends Controller
{
    public function index(AdminNotifier $notifier): View
    {
        return view('admin.pengaturan.index', [
            'adminEmails' => $notifier->adminEmails(),
            'telegramEnabled' => $notifier->telegram->enabled(),
            'telegramSubscribers' => TelegramChat::active()->count(),
            'mailDriver' => config('mail.default'),
        ]);
    }
}
