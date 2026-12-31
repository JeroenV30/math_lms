<?php

namespace App\Services;

use Illuminate\Support\Collection;

final class KnowledgeMap
{
    private const GROUP_GAP = 0.4;

    public function __construct(
        private readonly DomainService $domains,
        private readonly CourseRegistry $courses,
    ) {}

    /** De percentages zijn onafhankelijk van de breedte van het scherm. */
    public function build(): array
    {
        $data = $this->domains->overview();
        $subjects = $this->domains->inSection('kennis')->groupBy('family');
        $families = collect($data['families'])->filter(fn ($family) => $subjects->has($family['id']))->values();
        // Tussen twee vakgroepen zit wat extra ruimte; 'at' is de plaats in rijhoogten.
        $lanes = $families->flatMap(fn ($family, $group) => $subjects[$family['id']]->map(fn ($domain) => [
            ...$domain,
            'group' => $group,
            'ink' => $family['map_color'] ?? '#f2f7f3',
        ]))->values()->map(fn ($domain, $row) => [...$domain, 'at' => $row + $domain['group'] * self::GROUP_GAP]);
        $rows = $lanes->pluck('at', 'id');
        // Eén gebeurtenis kan per vak een andere uitleg en andere personen hebben.
        // Alleen voor de telling voegen we gelijke id's samen.
        $timelines = $rows->map(fn ($at, $id) => $this->courses->has($id)
            ? $this->courses->for($id)->timeline()
            : collect());
        $timeline = $timelines->collapse();
        $events = array_fill_keys($rows->keys()->all(), []);
        $periods = $this->periods($data['periods'] ?? [], $timeline);
        foreach ($timelines as $subject => $entries) {
            foreach ($entries as $event) {
                $events[$subject][] = [
                    'x' => $this->position($periods, $event['sort_year']),
                    'id' => $event['id'],
                    'year' => $event['year_label'],
                    'title' => str_replace('*', '', $event['title']),
                    'summary' => str_replace('*', '', $event['summary'] ?? ''),
                    'people' => $this->courses->for($subject)->peopleForEvent($event)->pluck('id')->all(),
                ];
            }
        }

        $people = [];
        foreach ($rows as $subject => $at) {
            if (! $this->courses->has($subject)) {
                continue;
            }
            foreach ($this->courses->for($subject)->people() as $person) {
                if (! isset($person['sort_year'])) {
                    continue;
                }
                $id = $person['id'];
                $people[$id] ??= [
                    'name' => $person['name'],
                    'lived' => $person['lived'] ?? '',
                    'known_for' => str_replace('*', '', $person['known_for'] ?? ''),
                    'label' => $data['timeline']['map_names'][$id]['label'] ?? null,
                    'align' => $data['timeline']['map_names'][$id]['align'] ?? 'center',
                    'x' => $this->position($periods, $person['sort_year']),
                ];
                $people[$id]['rows'][] = $at;
                $people[$id]['subjects'][] = $subject;
            }
        }
        $threads = array_filter($people, fn ($person) => count($person['rows']) > 1);
        uasort($threads, fn ($a, $b) => $a['x'] <=> $b['x']);
        $height = $lanes->isEmpty() ? 1 : $lanes->last()['at'] + 1;

        return compact('lanes', 'periods', 'families', 'events', 'threads', 'height') + ['total' => $timeline->unique('id')->count()];
    }

    private function periods(array $periods, Collection $timeline): array
    {
        $periods = $periods ?: [['title' => 'Tijdlijn', 'width' => 100]];
        $from = min($timeline->min('sort_year') ?? 0, ($periods[0]['until'] ?? 1) - 1);
        $end = max((int) now()->year + 1, (int) $timeline->max('sort_year') + 1);
        $x = 0;
        $axis = [];
        foreach ($periods as $i => $period) {
            $until = $period['until'] ?? max($end, $from + 1);
            $width = $period['width'] ?? 100 / count($periods);
            $axis[] = compact('from', 'until', 'x', 'width') + [
                'label' => $period['map_label'] ?? $period['title'],
                'title' => $period['title'],
                'start' => $i === 0 ? '' : $this->yearLabel($from),
            ];
            $x += $width;
            $from = $until;
        }

        return array_map(fn ($period) => [...$period, 'ticks' => array_map(fn ($year) => [
            'x' => $this->position($axis, $year),
            'label' => $this->yearLabel($year),
        ], $this->tickYears($period['from'], $period['until']))], $axis);
    }

    /** Hooguit een stuk of zeven ronde jaartallen; op de logaritmische schaal van de prehistorie zijn dat machten van tien. */
    private function tickYears(int $from, int $until): array
    {
        if ($until < 0) {
            return array_values(array_filter(
                array_map(fn ($power) => -(10 ** $power), range(9, 1)),
                fn ($year) => $year >= $from && $year < $until,
            ));
        }
        $step = 1;
        foreach ([5, 10, 20, 50, 100, 200, 500, 1000, 2000, 5000, 10000, 100000, 1000000] as $candidate) {
            if (($until - $from) / $step <= 6) {
                break;
            }
            $step = $candidate;
        }

        return range((int) ceil($from / $step) * $step, $until - 1, $step);
    }

    private function yearLabel(int $year): string
    {
        return match (true) {
            $year <= -1000000 => rtrim(rtrim(number_format(-$year / 1000000, 1, ',', '.'), '0'), ',').' miljoen v.Chr.',
            $year <= -10000 => number_format(-$year, 0, ',', '.').' v.Chr.',
            $year < 0 => -$year.' v.Chr.',
            // Het jaar 0 bestaat niet.
            default => (string) max(1, $year),
        };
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
