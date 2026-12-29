<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body style="margin:0;padding:0;font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;background:#f6f9fc;">
    <div style="width:100%;padding:32px 16px;background:#f6f9fc;">
        <div style="max-width:620px;margin:0 auto;background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 4px 12px rgba(16,45,69,0.10);">
            <div style="background:#102d45;padding:28px 32px;">
                <p style="margin:0 0 6px;color:#9ed4f3;font-size:11px;letter-spacing:0.2em;text-transform:uppercase;">Marine Heritage Gallery</p>
                <h1 style="margin:0;color:#ffffff;font-size:22px;font-weight:600;line-height:1.3;">{{ $title }}</h1>
            </div>
            <div style="padding:32px;">
                @foreach($lines as $line)
                    <p style="margin:0 0 12px;color:#334155;font-size:15px;line-height:1.7;">{{ $line }}</p>
                @endforeach

                @if($actionUrl)
                    <div style="margin:28px 0 8px;">
                        <a href="{{ $actionUrl }}" style="display:inline-block;background:#102d45;color:#ffffff;text-decoration:none;padding:14px 28px;border-radius:8px;font-weight:600;font-size:14px;">
                            Buka Dashboard Admin
                        </a>
                    </div>
                    <p style="margin:16px 0 0;color:#64748b;font-size:13px;line-height:1.7;">
                        Jika tombol tidak berfungsi, buka link ini:<br>
                        <a href="{{ $actionUrl }}" style="color:#1f6f92;word-break:break-all;">{{ $actionUrl }}</a>
                    </p>
                @endif
            </div>
            <div style="padding:20px 32px;border-top:1px solid #e2e8f0;color:#64748b;font-size:12px;line-height:1.7;">
                Email otomatis dari sistem Marine Heritage Gallery.
            </div>
        </div>
    </div>
</body>
</html>
