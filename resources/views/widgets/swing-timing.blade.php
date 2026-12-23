<x-widget title="Twee aanslagen per tel" component="swingTiming">
    <div class="space-y-4 text-sm tabular-nums">
        <fieldset :disabled="running">
            <legend class="mb-2">Verhouding tussen de tussenpozen</legend>
            <div class="flex flex-wrap gap-2">
                @foreach ([300 => '1 : 1', 360 => '3 : 2', 400 => '2 : 1'] as $ms => $ratio)
                    <button type="button" class="btn" :class="division === {{ $ms }} ? 'btn-primary' : 'btn-secondary'"
                            :aria-pressed="division === {{ $ms }}" @click="division = {{ $ms }}">{{ $ratio }}</button>
                @endforeach
            </div>
        </fieldset>
        <div class="grid grid-cols-4 gap-y-3 pr-1" aria-hidden="true">
            <template x-for="beat in 8" :key="beat">
                <div class="border-l border-line-strong px-0.5 pb-2" :class="{ 'bg-accent-soft': current === beat - 1 }">
                    <div class="mb-2 text-center" :class="{ 'font-bold text-accent': current === beat - 1 }" x-text="beat"></div>
                    <div class="relative h-2 rounded-r bg-mist">
                        <span class="absolute inset-y-0 left-0 bg-accent" :style="{ width: division / 6 + '%' }"></span>
                        <span class="absolute -top-1 left-0 h-4 w-1 bg-ink"></span>
                        <span class="absolute -top-1 h-4 w-0.5 bg-ink" :style="{ left: division / 6 + '%' }"></span>
                    </div>
                </div>
            </template>
        </div>
        <p>Elke tel duurt 600 ms. De tweede aanslag komt na <strong x-text="division + ' ms'"></strong>.
            Daarna duurt het nog <strong x-text="(600 - division) + ' ms'"></strong> tot de volgende tel.</p>
        <button type="button" class="btn btn-primary" @click="running ? stop() : play()" x-text="running ? 'Stoppen' : 'Beluisteren'"></button>
        <p role="alert" class="text-danger" x-cloak x-show="failed">Afspelen lukt niet. De streepjes laten zien wanneer de aanslagen vallen.</p>
    </div>
</x-widget>
