<div>
    <section class="relative overflow-hidden bg-[#075a99]">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_12%_20%,rgba(18,183,221,0.7),transparent_35%),radial-gradient(circle_at_90%_80%,rgba(20,89,157,0.95),transparent_45%)]"></div>
        <div class="relative mx-auto max-w-7xl px-5 py-16 sm:px-8 lg:px-12 lg:py-24">
            <h1 class="text-2xl font-bold uppercase tracking-wide text-white lg:text-4xl">Scientific Schedule</h1>
            <div class="mt-7 h-1 w-20 bg-[#f6c945]"></div>
        </div>
    </section>

    <section class="bg-slate-50">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-10 lg:px-8">
            <div class="mb-8 flex flex-col justify-between gap-4 md:flex-row md:items-start">
                <div class="flex flex-1 items-center gap-4">
                    <h2 class="shrink-0 text-lg font-bold uppercase tracking-widest text-slate-900 sm:text-xl">Congress Overview</h2>
                    <div class="h-px flex-1 bg-gradient-to-r from-slate-300 to-transparent"></div>
                </div>
                @if ($downloads->isNotEmpty())
                <div class="flex flex-col gap-1 md:items-end">
                    <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($downloads->first()->schedule) }}"
                        target="_blank" rel="noopener noreferrer"
                        class="inline-flex items-center gap-2 rounded-xl bg-sky-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-sky-700">
                        <i class="fa fa-download" aria-hidden="true"></i> Download PDF Schedule
                    </a>
                    <span class="text-xs italic text-slate-500">Updated {{ \Carbon\Carbon::parse($downloads->first()->updated_at)->format('F jS, Y') }}</span>
                    <span class="text-xs italic text-slate-500">The downloadable PDF schedule always reflects the most up-to-date information.</span>
                </div>
                @endif
            </div>

            <fieldset class="mb-8">
                <legend class="sr-only">Filter by date</legend>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    <label class="cursor-pointer rounded-2xl border-2 p-5 text-left shadow-sm transition focus-within:ring-2 focus-within:ring-sky-500 {{ !$date ? 'border-sky-600 bg-white' : 'border-slate-200 bg-white hover:border-sky-300' }}">
                        <input type="radio" wire:model.live="date" value="" class="sr-only">
                        <span class="block text-xs font-bold uppercase tracking-wider {{ !$date ? 'text-sky-600' : 'text-slate-400' }}">Schedule</span>
                        <span class="mt-2 block text-lg font-extrabold text-slate-900">All dates</span>
                    </label>
                    @foreach ($uniqDates as $day)
                    <label wire:key="date-{{ $day }}" class="cursor-pointer rounded-2xl border-2 p-5 text-left shadow-sm transition focus-within:ring-2 focus-within:ring-sky-500 {{ $date == $day ? 'border-sky-600 bg-white' : 'border-slate-200 bg-white hover:border-sky-300' }}">
                        <input type="radio" wire:model.live="date" value="{{ $day }}" class="sr-only">
                        <span class="block text-xs font-bold uppercase tracking-wider {{ $date == $day ? 'text-sky-600' : 'text-slate-400' }}">Day {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="mt-2 block text-lg font-extrabold text-slate-900">{{ \Carbon\Carbon::parse($day)->format('l, d F Y') }}</span>
                    </label>
                    @endforeach
                </div>
            </fieldset>

            <div class="mb-8 flex flex-col gap-5 border-b border-slate-200 pb-6">
                <label class="flex w-full items-center gap-3 rounded-xl border border-slate-200 bg-white px-4 py-3 focus-within:border-sky-500 focus-within:ring-2 focus-within:ring-sky-100">
                    <i class="fa fa-search text-sm text-slate-400" aria-hidden="true"></i>
                    <input wire:model.live.debounce.300ms="search" type="search" class="min-w-0 flex-1 border-none bg-transparent text-sm text-slate-800 outline-none"
                        placeholder="Search topic, speaker, or room" aria-label="Search topic, speaker, or room">
                </label>
                <fieldset>
                    <legend class="sr-only">Filter by session</legend>
                    <div class="flex flex-wrap gap-2">
                        <label class="cursor-pointer rounded-full border px-4 py-2 text-sm font-semibold transition focus-within:ring-2 focus-within:ring-sky-500 {{ !$category ? 'border-sky-600 bg-sky-600 text-white' : 'border-slate-200 bg-white text-slate-600 hover:border-sky-300 hover:text-sky-700' }}">
                            <input type="radio" wire:model.live="category" value="" class="sr-only"> All Sessions
                        </label>
                        @foreach ($uniqCategories as $item)
                        <label wire:key="category-{{ $loop->index }}" class="cursor-pointer rounded-full border px-4 py-2 text-sm font-semibold transition focus-within:ring-2 focus-within:ring-sky-500 {{ $category == $item ? 'border-sky-600 bg-sky-600 text-white' : 'border-slate-200 bg-white text-slate-600 hover:border-sky-300 hover:text-sky-700' }}">
                            <input type="radio" wire:model.live="category" value="{{ $item }}" class="sr-only"> {{ $item }}
                        </label>
                        @endforeach
                    </div>
                </fieldset>
            </div>

            <div class="space-y-8" aria-live="polite">
                @forelse ($atglances->groupBy('date') as $sessionDate => $sessions)
                <section wire:key="sessions-{{ $sessionDate ?: 'undated' }}">
                    <h2 class="mb-4 text-sm font-bold uppercase tracking-widest text-slate-500">
                        {{ $sessionDate ? \Carbon\Carbon::parse($sessionDate)->format('l, d F Y') : 'Date to be announced' }}
                    </h2>
                    <div class="space-y-4">
                        @foreach ($sessions as $atglance)
                        <details wire:key="session-{{ $atglance->id }}" class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition hover:border-sky-300 hover:shadow-md">
                            <summary class="flex cursor-pointer list-none flex-col gap-4 p-5 sm:p-6 lg:flex-row lg:items-center lg:gap-8">
                                <div class="shrink-0 lg:w-48">
                                    <div class="text-base font-extrabold tabular-nums text-sky-700 sm:text-lg">{{ $atglance->time }}</div>
                                    <div class="mt-1 text-xs font-medium text-slate-500"><i class="fa fa-map-marker text-sky-600" aria-hidden="true"></i> {{ $atglance->room }}</div>
                                </div>
                                <div class="min-w-0 flex-1 space-y-2">
                                    @if ($atglance->category_sesi)
                                    <span class="inline-block rounded-md border border-sky-200 bg-sky-50 px-2.5 py-0.5 text-xs font-semibold text-sky-700">{{ $atglance->category_sesi }}</span>
                                    @endif
                                    <h3 class="text-base font-bold text-slate-900 transition group-hover:text-sky-700 sm:text-lg">{{ $atglance->title_ses }}</h3>
                                    <div class="flex flex-wrap gap-x-4 gap-y-1 text-xs text-slate-500">
                                        @if ($atglance->moderator)<span><strong class="text-slate-700">Moderator:</strong> {{ $atglance->moderator }}</span>@endif
                                        @if ($atglance->panelist)<span><strong class="text-slate-700">Panelists:</strong> {{ $atglance->panelist }}</span>@endif
                                    </div>
                                </div>
                                <span class="text-xs font-semibold text-sky-700">Session details <i class="fa fa-angle-down ml-1 transition group-open:rotate-180" aria-hidden="true"></i></span>
                            </summary>
                            @if ($atglance->schedules->isNotEmpty())
                            <div class="border-t border-slate-100 px-5 pb-5 sm:px-6 sm:pb-6">
                                <div class="overflow-x-auto">
                                    <table class="w-full text-left text-sm">
                                        <caption class="sr-only">Topics and speakers for {{ $atglance->title_ses }}</caption>
                                        <tbody class="divide-y divide-slate-100">
                                            @foreach ($atglance->schedules as $schedule)
                                            <tr>
                                                <td class="whitespace-nowrap py-3 pr-6 align-top text-slate-500">{{ $schedule->time_speaker }}</td>
                                                <td class="py-3 text-slate-800">
                                                    <span class="font-semibold">{{ $schedule->topic_title }}</span>
                                                    <span class="block text-slate-500">Speaker: {{ $schedule->speaker }}</span>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            @endif
                        </details>
                        @endforeach
                    </div>
                </section>
                @empty
                <div class="rounded-2xl border border-slate-200 bg-white px-4 py-12 text-center text-sm text-slate-600">
                    No sessions found for the selected filters.
                </div>
                @endforelse
            </div>

            <p class="mt-10 text-sm italic text-slate-500">Note: The scientific schedule is provisional and may be adjusted as required.</p>
        </div>
    </section>
</div>
