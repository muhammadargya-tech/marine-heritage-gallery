<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body { margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f6f9fc; }
        .wrapper { width: 100%; background-color: #f6f9fc; padding: 40px 20px; }
        .container { max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 12px rgba(16, 45, 69, 0.1); }
        .header { background-color: #102d45; padding: 32px 40px; text-align: center; }
        .header h1 { margin: 0; color: #ffffff; font-size: 24px; font-weight: 600; }
        .content { padding: 40px; }
        .content p { margin: 0 0 16px; color: #475569; font-size: 16px; line-height: 1.6; }
        .details { background-color: #f6f9fc; border-radius: 8px; padding: 24px; margin: 24px 0; }
        .details-row { display: flex; justify-content: space-between; padding: 8px 0; border-bottom: 1px solid #e2e8f0; }
        .details-row:last-child { border-bottom: none; }
        .details-label { font-weight: 600; color: #1e293b; }
        .details-value { color: #475569; }
        .button { display: inline-block; background-color: #102d45; color: #ffffff; text-decoration: none; padding: 14px 32px; border-radius: 8px; font-weight: 600; margin: 24px 0; }
        .button:hover { background-color: #163a57; }
        .footer { padding: 32px 40px; text-align: center; color: #64748b; font-size: 14px; border-top: 1px solid #e2e8f0; }
        .footer a { color: #1f6f92; text-decoration: none; }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="container">
            <div class="header">
                <h1>{{ __('messages.email.confirmation.title') }}</h1>
            </div>
            <div class="content">
                <p>{{ __('messages.email.confirmation.greeting', ['name' => $reservation->name]) }}</p>
                <p>{{ __('messages.email.confirmation.intro') }}</p>

                <div class="details">
                    <div class="details-row">
                        <span class="details-label">{{ __('messages.email.confirmation.code') }}</span>
                        <span class="details-value">{{ $reservation->code ?? $reservation->booking_code }}</span>
                    </div>
                    <div class="details-row">
                        <span class="details-label">{{ __('messages.email.confirmation.type') }}</span>
                        <span class="details-value">{{ isset($reservation->visit_date) ? __('messages.reservasi.visit.title') : __('messages.reservasi.room.title') }}</span>
                    </div>
                    <div class="details-row">
                        <span class="details-label">{{ __('messages.email.confirmation.date') }}</span>
                        <span class="details-value">{{ ($reservation->visit_date ?? $reservation->booking_date)->isoFormat('dddd, D MMMM Y') }}</span>
                    </div>
                    @if(isset($reservation->booking_date))
                    <div class="details-row">
                        <span class="details-label">{{ __('messages.email.confirmation.time') }}</span>
                        <span class="details-value">{{ $reservation->start_time }} - {{ $reservation->end_time }}</span>
                    </div>
                    @endif
                    <div class="details-row">
                        <span class="details-label">{{ __('messages.email.confirmation.visitors') }}</span>
                        <span class="details-value">{{ $reservation->group_size ?? $reservation->participants }} {{ __('messages.email.confirmation.people') }}</span>
                    </div>
                </div>

                <p>{{ __('messages.email.confirmation.action') }}</p>

                <center>
                    <a href="{{ route('reservasi.confirm', $reservation->confirmation_token) }}" class="button">
                        {{ __('messages.email.confirmation.button') }}
                    </a>
                </center>

                <p style="color: #64748b; font-size: 14px; margin-top: 24px;">
                    {{ __('messages.email.confirmation.expire') }}
                </p>

                <p style="color: #64748b; font-size: 14px;">
                    {{ __('messages.email.confirmation.alternate') }}<br>
                    <a href="{{ route('reservasi.confirm', $reservation->confirmation_token) }}" style="color: #1f6f92; word-break: break-all;">
                        {{ route('reservasi.confirm', $reservation->confirmation_token) }}
                    </a>
                </p>
            </div>
            <div class="footer">
                <p>{{ __('messages.email.confirmation.footer') }}</p>
                <p><a href="{{ url('/') }}">Marine Heritage Gallery</a></p>
            </div>
        </div>
    </div>
</body>
</html>
