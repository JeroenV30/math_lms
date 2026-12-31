<?php

namespace App\Services;

use Illuminate\Support\Collection;

final class KnowledgeMap
{
    public function __construct(
        private readonly DomainService $domains,
        private readonly CourseRegistry $courses,
        private readonly ConnectionService $connections,
    ) {}

    /** De percentages zijn onafhankelijk van de breedte van het scherm. */
    public function build(): array
    {
        $data = $this->domains->overview();
        $subjects = $this->domains->inSection('kennis')->groupBy('family');
        $families = collect($data['families'])->filter(fn ($family) => $subjects->has($family['id']));
        $lanes = $families->flatMap(fn ($family) => $subjects[$family['id']])->values();
        $rows = $lanes->pluck('id')->flip();
        $timeline = $this->connections->timeline()
            ->filter(fn ($event) => $rows->has($event['domain']['id']));
        $events = array_fill_keys($rows->keys()->all(), []);
        $periods = $this->periods($data['periods'] ?? [], $timeline);
        foreach ($timeline as $event) {
            $events[$event['domain']['id']][] = [
                'x' => $this->position($periods, $event['sort_year']),
                'id' => $event['id'],
                'year' => $event['year_label'],
                'title' => str_replace('*', '', $event['title']),
            ];
        }

        $people = [];
        foreach ($lanes as $row => $domain) {
            if (! $this->courses->has($domain['id'])) {
                continue;
            }
            foreach ($this->courses->for($domain['id'])->people() as $person) {
                if (! isset($person['sort_year'])) {
                    continue;
                }
                $id = $person['id'];
                $people[$id] ??= [
                    'label' => $data['timeline']['map_names'][$id]['label'] ?? null,
                    'align' => $data['timeline']['map_names'][$id]['align'] ?? 'center',
                    'x' => $this->position($periods, $person['sort_year']),
                ];
                $people[$id]['rows'][] = $row;
            }
        }
        $threads = array_filter($people, fn ($person) => count($person['rows']) > 1);

        return compact('lanes', 'periods', 'families', 'events', 'threads') + ['total' => $timeline->count()];
    }

    private function periods(array $periods, Collection $timeline): array
    {
        $periods = $periods ?: [['title' => 'Tijdlijn', 'width' => 100]];
        $from = min($timeline->min('sort_year') ?? 0, ($periods[0]['until'] ?? 1) - 1);
        $end = max((int) now()->year + 1, (int) $timeline->max('sort_year') + 1);
        $x = 0;
        $axis = [];
        foreach ($periods as $period) {
            $until = $period['until'] ?? max($end, $from + 1);
            $width = $period['width'] ?? 100 / count($periods);
            $axis[] = compact('from', 'until', 'x', 'width') + ['label' => $period['map_label'] ?? $period['title']];
            $x += $width;
            $from = $until;
        }

        return $axis;
    }

    /** De lange prehistorie krijgt een logaritmische schaal, de andere perioden een lineaire. */
    public function position(array $periods, int $year): float
    {
        foreach ($periods as ['from' => $from, 'until' => $until, 'x' => $x, 'width' => $width]) {
            if ($year < $until) {
                $year = max($year, $from);
                $fraction = $until < 0
                    ? log($from / $year) / log($from / $until)
                    : ($year - $from) / ($until - $from);

                return round($x + $width * $fraction, 4);
            }
        }

        return 100;
    }
}
