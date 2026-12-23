<x-widget title="Staande golf" component="standingWave">
    <div class="flex flex-wrap justify-between gap-2 text-sm">
        <span class="font-medium text-accent">Uitwijking (cm)</span>
        <label><input type="checkbox" x-model="showParts"> Deelgolven tonen</label>
    </div>
    <svg :view-box.camel="'0 0 416 236'" class="mt-2 w-full" font-size="16" fill="#334155"
         role="img" :aria-label="'Uitwijking op de gekozen plaats ' + fmt(distance) + ' golflengten is ' + fmt(reading[2]) + ' cm.'"
         x-html="svg"></svg>
    <div class="text-center text-sm">Plaats in golflengten</div>
    <div class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
        <label>Tijd <strong x-text="fmt(time)"></strong> T
            <input type="range" min="0" max="1" step="0.025" x-model.number="time" aria-label="Tijd in perioden" class="mt-2 block w-full">
        </label>
        <label>Meetpunt <strong x-text="fmt(distance)"></strong> λ
            <input type="range" min="0" max="2" step="0.025" x-model.number="distance" aria-label="Meetpunt in golflengten" class="mt-2 block w-full">
        </label>
    </div>
    <dl class="mt-4 grid grid-cols-2 gap-3 rounded-lg bg-mist p-3 text-sm tabular-nums sm:grid-cols-3" aria-live="polite">
        <div class="text-[#9c571b]"><dt>→ Naar rechts</dt><dd class="font-semibold"><span x-text="fmt(reading[0])"></span> cm</dd></div>
        <div class="text-[#087e70]"><dt>← Naar links</dt><dd class="font-semibold"><span x-text="fmt(reading[1])"></span> cm</dd></div>
        <div class="text-accent"><dt>Som</dt><dd class="font-semibold"><span x-text="fmt(reading[2])"></span> cm</dd></div>
    </dl>
</x-widget>
