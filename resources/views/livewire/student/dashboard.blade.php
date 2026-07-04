<div x-data="{ tab: 'submit' }" x-on:switch-tab.window="tab = $event.detail.tab" class="space-y-6">

    {{-- Stat cards --}}
    <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-900/5 transition duration-200 hover:-translate-y-0.5 hover:shadow-md">
            <p class="text-sm font-medium text-slate-500">Total</p>
            <p class="mt-1 text-3xl font-semibold text-slate-900">{{ $stats['total'] }}</p>
        </div>
        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-900/5 transition duration-200 hover:-translate-y-0.5 hover:shadow-md">
            <p class="text-sm font-medium text-amber-600">Pending</p>
            <p class="mt-1 text-3xl font-semibold text-amber-600">{{ $stats['pending'] }}</p>
        </div>
        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-900/5 transition duration-200 hover:-translate-y-0.5 hover:shadow-md">
            <p class="text-sm font-medium text-emerald-600">Approved</p>
            <p class="mt-1 text-3xl font-semibold text-emerald-600">{{ $stats['approved'] }}</p>
        </div>
        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-900/5 transition duration-200 hover:-translate-y-0.5 hover:shadow-md">
            <p class="text-sm font-medium text-rose-600">Rejected</p>
            <p class="mt-1 text-3xl font-semibold text-rose-600">{{ $stats['rejected'] }}</p>
        </div>
    </div>

    {{-- Analytics --}}
    <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-900/5 lg:col-span-1">
            <p class="mb-3 text-sm font-semibold text-slate-700">Status Breakdown</p>
            <div wire:key="student-status-chart-{{ $stats['total'] }}-{{ $stats['pending'] }}-{{ $stats['approved'] }}-{{ $stats['rejected'] }}"
                 x-data x-init="
                    new Chart($refs.statusCanvas, {
                        type: 'doughnut',
                        data: {
                            labels: ['Pending', 'Approved', 'Rejected'],
                            datasets: [{
                                data: [{{ $stats['pending'] }}, {{ $stats['approved'] }}, {{ $stats['rejected'] }}],
                                backgroundColor: ['#f59e0b', '#10b981', '#f43f5e'],
                                borderWidth: 0,
                            }]
                        },
                        options: { plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 11 } } } } }
                    })
                 " class="h-48">
                <canvas x-ref="statusCanvas"></canvas>
            </div>
        </div>

        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-900/5 lg:col-span-2">
            <p class="mb-3 text-sm font-semibold text-slate-700">Achievements by Category</p>
            @if ($categoryBreakdown->isEmpty())
                <p class="flex h-48 items-center justify-center text-sm text-slate-400">Submit an achievement to see your category breakdown here.</p>
            @else
                <div wire:key="student-category-chart-{{ $categoryBreakdown->sum() }}"
                     x-data x-init="
                        new Chart($refs.catCanvas, {
                            type: 'bar',
                            data: {
                                labels: {{ Illuminate\Support\Js::from($categoryBreakdown->keys()) }},
                                datasets: [{
                                    label: 'Submissions',
                                    data: {{ Illuminate\Support\Js::from($categoryBreakdown->values()) }},
                                    backgroundColor: '#6366f1',
                                    borderRadius: 6,
                                }]
                            },
                            options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
                        })
                     " class="h-48">
                    <canvas x-ref="catCanvas"></canvas>
                </div>
            @endif
        </div>
    </div>

    {{-- Tabs --}}
    <div class="rounded-2xl bg-white shadow-sm ring-1 ring-slate-900/5">
        <div class="flex gap-1 border-b border-slate-100 px-4 pt-4">
            <button @click="tab = 'submit'" :class="tab === 'submit' ? 'bg-indigo-50 text-indigo-700' : 'text-slate-500 hover:text-slate-700'"
                class="rounded-t-lg px-4 py-2.5 text-sm font-medium transition">
                Submit Achievement
            </button>
            <button @click="tab = 'history'" :class="tab === 'history' ? 'bg-indigo-50 text-indigo-700' : 'text-slate-500 hover:text-slate-700'"
                class="rounded-t-lg px-4 py-2.5 text-sm font-medium transition">
                Submission History
            </button>
            <button @click="tab = 'profile'" :class="tab === 'profile' ? 'bg-indigo-50 text-indigo-700' : 'text-slate-500 hover:text-slate-700'"
                class="rounded-t-lg px-4 py-2.5 text-sm font-medium transition">
                My Profile
            </button>
        </div>

        <div class="p-6">
            @if (session('success'))
                <div class="mb-5 rounded-xl bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700 ring-1 ring-emerald-200">
                    {{ session('success') }}
                </div>
            @endif

            {{-- SUBMIT TAB --}}
            <div x-show="tab === 'submit'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0">
                <form wire:submit="submitAchievement" class="space-y-5 max-w-xl">
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Title</label>
                        <input type="text" wire:model="title" placeholder="e.g. Google Summer of Code 2026"
                            class="mt-1.5 w-full rounded-xl border-slate-300 shadow-sm transition focus:border-indigo-500 focus:ring-indigo-500">
                        @error('title') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700">Category</label>
                        <select wire:model="category" class="mt-1.5 w-full rounded-xl border-slate-300 shadow-sm transition focus:border-indigo-500 focus:ring-indigo-500">
                            <option>Internship</option>
                            <option>Certificate</option>
                            <option>Competition</option>
                            <option>Paper Publication</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700">Description</label>
                        <textarea wire:model="description" rows="4" placeholder="Briefly describe your achievement..."
                            class="mt-1.5 w-full rounded-xl border-slate-300 shadow-sm transition focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                        @error('description') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700">Supporting File (PDF or Image, max 5MB)</label>
                        <input type="file" wire:model="file" accept=".pdf,.jpg,.jpeg,.png"
                            class="mt-1.5 w-full rounded-xl border-slate-300 text-sm shadow-sm file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-medium file:text-indigo-700 hover:file:bg-indigo-100">
                        <div wire:loading wire:target="file" class="mt-1 text-xs text-indigo-600">Uploading...</div>
                        @error('file') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit"
                        wire:loading.attr="disabled" wire:target="submitAchievement"
                        class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:scale-[1.02] hover:bg-indigo-500 disabled:opacity-60">
                        <span wire:loading.remove wire:target="submitAchievement">Submit Achievement</span>
                        <span wire:loading wire:target="submitAchievement">Submitting...</span>
                    </button>
                </form>
            </div>

            {{-- HISTORY TAB --}}
            <div x-show="tab === 'history'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0">
                <div class="space-y-4">
                    @forelse ($submissions as $s)
                        <div class="rounded-xl border border-slate-100 p-4 transition hover:border-slate-200 hover:shadow-sm">
                            <div class="flex flex-wrap items-start justify-between gap-2">
                                <div>
                                    <p class="font-semibold text-slate-900">{{ $s->title }}</p>
                                    <p class="text-sm text-slate-500">{{ $s->category }} · Submitted {{ $s->created_at->diffForHumans() }}</p>
                                </div>
                                <span class="rounded-full bg-{{ $s->statusColor() }}-50 px-3 py-1 text-xs font-semibold text-{{ $s->statusColor() }}-700 ring-1 ring-{{ $s->statusColor() }}-200">
                                    {{ $s->status }}
                                </span>
                            </div>
                            <p class="mt-2 text-sm text-slate-600">{{ $s->description }}</p>

                            @if ($s->remark)
                                <div class="mt-3 rounded-lg bg-slate-50 p-3 text-sm text-slate-700">
                                    <span class="font-medium">Faculty remark:</span> {{ $s->remark }}
                                </div>
                            @endif

                            <a href="{{ route('achievements.file', $s) }}" target="_blank"
                                class="mt-3 inline-flex items-center text-sm font-medium text-indigo-600 hover:text-indigo-500">
                                View attached file &rarr;
                            </a>
                        </div>
                    @empty
                        <p class="py-10 text-center text-sm text-slate-500">No submissions yet. Submit your first achievement to get started!</p>
                    @endforelse
                </div>
            </div>

            {{-- PROFILE TAB --}}
            <div x-show="tab === 'profile'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-1" x-transition:enter-end="opacity-100 translate-y-0">
                @if (session('profile-success'))
                    <div class="mb-5 rounded-xl bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700 ring-1 ring-emerald-200">
                        {{ session('profile-success') }}
                    </div>
                @endif
                <form wire:submit="updateProfile" class="max-w-xl space-y-5">
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Full Name</label>
                        <input type="text" wire:model="name" class="mt-1.5 w-full rounded-xl border-slate-300 shadow-sm transition focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Roll Number</label>
                        <input type="text" wire:model="roll_number" class="mt-1.5 w-full rounded-xl border-slate-300 shadow-sm transition focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Branch</label>
                        <input type="text" wire:model="branch" class="mt-1.5 w-full rounded-xl border-slate-300 shadow-sm transition focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Year</label>
                        <input type="text" wire:model="year" placeholder="e.g. 3rd Year" class="mt-1.5 w-full rounded-xl border-slate-300 shadow-sm transition focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <button type="submit" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:scale-[1.02] hover:bg-indigo-500">
                        Save Changes
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
