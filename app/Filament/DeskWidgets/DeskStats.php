<?php

namespace App\Filament\DeskWidgets;

use App\Models\QuizItem;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Quiz', (string) QuizItem::query()->count())
                ->description('Quizleaf records')
                ->color('primary'),
        ];
    }
}
