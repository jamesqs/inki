@extends('emails.layout')

@section('content')
    <h2>Ingatlan jóváhagyva!</h2>

    <p>Kedves {{ $user->name }}!</p>

    <p>Örömmel értesítünk, hogy a következő ingatlan hirdetésed <strong>jóváhagyásra került</strong> és mostantól látható a platformon:</p>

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
        <span style="color: #28a745; font-weight: 600;">✓ Publikálva</span>
    </div>

    <p>A hirdetésed mostantól elérhető az érdeklődők számára. Sok sikert kívánunk az ingatlan értékesítéséhez/bérbeadásához!</p>

    <div class="info-box">
        <strong>Tippek a sikeres hirdetéshez:</strong>
        <ul style="margin: 10px 0; padding-left: 20px;">
            <li>Válaszolj gyorsan az érdeklődőknek</li>
            <li>Frissítsd rendszeresen a hirdetésed</li>
            <li>Töltsd fel minél több képet</li>
            <li>Írj részletes leírást</li>
        </ul>
    </div>

    <center>
        <a href="{{ config('app.frontend_url') }}/ingatlan/{{ $estate->id }}" class="button">Hirdetés megtekintése</a>
    </center>

    <p>Üdvözlettel,<br>Az Inki csapata</p>
@endsection
