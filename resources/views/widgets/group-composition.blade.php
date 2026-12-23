<x-widget title="De invloed van de groepsmix" component="groupComposition" :config="collect($params)->only(['low', 'high', 'reference'])->all()">
    <p x-cloak x-show="!valid" class="text-sm text-danger">Controleer de drie percentages.</p>
    <template x-if="valid">
        <div class="space-y-4 text-sm tabular-nums">
            <label class="block">Aandeel van deelgroep 2 in A <strong x-text="share + '%'"></strong>
                <input type="range" min="0" max="100" step="5" x-model.number="share"
                       aria-label="Percentage deelnemers uit deelgroep 2 in A" class="mt-2 block w-full">
            </label>
            <template x-for="group in groups" :key="group.name">
                <div>
                    <p class="mb-1 flex flex-wrap justify-between gap-x-2">
                        <span x-text="'Groep ' + group.name"></span>
                        <strong x-text="'Uitkomst ' + fmt(group.average) + '%'"></strong>
                    </p>
                    <div class="flex h-4 overflow-hidden rounded-sm" aria-hidden="true">
                        <div class="bg-[#204bad]" :style="{width: (100 - group.share) + '%'}"></div>
                        <div class="bg-[#98421d]" :style="{width: group.share + '%'}"></div>
                    </div>
                    <div class="mt-1 flex flex-wrap justify-between gap-x-2 text-xs">
                        <span class="text-[#204bad]" x-text="'Deelgroep 1 · ' + fmt(100 - group.share) + '%'"></span>
                        <span class="text-[#98421d]" x-text="'Deelgroep 2 · ' + fmt(group.share) + '%'"></span>
                    </div>
                </div>
            </template>
            <p class="rounded-lg bg-mist p-3 text-center" aria-live="polite">
                Verschil A − B<br><strong x-text="fmt(difference) + ' procentpunt'"></strong>
            </p>
        </div>
    </template>
</x-widget>
