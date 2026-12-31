@if ($rendered['toc'])
    <nav class="lesson-contents" aria-label="Op deze pagina">
        <h2>Op deze pagina</h2>
        <ul>
            @foreach ($rendered['toc'] as $item)
                <li @class(['pl-3' => $item['level'] === 3])>
                    <a href="#{{ $item['id'] }}">{{ $item['title'] }}</a>
                </li>
            @endforeach
        </ul>
    </nav>
@endif
