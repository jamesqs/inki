@extends('emails.layout')

@section('content')
    <h2>Ingatlan feltöltve!</h2>

    <p>Kedves {{ $user->name }}!</p>

    <p>Sikeresen feltöltötted a következő ingatlant a platformunkra:</p>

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
    </div>

    <p>A hirdetésed jelenleg <strong>ellenőrzés alatt</strong> áll. Munkatársaink hamarosan átnézik, és ha minden rendben van, jóváhagyják a publikáláshoz.</p>

    <div class="info-box">
        <strong>Mi történik most?</strong>
        <ul style="margin: 10px 0; padding-left: 20px;">
            <li>Csapatunk ellenőrzi a hirdetésed</li>
            <li>Ez általában 24 órán belül megtörténik</li>
            <li>Emailben értesítünk a jóváhagyásról</li>
            <li>Ezután a hirdetésed látható lesz a platformon</li>
        </ul>
    </div>

    <center>
        <a href="{{ config('app.frontend_url') }}/dashboard/properties" class="button">Hirdetéseim megtekintése</a>
    </center>

    <p>Köszönjük, hogy az Inki-t választottad!</p>

    <p>Üdvözlettel,<br>Az Inki csapata</p>
@endsection
