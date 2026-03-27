@extends('emails.layout')

@section('content')
    <h2>Ingatlan piszkozatba visszavonva</h2>

    <p>Kedves {{ $user->name }}!</p>

    <p>Értesítünk, hogy a következő élő ingatlan hirdetésed <strong>piszkozatba lett visszavonva</strong> egy adminisztrátor által:</p>

    @if($firstPhoto)
        <div style="text-align: center; margin: 20px 0;">
            <img src="{{ $firstPhoto }}" alt="{{ $estate->name }}" style="max-width: 100%; height: auto; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
        </div>
    @endif

    <div class="info-box">
        <strong>{{ $estate->name }}</strong><br>
        @if($estate->price)
            <span style="color: #667eea; font-size: 18px; font-weight: 600;">
                {{ number_format($estate->price, 0, ',', ' ') }} {{ $estate->currency }}
            </span>
        @endif
        <br><br>
        <span style="color: #ff9800; font-weight: 600;">📝 Piszkozat</span>
    </div>

    <div class="info-box" style="border-left-color: #ff9800;">
        <strong>Visszavonás oka:</strong><br>
        <p style="margin: 10px 0;">{{ $reason }}</p>
    </div>

    <p>Kérjük, javítsd ki a megadott problémákat és küldd be újra a hirdetésed. Az ingatlanod most piszkozat állapotban van, így szerkesztheted.</p>

    <center>
        <a href="{{ config('app.frontend_url') }}/dashboard/properties/{{ $estate->id }}/edit" class="button">Hirdetés szerkesztése</a>
    </center>

    <p>Ha kérdésed van a visszavonással kapcsolatban, fordulj hozzánk bizalommal!</p>

    <p>Üdvözlettel,<br>Az Inki csapata</p>
@endsection
