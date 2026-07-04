<div class="space-y-6">

    @if (session('success'))
        <div class="rounded-xl bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700 ring-1 ring-emerald-200">
            {{ session('success') }}
        </div>
    @endif

    {{-- Stat + Analytics row --}}
    <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-900/5">
            <p class="text-sm font-medium text-amber-600">Pending Review</p>
            <p class="mt-1 text-3xl font-semibold text-amber-600">{{ $counts['pending'] }}</p>
        </div>
        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-900/5">
            <p class="text-sm font-medium text-emerald-600">Approved</p>
            <p class="mt-1 text-3xl font-semibold text-emerald-600">{{ $counts['approved'] }}</p>
        </div>
        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-900/5">
            <p class="text-sm font-medium text-rose-600">Rejected</p>
            <p class="mt-1 text-3xl font-semibold text-rose-600">{{ $counts['rejected'] }}</p>
        </div>
    </div>

    <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-900/5">
        <p class="mb-3 text-sm font-semibold text-slate-700">Submissions by Category</p>
        <div wire:key="chart-{{ $counts['pending'] + $counts['approved'] + $counts['rejected'] }}"
             x-data
             x-init="
                new Chart($refs.canvas, {
                    type: 'bar',
                    data: {
                        labels: {{ Illuminate\Support\Js::from($categoryCounts->keys()) }},
                        datasets: [{
                            label: 'Submissions',
                            data: {{ Illuminate\Support\Js::from($categoryCounts->values()) }},
                            backgroundColor: '#6366f1',
                            borderRadius: 6,
                        }]
                    },
                    options: {
                        plugins: { legend: { display: false } },
                        scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
                    }
                })
             "
             class="h-56">
            <canvas x-ref="canvas"></canvas>
        </div>
    </div>

    {{-- Filters --}}
    <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-900/5">
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
            <input type="text" wire:model.live.debounce.400ms="search" placeholder="Search by student name, roll no, or title..."
                class="rounded-xl border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

            <select wire:model.live="statusFilter" class="rounded-xl border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">All Statuses</option>
                <option value="Pending">Pending</option>
                <option value="Approved">Approved</option>
                <option value="Rejected">Rejected</option>
            </select>

            <select wire:model.live="categoryFilter" class="rounded-xl border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">All Categories</option>
                <option>Internship</option>
                <option>Certificate</option>
                <option>Competition</option>
                <option>Paper Publication</option>
            </select>
        </div>
    </div>

    {{-- Submissions list --}}
    <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-900/5">
        <table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50">
                <tr class="text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <th class="px-5 py-3">Student</th>
                    <th class="px-5 py-3">Title</th>
                    <th class="px-5 py-3">Category</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3">Submitted</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($submissions as $s)
                    <tr class="transition hover:bg-slate-50">
                        <td class="px-5 py-3">
                            <p class="font-medium text-slate-900">{{ $s->student->name }}</p>
                            <p class="text-xs text-slate-500">{{ $s->student->roll_number }}</p>
                        </td>
                        <td class="px-5 py-3 text-slate-700">{{ $s->title }}</td>
                        <td class="px-5 py-3 text-slate-500">{{ $s->category }}</td>
                        <td class="px-5 py-3">
                            <span class="rounded-full bg-{{ $s->statusColor() }}-50 px-3 py-1 text-xs font-semibold text-{{ $s->statusColor() }}-700 ring-1 ring-{{ $s->statusColor() }}-200">
                                {{ $s->status }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-slate-500">{{ $s->created_at->diffForHumans() }}</td>
                        <td class="px-5 py-3 text-right">
                            <button wire:click="selectSubmission({{ $s->id }})" class="font-medium text-indigo-600 hover:text-indigo-500">
                                Review &rarr;
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-10 text-center text-slate-500">No submissions match your filters.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="border-t border-slate-100 px-5 py-3">
            {{ $submissions->links() }}
        </div>
    </div>

    {{-- Review Modal --}}
    @if ($selected)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4" wire:click.self="closeModal"
             x-data x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
            <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-xl"
                 x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
                <div class="flex items-start justify-between">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-900">{{ $selected->title }}</h3>
                        <p class="text-sm text-slate-500">{{ $selected->student->name }} · {{ $selected->student->roll_number }} · {{ $selected->category }}</p>
                    </div>
                    <button wire:click="closeModal" class="text-slate-400 hover:text-slate-600">&times;</button>
                </div>

                <p class="mt-4 text-sm text-slate-700">{{ $selected->description }}</p>

                <a href="{{ route('achievements.file', $selected) }}" target="_blank"
                    class="mt-3 inline-flex items-center text-sm font-medium text-indigo-600 hover:text-indigo-500">
                    Preview / Download attached file &rarr;
                </a>

                <div class="mt-5">
                    <label class="block text-sm font-medium text-slate-700">Remark (optional)</label>
                    <textarea wire:model="remark" rows="3" placeholder="Add a note for the student..."
                        class="mt-1.5 w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                </div>

                <div class="mt-5 flex justify-end gap-3">
                    <button wire:click="decide('Rejected')"
                        class="rounded-xl bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-700 ring-1 ring-rose-200 hover:bg-rose-100">
                        Reject
                    </button>
                    <button wire:click="decide('Approved')"
                        class="rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-500">
                        Approve
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
