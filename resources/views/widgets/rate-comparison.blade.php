@php $params += ['quantity' => 'Hoeveelheid', 'unit' => 'g', 'timeunit' => 's']; @endphp
<x-widget title="Gemiddelde snelheid per tijdvak" component="rateComparison" :config="collect($params)->only(['times', 'a', 'b'])->all()">
    <div x-show="!valid" class="text-sm text-danger" x-cloak>Controleer de tijdstippen en beide meetreeksen.</div>
    <template x-if="valid">
        <div>
            <div class="flex flex-wrap items-center justify-between gap-2 text-sm">
                <span class="font-medium">{{ $params['quantity'] }} ({{ $params['unit'] }})</span>
                <label class="flex items-center gap-2">
                    <input type="checkbox" x-model="subtract" class="accent-accent">
                    Trek de beginwaarden af
                </label>
            </div>
            <svg :view-box.camel="'0 0 460 244'" class="mt-2 w-full" font-size="16" fill="#334155"
                 role="img" :aria-label="`Reeksen A en B ${subtract ? 'na aftrek van de beginwaarden' : 'met de gemeten waarden'}. Geselecteerd tijdvak van ${fmt(times[start])} tot ${fmt(times[end])}.`"
                 x-html="svg"></svg>
            <div class="text-center text-sm">Tijd ({{ $params['timeunit'] }})</div>
            <div class="mt-4 flex flex-wrap items-center justify-center gap-3">
                @foreach (['start' => 'Van', 'end' => 'Tot'] as $key => $label)
                    <label class="flex items-center gap-2">{{ $label }}
                        <select x-model.number="{{ $key }}" class="rounded-md border border-line-strong bg-paper p-2 text-ink">
                            <template x-for="(time, i) in times" :key="i">
                                <option :value="i" :disabled="{{ $key === 'start' ? 'i >= end' : 'i <= start' }}"
                                        x-text="fmt(time) + ' ' + @js($params['timeunit'])"></option>
                            </template>
                        </select>
                    </label>
                @endforeach
            </div>
            <div class="mt-4 grid gap-2 text-sm tabular-nums sm:grid-cols-2" aria-live="polite">
                @foreach (['● A', '◆ B'] as $i => $label)
                    <div class="rounded-md bg-mist p-3">
                        <span class="font-semibold {{ $i ? 'text-[#9c571b]' : 'text-accent' }}">{{ $label }}</span>
                        <span class="ml-1" x-text="fmt(increase({{ $i }}))"></span> {{ $params['unit'] }} in
                        <span x-text="fmt(duration)"></span> {{ $params['timeunit'] }}
                        <div class="mt-1 font-semibold text-ink"><span x-text="fmt(rate({{ $i }}))"></span> {{ $params['unit'] }}/{{ $params['timeunit'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </template>
</x-widget>
