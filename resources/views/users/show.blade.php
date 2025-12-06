@extends('layouts.app')

@section('title', 'Profile: ' . $user->name)

@section('content')

<x-card>
    <x-slot name="header">
        <h4>{{ $user->name }}'s Profile</h4>
    </x-slot>

    @php
        $componentType = $user->active ? 'alert' : 'button';
    @endphp

    <x-dynamic-component :component="$componentType" type="info">
        {{ $user->name }} is {{ $user->active ? 'active' : 'inactive' }}.
    </x-dynamic-component>

    <hr>

    @if($user->active)
        <p>Status: Active</p>
    @endif

    @unless($user->active)
        <p class="text-warning">This user is inactive.</p>
    @endunless

    <h5>Bio:</h5>
    @isset($user->bio)
        @if($user->bio !== '')
            {!! nl2br(e($user->bio)) !!}
        @else
            <em>No bio provided.</em>
        @endif
    @endisset

    @isset($user->birthdate)
        @php
            $age = \Carbon\Carbon::parse($user->birthdate)->age;
        @endphp
        <p><strong>Age:</strong> {{ $age }}</p>
    @endisset

    <x-slot name="footer">
        <a href="{{ route('users.index') }}" class="btn btn-secondary">Back</a>
    </x-slot>
</x-card>

@endsection
