@props(['domain', 'progress' => null])

{{-- Kaart van één domein (kennisdomein of toepassing): teken, naam, status, beschrijving en voortgang. --}}
@php $domainService = app(\App\Services\DomainService::class); @endphp
<a href="{{ $domainService->url($domain) }}" {{ $attributes->class(['application-link group']) }}>
    <x-domain-sign :domain="$domain" size="xl" />
    <span class="min-w-0 flex-1">
        <span class="flex flex-wrap items-baseline justify-between gap-x-3 gap-y-1">
            <span class="min-w-0 font-title text-xl font-semibold text-ink [overflow-wrap:anywhere] group-hover:underline">{{ $domain['name'] }}</span>
            @unless ($domainService->stage($domain) === 'available')
                <x-domain-status :domain="$domain" />
            @endunless
        </span>
        <span class="mt-2 block text-sm leading-relaxed text-ink-soft">{{ $domain['lead'] ?? $domain['description'] ?? '' }}</span>
        @if (($progress['read'] ?? 0) || ($progress['passed'] ?? 0))
            <span class="mt-2 block text-xs font-medium text-muted">{{ $progress['read'] }} van {{ $progress['lessons'] }} lessen gelezen</span>
        @elseif ($progress = $domainService->progressLabel($domain))
            <span class="mt-2 block text-xs font-medium text-muted">{{ $progress }} beschikbaar</span>
        @endif
    </span>
</a>
