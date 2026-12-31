<button type="button" data-read-skip x-data="{ active: false }" x-show="'speechSynthesis' in window" x-cloak
        @reader-state.window="active = $event.detail.open" :aria-pressed="active" @click="$dispatch('reader-toggle')"
        class="link py-2 font-sans text-base" x-text="active ? 'Stop voorlezen' : 'Lees voor'">Lees voor</button>
