@extends('emails.layout')

@section('content')
    <h2>Ingatlan elutasítva</h2>

    <p>Kedves {{ $user->name }}!</p>

    <p>Sajnálattal értesítünk, hogy a következő ingatlan hirdetésed <strong>nem került jóváhagyásra</strong>:</p>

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
        <span style="color: #dc3545; font-weight: 600;">✗ Elutasítva</span>
    </div>

    <div class="info-box" style="border-left-color: #dc3545;">
        <strong>Elutasítás oka:</strong><br>
        <p style="margin: 10px 0;">{{ $rejectionReason }}</p>
    </div>

    <p>Kérjük, javítsd ki a megadott problémákat és küldd be újra a hirdetésed. Ha kérdésed van az elutasítással kapcsolatban, fordulj hozzánk bizalommal!</p>

    <div class="info-box">
        <strong>Gyakori elutasítási okok:</strong>
        <ul style="margin: 10px 0; padding-left: 20px;">
            <li>Nem megfelelő minőségű képek</li>
            <li>Hiányos vagy pontatlan leírás</li>
            <li>Nem megfelelő kategória</li>
            <li>Szabályzat megsértése</li>
        </ul>
    </div>

    <center>
        <a href="{{ config('app.frontend_url') }}/dashboard/properties/{{ $estate->id }}/edit" class="button">Hirdetés szerkesztése</a>
    </center>

    <p>Köszönjük a megértésed!</p>

    <p>Üdvözlettel,<br>Az Inki csapata</p>
@endsection
