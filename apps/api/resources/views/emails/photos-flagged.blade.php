@extends('emails.layout')

@section('content')
    <h2>Képek jelölve az ingatlanodon</h2>

    <p>Kedves {{ $user->name }}!</p>

    <p>Értesítünk, hogy a következő ingatlan hirdetésedben <strong>{{ count($flaggedPhotoDetails) }} kép</strong> jelölésre került egy adminisztrátor által:</p>

    <div class="info-box">
        <strong>{{ $estate->name }}</strong><br>
        @if($estate->price)
            <span style="color: #667eea; font-size: 18px; font-weight: 600;">
                {{ number_format($estate->price, 0, ',', ' ') }} {{ $estate->currency }}
            </span>
        @endif
    </div>

    <p><strong>A következő képek lettek megjelölve:</strong></p>

    @foreach($flaggedPhotoDetails as $photo)
        <div class="info-box" style="border-left-color: #dc3545; margin-bottom: 20px;">
            <strong>Kép #{{ $photo['index'] }}</strong><br>

            @if($photo['url'])
                <div style="text-align: center; margin: 15px 0;">
                    <img src="{{ $photo['url'] }}" alt="Jelölt kép #{{ $photo['index'] }}" style="max-width: 100%; max-height: 300px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                </div>
            @endif

            <strong>Jelölés oka:</strong><br>
            <p style="margin: 10px 0;">{{ $photo['reason'] }}</p>
        </div>
    @endforeach

    <div class="info-box" style="background-color: #fff3cd; border-left-color: #ffc107;">
        <strong>⚠️ Fontos információ:</strong><br>
        <p style="margin: 10px 0;">
            A jelölt képek <strong>nem jelennek meg</strong> a hirdetésedben a felhasználók számára.
            Az ingatlan hirdetésed továbbra is élő, de a problémás képek el vannak rejtve.
        </p>
    </div>

    <p>Kérjük, hogy töröldd vagy cseréld le a jelölt képeket megfelelő fotókra, hogy minden képed látható legyen a hirdetésedben.</p>

    <div class="info-box">
        <strong>Gyakori okok a képek jelölésére:</strong>
        <ul style="margin: 10px 0; padding-left: 20px;">
            <li>Rossz minőségű vagy homályos fotók</li>
            <li>Nem az ingatlanról készült képek</li>
            <li>Szerzői jogokat sértő fotók</li>
            <li>Nem megfelelő tartalom</li>
        </ul>
    </div>

    <center>
        <a href="{{ config('app.frontend_url') }}/dashboard/properties/{{ $estate->id }}/edit" class="button">Hirdetés szerkesztése</a>
    </center>

    <p>Ha kérdésed van a jelölésekkel kapcsolatban, fordulj hozzánk bizalommal!</p>

    <p>Üdvözlettel,<br>Az Inki csapata</p>
@endsection
