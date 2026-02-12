@extends('layouts.app')

@section('content')
<h4>Notifikasi</h4>

@forelse ($notifications as $notif)
    <div class="alert {{ $notif->is_read ? 'alert-secondary' : 'alert-info' }}">
        <strong>{{ $notif->title }}</strong><br>
        {{ $notif->message }}

        @if(!$notif->is_read)
        <form action="{{ route('notifications.read', $notif->id) }}"
              method="POST" class="mt-2">
            @csrf
            <button class="btn btn-sm btn-success">
                Tandai dibaca
            </button>
        </form>
        @endif
    </div>
@empty
    <p>Tidak ada notifikasi</p>
@endforelse
@endsection
