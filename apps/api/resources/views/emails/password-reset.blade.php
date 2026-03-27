@extends('emails.layout')

@section('content')
    <h2>Jelszó visszaállítás</h2>

    <p>Kedves {{ $user->name }}!</p>

    <p>Jelszó visszaállítási kérelmet kaptunk a fiókodhoz. Ha nem te voltál, kérjük, hagyd figyelmen kívül ezt az emailt.</p>

    <p>A jelszavad visszaállításához kattints az alábbi gombra:</p>

    <center>
        <a href="{{ config('app.frontend_url') }}/reset-password?token={{ $resetToken }}&email={{ urlencode($user->email) }}" class="button">
            Jelszó visszaállítása
        </a>
    </center>

    <div class="info-box">
        <strong>Biztonsági információk:</strong>
        <ul style="margin: 10px 0; padding-left: 20px;">
            <li>Ez a link 60 percig érvényes</li>
            <li>Ha nem te kezdeményezted a jelszó visszaállítást, figyelmen kívül hagyhatod ezt az emailt</li>
            <li>Soha ne oszd meg a jelszavadat senkivel</li>
        </ul>
    </div>

    <p style="color: #777; font-size: 12px;">Ha a gomb nem működik, másold be ezt a linket a böngésződbe:<br>
    {{ config('app.frontend_url') }}/reset-password?token={{ $resetToken }}&email={{ urlencode($user->email) }}</p>

    <p>Üdvözlettel,<br>Az Inki csapata</p>
@endsection
