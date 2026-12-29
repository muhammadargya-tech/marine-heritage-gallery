<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body style="margin:0;padding:0;font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;background:#f6f9fc;">
    <div style="width:100%;padding:32px 16px;background:#f6f9fc;">
        <div style="max-width:620px;margin:0 auto;background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 4px 12px rgba(16,45,69,0.10);">
            <div style="background:#102d45;padding:28px 32px;">
                <p style="margin:0 0 6px;color:#9ed4f3;font-size:11px;letter-spacing:0.2em;text-transform:uppercase;">Marine Heritage Gallery</p>
                <h1 style="margin:0;color:#ffffff;font-size:22px;font-weight:600;line-height:1.3;">
                    {{ $status === 'approved' ? __('messages.email.status.approved_title') : __('messages.email.status.rejected_title') }}
                </h1>
            </div>
            <div style="padding:32px;">
                <p style="margin:0 0 16px;color:#334155;font-size:15px;line-height:1.7;">{{ __('messages.email.confirmation.greeting', ['name' => $reservation->name]) }}</p>
                <p style="margin:0 0 16px;color:#334155;font-size:15px;line-height:1.7;">
                    {{ $status === 'approved' ? __('messages.email.status.approved_intro') : __('messages.email.status.rejected_intro') }}
                </p>

                <div style="background:#f6f9fc;border-radius:8px;padding:20px 24px;margin:20px 0;">
                    <p style="margin:0 0 8px;color:#334155;font-size:14px;"><strong>{{ __('messages.email.confirmation.code') }}:</strong> {{ $reservation->code }}</p>
                    <p style="margin:0 0 8px;color:#334155;font-size:14px;"><strong>{{ __('messages.email.confirmation.type') }}:</strong> {{ isset($reservation->visit_date) ? __('messages.reservasi.visit.title') : __('messages.reservasi.room.title') }}</p>
                    <p style="margin:0 0 8px;color:#334155;font-size:14px;"><strong>{{ __('messages.email.confirmation.date') }}:</strong> {{ ($reservation->visit_date ?? $reservation->booking_date)->isoFormat('dddd, D MMMM Y') }}</p>
                    @if(isset($reservation->booking_date))
                        <p style="margin:0 0 8px;color:#334155;font-size:14px;"><strong>{{ __('messages.email.confirmation.time') }}:</strong> {{ $reservation->start_time }} - {{ $reservation->end_time }}</p>
                    @endif
                    <p style="margin:0;color:#334155;font-size:14px;"><strong>Status:</strong> {{ $status === 'approved' ? __('messages.admin.reservasi.status.confirmed') : __('messages.admin.reservasi.status.cancelled') }}</p>
                </div>

                @if($status === 'rejected' && $adminNote)
                    <div style="background:#fff7f7;border:1px solid #fecaca;border-radius:8px;padding:16px 20px;margin:20px 0;">
                        <p style="margin:0 0 6px;color:#991b1b;font-size:13px;font-weight:600;">{{ __('messages.admin.reservasi.reject_reason_label') }}</p>
                        <p style="margin:0;color:#7f1d1d;font-size:14px;line-height:1.7;">{{ $adminNote }}</p>
                    </div>
                @endif

                <p style="margin:20px 0 0;color:#475569;font-size:14px;line-height:1.7;">
                    {{ $status === 'approved' ? __('messages.email.status.approved_footer') : __('messages.email.status.rejected_footer') }}
                </p>
            </div>
            <div style="padding:20px 32px;border-top:1px solid #e2e8f0;color:#64748b;font-size:12px;line-height:1.7;">
                <p style="margin:0;">{{ __('messages.email.confirmation.footer') }}</p>
                <p style="margin:8px 0 0;"><a href="{{ url('/') }}" style="color:#1f6f92;text-decoration:none;">Marine Heritage Gallery</a></p>
            </div>
        </div>
    </div>
</body>
</html>
