<x-widget title="Maakt het signaal verschil?" component="causalRoutes">
    <div class="space-y-4 text-sm">
        <fieldset class="space-y-2">
            <legend class="mb-1 font-semibold">Gelijk in beide gevallen</legend>
            <label class="flex items-center gap-2">
                <input type="checkbox" x-model="circuit"> Het circuit werkt
            </label>
            <label class="flex items-center gap-2">
                <input type="checkbox" x-model="manual"> De handschakelaar staat aan
            </label>
        </fieldset>
        <div aria-live="polite" aria-atomic="true">
            <div class="grid gap-2 sm:grid-cols-2">
                <template x-for="item in cases" :key="String(item.signal)">
                    <div class="rounded-md bg-mist p-3">
                        <span x-text="item.signal ? 'Met signaal' : 'Zonder signaal'"></span>
                        <div class="mt-1 flex items-center gap-2">
                            <span aria-hidden="true" class="size-4 rounded-full border" :class="item.light ? 'bg-amber-300 border-amber-700' : 'bg-white border-slate-500'"></span>
                            <strong x-text="item.light ? 'Lamp aan' : 'Lamp uit'"></strong>
                        </div>
                    </div>
                </template>
            </div>
            <p class="mt-3" x-text="changes ? 'Zonder signaal valt het licht weg.' : (circuit ? 'Ook zonder signaal brandt de lamp.' : 'Ook met signaal blijft de lamp uit.')"></p>
        </div>
    </div>
</x-widget>
