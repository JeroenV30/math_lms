@props(['domain', 'size' => 'md', 'inherit' => false])
@php
    $path = resource_path('signs/'.$domain['id'].'.svg');
    $sizes = ['xs' => 'size-5', 'sm' => 'size-7', 'md' => 'size-8', 'lg' => 'size-11', 'xl' => 'size-14'];
@endphp
<span {{ $attributes->class(['domain-sign', 'domain-ink' => ! $inherit, $sizes[$size] ?? '']) }}
      @unless ($inherit) style="{{ \App\Services\ContrastColor::variables($domain['color']) }}" @endunless aria-hidden="true">
    @if (preg_match('/^[a-z0-9-]+$/', $domain['id']) && is_file($path))
        {!! file_get_contents($path) !!}
    @else
        {{ $domain['monogram'] }}
    @endif
</span>
