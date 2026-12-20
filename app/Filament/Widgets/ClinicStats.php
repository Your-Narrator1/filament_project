<?php

namespace App\Filament\Widgets;

use App\Models\Appointment;
use App\Models\Owner;
use App\Models\Pet;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ClinicStats extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $scheduledToday = Appointment::whereDate('appointment_at', today('Asia/Singapore'))
            ->where('status', 'Scheduled')
            ->count();

        return [
            Stat::make('Total pets', Pet::count())
                ->icon('heroicon-o-heart'),
            Stat::make('Total owners', Owner::count())
                ->icon('heroicon-o-user-group'),
            Stat::make('Scheduled today', $scheduledToday)
                ->icon('heroicon-o-calendar-days'),
            Stat::make('Completed visits', Appointment::where('status', 'Completed')->count())
                ->icon('heroicon-o-check-circle'),
        ];
    }
}
