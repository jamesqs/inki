@extends('emails.layout')

@section('content')
    <h2>Kedves {{ $user->name }}!</h2>

    <p>Üdvözlünk az Inki platformon, Magyarország vezető ingatlan hirdetési oldalán!</p>

    <p>Örömmel értesítünk, hogy a regisztrációd sikeresen megtörtént. Most már teljes hozzáféréssel rendelkezel platformunk összes funkciójához.</p>

    <div class="info-box">
        <strong>Mit tehetsz az Inki-n?</strong>
        <ul style="margin: 10px 0; padding-left: 20px;">
            <li>Hirdetéseid egyszerű kezelése</li>
            <li>Ingatlanok böngészése és kedvencek mentése</li>
            <li>Kapcsolatfelvétel hirdetőkkel</li>
            <li>Profilod személyre szabása</li>
        </ul>
    </div>

    <center>
        <a href="{{ config('app.frontend_url') }}/dashboard" class="button">Profilom megtekintése</a>
    </center>

    <p>Ha bármilyen kérdésed merül fel, ne habozz kapcsolatba lépni velünk.</p>

    <p>Üdvözlettel,<br>Az Inki csapata</p>
@endsection
