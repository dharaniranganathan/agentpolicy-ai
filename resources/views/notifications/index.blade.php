@extends('layouts.app')
@section('title', 'Notifications')
@section('content')
<div class="head">
    <div>
        <h1>{{ auth()->user()->locale === 'ta' ? 'அறிவிப்புகள்' : 'Notifications' }}</h1>
        <div class="muted">{{ $unreadCount }} {{ auth()->user()->locale === 'ta' ? 'படிக்காதவை' : 'unread' }}</div>
    </div>
    @if($unreadCount > 0)
        <form method="post" action="{{ route('notifications.read-all') }}">@csrf<button class="btn secondary" type="submit">Mark all as read</button></form>
    @endif
</div>
@forelse($notifications as $notification)
    <article class="card" style="{{ $notification->read_at ? 'opacity:.72' : 'border-left:4px solid #2257a5' }}">
        <div class="head" style="margin-bottom:8px">
            <strong>{{ data_get($notification->data, 'title', 'Notification') }}</strong>
            <span class="muted">{{ $notification->created_at->diffForHumans() }}</span>
        </div>
        <p>{{ data_get($notification->data, 'body') }}</p>
        @if(data_get($notification->data, 'renewal_date'))
            <div class="muted">Renewal date: {{ data_get($notification->data, 'renewal_date') }}</div>
        @endif
        <div class="actions" style="margin-top:12px">
            <a class="btn small" href="{{ data_get($notification->data, 'url', route('policies.index')) }}">View policies</a>
            @if(!$notification->read_at)
                <form method="post" action="{{ route('notifications.read', $notification->id) }}">@csrf<button class="btn secondary small" type="submit">Mark read</button></form>
            @endif
        </div>
    </article>
@empty
    <div class="card muted">No notifications yet. Renewal reminders will appear here when scheduled.</div>
@endforelse
<div class="pagination">{{ $notifications->links() }}</div>
@endsection
