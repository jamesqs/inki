@extends('emails.layout')

@section('content')
    <h2>Új ingatlan felülvizsgálatra vár!</h2>

    <p>Egy új ingatlan hirdetést küldött be a felhasználó ellenőrzésre:</p>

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
        <span style="color: #ff9800; font-weight: 600;">⏳ Ellenőrzésre vár</span>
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
        <strong>Feltöltve:</strong> {{ $estate->created_at->format('Y-m-d H:i') }}<br>
        <strong>Beküldve felülvizsgálatra:</strong> {{ $estate->submitted_at ? $estate->submitted_at->format('Y-m-d H:i') : 'Most' }}
    </div>

    <center>
        <a href="{{ config('app.admin_url') }}/ingatlan/{{ $estate->id }}" class="button" style="background: #28a745; margin-right: 10px;">
            Jóváhagyás
        </a>
        <a href="{{ config('app.admin_url') }}/ingatlan/{{ $estate->id }}" class="button" style="background: #dc3545;">
            Elutasítás
        </a>
    </center>

    <p style="margin-top: 20px; color: #777; font-size: 14px;">
        Az ingatlan megtekintéséhez és kezeléséhez kattints a fenti gombokra vagy látogasd meg az admin felületet.
    </p>
@endsection
