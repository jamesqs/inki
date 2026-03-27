@extends('emails.layout')

@section('content')
    <h2>Új ingatlan élőben! 🎉</h2>

    <p>Egy új ingatlan hirdetés automatikusan élőbe került:</p>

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
        <span style="color: #28a745; font-weight: 600;">✅ Élőben</span>
    </div>

    <div class="info-box">
        <strong>Felhasználó adatai:</strong><br>
        <strong>Név:</strong> {{ $user->name }}<br>
        <strong>Email:</strong> {{ $user->email }}<br>
        @if($user->phone)
            <strong>Telefon:</strong> {{ $user->phone }}<br>
        @endif
        <strong>Felhasználó ID:</strong> #{{ $user->id }}
    </div>

    @if($estate->description)
        <div class="info-box">
            <strong>Leírás:</strong><br>
            <p style="margin: 10px 0;">{{ Str::limit($estate->description, 200) }}</p>
        </div>
    @endif

    <div class="info-box">
        <strong>Ingatlan adatai:</strong><br>
        <strong>Hirdetés típusa:</strong> {{ $estate->listing_type === 'sale' ? 'Eladó' : 'Kiadó' }}<br>
        @if($estate->location)
            <strong>Lokáció:</strong> {{ $estate->location->name }}<br>
        @endif
        @if($estate->category)
            <strong>Kategória:</strong> {{ $estate->category->name }}<br>
        @endif
        <strong>Élőbe került:</strong> {{ $estate->published_at ? $estate->published_at->format('Y-m-d H:i') : now()->format('Y-m-d H:i') }}
    </div>

    <center>
        <a href="{{ config('app.admin_url') }}/ingatlan/{{ $estate->id }}" class="button" style="background: #667eea;">
            Ingatlan megtekintése
        </a>
    </center>

    <p style="margin-top: 20px; color: #777; font-size: 14px;">
        Ez az ingatlan automatikusan élőbe került, mert teljesítette az összes feltételt. Ha probléma merül fel, bármikor visszavonhatod vagy módosíthatod az adminon.
    </p>
@endsection
