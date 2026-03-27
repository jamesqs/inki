@extends('emails.layout')

@section('content')
    <h2>Új üzenet érkezett!</h2>

    <p>Kedves {{ $receiver->name }}!</p>

    <p><strong>{{ $sender->name }}</strong> üzenetet küldött neked a következő ingatlannal kapcsolatban:</p>

    <div class="info-box" style="display: flex; align-items: center; gap: 15px; padding: 15px;">
        @if($firstPhoto)
            <div style="flex-shrink: 0;">
                <img src="{{ $firstPhoto }}" alt="{{ $estate->name }}" style="width: 120px; height: 90px; object-fit: cover; border-radius: 6px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
            </div>
        @endif
        <div style="flex-grow: 1;">
            <strong style="display: block; margin-bottom: 5px;">{{ $estate->name }}</strong>
            @if($estate->price)
                <span style="color: #667eea; font-size: 16px; font-weight: 600;">
                    {{ number_format($estate->price, 0, ',', ' ') }} {{ $estate->currency ?? 'HUF' }}
                </span>
            @endif
        </div>
    </div>

    <div class="info-box" style="background-color: #f8f9fa; border-left: 4px solid #667eea;">
        <strong style="color: #667eea;">Üzenet tartalma:</strong><br><br>
        <p style="margin: 0; white-space: pre-wrap;">{{ $messageContent }}</p>
    </div>

    <p>Kattints az alábbi gombra az üzenet megtekintéséhez és a válaszadáshoz:</p>

    <center>
        <a href="{{ $messageUrl }}" class="button">Üzenet megtekintése és válasz</a>
    </center>

    <div class="info-box">
        <strong>Tipp:</strong> A gyors válaszadás növeli az esélyt az üzlet sikeres lezárására!
    </div>

    <p>Üdvözlettel,<br>Az Inki csapata</p>
@endsection
