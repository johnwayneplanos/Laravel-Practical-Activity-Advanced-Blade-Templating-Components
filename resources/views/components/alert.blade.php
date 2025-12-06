<div {{ $attributes->merge(['class' => $alertClass()]) }}>
    @if($message)
        <strong>{{ $message }}</strong><br>
    @endif

    {{ $slot }}
</div>
