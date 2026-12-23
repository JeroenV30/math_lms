<x-widget title="Twaalf pulsen" component="pulseGroups">
    <div class="space-y-4 text-sm tabular-nums">
        <fieldset :disabled="running">
            <legend class="mb-2">Een accent om de</legend>
            <div class="flex flex-wrap gap-2">
                <template x-for="size in [2, 3, 4]" :key="size">
                    <button type="button" class="btn" :class="size === group ? 'btn-primary' : 'btn-secondary'"
                            :aria-pressed="size === group" @click="group = size" x-text="size + ' pulsen'"></button>
                </template>
            </div>
        </fieldset>
        <label class="block">
            <span class="flex flex-wrap justify-between gap-2">Pulsen per minuut <strong x-text="tempo"></strong></span>
            <input type="range" min="60" max="180" step="10" x-model.number="tempo" :disabled="running" class="block w-full" aria-label="Pulsen per minuut">
        </label>
        <div class="flex flex-wrap gap-2" aria-hidden="true">
            <template x-for="block in 12 / group" :key="block">
                <div class="flex gap-1 rounded-md bg-mist p-1.5">
                    <template x-for="pulse in pattern.slice((block - 1) * group, block * group)" :key="pulse.index">
                        <span class="grid size-7 place-items-center rounded-full border border-line-strong"
                              :class="[pulse.accent ? 'bg-[#204bad] text-white font-bold' : 'bg-white', current === pulse.index ? 'ring-2 ring-offset-1 ring-ink' : '']"
                              x-text="pulse.number"></span>
                    </template>
                </div>
            </template>
        </div>
        <p x-text="(12 / group) + ' groepen van ' + group + ' pulsen. De eerste puls van elke groep klinkt sterker.'"></p>
        <button type="button" class="btn btn-primary" @click="running ? stop() : play()" x-text="running ? 'Stoppen' : 'Beluisteren'"></button>
        <p role="alert" class="text-danger" x-cloak x-show="failed">Afspelen lukt niet. Je kunt de accenten ook aan de blauwe cirkels herkennen.</p>
    </div>
</x-widget>
