<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class PruneVisits extends Command
{
    protected $signature = 'progress:prune-visits {--before= : Alleen bezoeken voor deze datum (JJJJ-MM-DD)} {--force}';

    protected $description = 'Toon oude losse bezoeken per cursus. Verwijder ze alleen met een grensdatum en --force.';

    public function handle(): int
    {
        $before = $this->option('before');
        if (($this->option('force') && ! $before) || ($before && ! validator(['date' => $before], ['date' => 'date_format:Y-m-d|before_or_equal:today'])->passes())) {
            $this->error('Geef met --before=JJJJ-MM-DD de datum op waarop je de nieuwe bezoekregistratie bent gaan gebruiken.');

            return self::FAILURE;
        }

        $query = DB::table('module_progress')->where('status', 'started')
            ->whereNull('score')->where('attempts', 0)
            ->when($before, fn ($q) => $q->where('last_visited_at', '<', $before));
        foreach (['lesson_progress', 'quiz_attempts', 'exercise_attempts', 'lesson_notes'] as $table) {
            $query->whereNotExists(fn ($q) => $q->selectRaw('1')->from($table)
                ->whereColumn("$table.course", 'module_progress.course')
                ->whereColumn("$table.module_id", 'module_progress.module_id'));
        }
        foreach ((clone $query)->selectRaw('course, count(*) as amount')->groupBy('course')->get() as $row) {
            $this->line("$row->course · $row->amount");
        }
        if ($this->option('force')) {
            $this->info($query->delete().' bezoeken verwijderd.');
        } else {
            $this->info('Proefuitvoer. Ook onafgeronde bezoeken kunnen hieronder vallen. Maak eerst een back-up.');
        }

        return self::SUCCESS;
    }
}
