<x-widget title="Gevolgtrekkingen onderzoeken" component="inferenceTable">
    <div class="space-y-4 text-sm">
        <div class="grid gap-2 sm:grid-cols-3">
            <template x-for="(setting, index) in settings" :key="setting.name">
                <label class="flex flex-wrap items-center justify-between gap-1 sm:block">
                    <span x-text="setting.name"></span>
                    <select class="min-w-24 rounded-md border border-line-strong bg-paper px-2 py-1 text-base text-ink sm:block sm:w-full"
                            x-model="settings[index].selected">
                        <template x-for="option in setting.options" :key="option">
                            <option :value="option" x-text="option"></option>
                        </template>
                    </select>
                </label>
            </template>
        </div>
        <table class="w-full text-center tabular-nums">
            <caption class="pb-2 text-left">P1 en P2 zijn de premissen. C is de conclusie.</caption>
            <thead>
                <tr>
                    @foreach (['P', 'Q', 'P1', 'P2', 'C'] as $name)
                        <th scope="col" class="py-2 text-center">{{ $name }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                <template x-for="(row, i) in rows" :key="i">
                    <tr class="border-t border-line" :class="row.counter ? 'bg-[#ffe1d1] font-bold text-[#803414]' : row.possible ? 'bg-mist' : ''">
                        <template x-for="(value, j) in row.values" :key="j">
                            <td class="py-2 text-center">
                                <span x-text="value ? 'W' : 'O'"></span>
                                <span x-show="j === 4 && row.counter" aria-label="tegenvoorbeeld"> ✗</span>
                            </td>
                        </template>
                    </tr>
                </template>
            </tbody>
        </table>
        <div class="text-xs text-muted">W = waar · O = onwaar · ✗ = tegenvoorbeeld</div>
        <div aria-live="polite" class="rounded-lg bg-mist p-3" x-text="verdict"></div>
    </div>
</x-widget>
