@extends('layouts.app')

@section('title', 'Users')

@section('content')

<h2>User List</h2>

<x-button class="btn-lg mb-3">Add User</x-button>

<div class="list-group">
    @each('partials.user-row', $users, 'user', 'partials.no-users')
</div>

<p class="mt-3">
    Total users:
    @foreach($users as $u)
        @if($loop->first) {{ $loop->count }} @endif
    @endforeach
</p>

@push('scripts')
<script>
    console.log("Users index loaded");
</script>
@endpush

@endsection
