<?php

use App\Livewire\Pages\Schedule;
use App\Models\DownloadSchedule;
use App\Models\ScheduleSession;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;

beforeEach(function () {
    config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:']);
    DB::purge('sqlite');

    (require database_path('migrations/2025_02_23_141006_create_schedule_sessions_table.php'))->up();
    (require database_path('migrations/2025_02_23_161828_create_schedules_table.php'))->up();
    (require database_path('migrations/2026_11_10_054220_create_download_schedules_table.php'))->up();
});

it('keeps schedule filters available while filtering and searching', function () {
    $first = ScheduleSession::create([
        'date' => '2027-11-16', 'category_sesi' => 'Workshop', 'title_ses' => 'First session',
        'time' => '09:00', 'room' => 'Room A', 'moderator' => 'Moderator One', 'panelist' => 'Panelist One',
    ]);
    $first->schedules()->create(['topic_title' => 'Brain research', 'speaker' => 'Speaker One', 'time_speaker' => '09:15']);
    ScheduleSession::create([
        'date' => '2027-11-17', 'category_sesi' => 'Symposium', 'title_ses' => 'Second session',
        'time' => '10:00', 'room' => 'Room B',
    ]);
    DownloadSchedule::create(['schedule' => 'schedules/program.pdf']);

    Livewire::test(Schedule::class)
        ->assertSee('First session')
        ->assertSee('Second session')
        ->assertSee('Brain research')
        ->assertSee('Moderator One')
        ->assertSee('Panelist One')
        ->assertSee('schedules/program.pdf')
        ->set('date', '2027-11-16')
        ->assertSee('First session')
        ->assertDontSee('Second session')
        ->assertSee('17 November 2027')
        ->set('category', 'Symposium')
        ->assertSee('No sessions found for the selected filters.')
        ->set('date', '2027-11-17')
        ->assertSee('Second session')
        ->set('category', '')
        ->set('date', '')
        ->set('search', 'Speaker One')
        ->assertSee('First session')
        ->assertDontSee('Second session')
        ->assertSee('17 November 2027')
        ->set('search', '')
        ->assertSee('Second session');
});

it('shows undated sessions and the empty state without inventing dates', function () {
    Livewire::test(Schedule::class)
        ->assertSee('No sessions found for the selected filters.')
        ->assertDontSee('Download PDF Schedule');

    ScheduleSession::create(['title_ses' => 'Unscheduled session']);

    Livewire::test(Schedule::class)
        ->assertSee('Date to be announced')
        ->assertSee('Unscheduled session');
});
