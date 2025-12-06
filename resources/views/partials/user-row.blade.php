<a href="{{ route('users.show', $user->id) }}" class="list-group-item list-group-item-action">
    <strong>{{ $user->name }}</strong><br>
    <small>{{ $user->email }}</small>

    @isset($user->bio)
        @if($user->bio !== '')
            <div class="text-success small">Has bio</div>
        @else
            <div class="text-muted small">No bio yet</div>
        @endif
    @else
        <div class="text-muted small">No bio yet</div>
    @endisset
</a>
