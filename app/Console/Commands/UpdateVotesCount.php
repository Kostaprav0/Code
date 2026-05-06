<?php

namespace App\Console\Commands;

use App\Models\Idea;
use Illuminate\Console\Command;

class UpdateVotesCount extends Command
{
    protected $signature = 'ideas:update-votes-count';
    protected $description = 'Обновить количество голосов для всех идей';

    public function handle()
    {
        Idea::all()->each(function ($idea) {
            $idea->update(['votes_count' => $idea->votes->count()]);
        });

        $this->info('Количество голосов для идей успешно обновлено!');
    }
}