@props(['label', 'jump' => null])

<div class="reference-filter" data-filter hidden>
    <div class="reference-controls">
        <input type="search" class="input" placeholder="{{ $label }}" aria-label="{{ $label }}">
        @if ($jump)
            <select class="input" data-jump aria-label="{{ $jump }}">
                <option value="">{{ $jump }}</option>
            </select>
        @endif
        {{ $slot }}
    </div>
    <p class="text-sm text-muted" role="status"></p>
</div>
