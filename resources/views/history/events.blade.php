<ol class="timeline-rail timeline-events space-y-7">
    @foreach ($events as $event)
        <li style="--event-color: {{ $event['domain']['color'] }}" x-show="@js(array_column($event['domains'], 'id')).some(id => shows(id))">
            <header>
                <span>{{ $event['year_label'] }}</span>
                @foreach ($event['domains'] as $domain)
                    <a href="{{ route('history.index', ['domain' => $domain['id']]) }}#{{ $event['id'] }}" class="domain-ink" style="{{ \App\Services\ContrastColor::variables($domain['color']) }}">{{ $domain['name'] }}</a>
                @endforeach
            </header>
            <h3><a href="{{ route('history.index', ['domain' => $event['domain']['id']]) }}#{{ $event['id'] }}">{!! $markdown->inline($event['title']) !!}</a></h3>
            <p>{!! $markdown->inline($event['summary'] ?? '') !!}</p>
        </li>
    @endforeach
</ol>
