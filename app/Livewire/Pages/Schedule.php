<?php

namespace App\Livewire\Pages;

use App\Models\ScheduleSession;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Scientific Schedule - WFNS 2027')]
class Schedule extends Component
{
    public $search = '';
    public $category = '';
    public $date = '';

    public function resetDate()
    {
        $this->date = '';
    }
    public function resetCategory()
    {
        $this->category = '';
    }

    public function render()
    {
        $filterOptions = ScheduleSession::query()->get(['date', 'category_sesi']);

        $atglances = ScheduleSession::with('schedules')
            ->where(function ($query) {
                $query->where('title_ses', 'like', '%' . $this->search . '%')
                    ->orWhere('room', 'like', '%' . $this->search . '%')
                    ->orWhereHas('schedules', function ($query) {
                        $query->where('topic_title', 'like', '%' . $this->search . '%')
                            ->orWhere('speaker', 'like', '%' . $this->search . '%');
                    });
            })

            ->when($this->category, function ($query, $category) {
                return $query->where('category_sesi', $category);
            })
            ->when($this->date, function ($query, $date) {
                return $query->where('date', $date);
            })
            ->orderBy('date')
            ->orderBy('time')
            ->get();
        $uniqCategories = $filterOptions->pluck('category_sesi')->filter()->unique()->sort()->values();
        $uniqDates = $filterOptions->pluck('date')->filter()->unique()->sort()->values();
        $downloads = \App\Models\DownloadSchedule::all();
        return view('livewire.pages.schedule', [
            'atglances' => $atglances,
            'uniqCategories' => $uniqCategories,
            'uniqDates' => $uniqDates,
            'downloads' => $downloads,
        ]);
    }
}
