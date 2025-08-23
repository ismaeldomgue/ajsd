@if ($message)
    <div
        x-data="{ show: true }"
        x-init="setTimeout(() => show = false, 5000)"
        x-show="show"
        class="alert txt-{{ $type }} border-{{ $type }} outline-2x alert-dismissible fade show alert-icons"
        role="alert"
    >
        <p>
            {{ $message }}
        </p>
        <button type="button" class="btn-close" @click="show = false" aria-label="Close"></button>
    </div>
@endif
