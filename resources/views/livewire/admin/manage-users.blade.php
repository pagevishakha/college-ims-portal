<div class="space-y-6">

    @if (session('success'))
        <div class="rounded-xl bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700 ring-1 ring-emerald-200">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="rounded-xl bg-rose-50 px-4 py-3 text-sm font-medium text-rose-700 ring-1 ring-rose-200">
            {{ session('error') }}
        </div>
    @endif

    {{-- Portal-wide stats --}}
    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-6">
        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-900/5 transition hover:-translate-y-0.5 hover:shadow-md">
            <p class="text-sm font-medium text-indigo-600">Students</p>
            <p class="mt-1 text-2xl font-semibold text-indigo-600">{{ $userStats['students'] }}</p>
        </div>
        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-900/5 transition hover:-translate-y-0.5 hover:shadow-md">
            <p class="text-sm font-medium text-emerald-600">Faculty</p>
            <p class="mt-1 text-2xl font-semibold text-emerald-600">{{ $userStats['faculty'] }}</p>
        </div>
        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-900/5 transition hover:-translate-y-0.5 hover:shadow-md">
            <p class="text-sm font-medium text-slate-600">Admins</p>
            <p class="mt-1 text-2xl font-semibold text-slate-600">{{ $userStats['admins'] }}</p>
        </div>
        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-900/5 transition hover:-translate-y-0.5 hover:shadow-md">
            <p class="text-sm font-medium text-amber-600">Pending</p>
            <p class="mt-1 text-2xl font-semibold text-amber-600">{{ $achievementStats['pending'] }}</p>
        </div>
        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-900/5 transition hover:-translate-y-0.5 hover:shadow-md">
            <p class="text-sm font-medium text-emerald-600">Approved</p>
            <p class="mt-1 text-2xl font-semibold text-emerald-600">{{ $achievementStats['approved'] }}</p>
        </div>
        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-900/5 transition hover:-translate-y-0.5 hover:shadow-md">
            <p class="text-sm font-medium text-rose-600">Rejected</p>
            <p class="mt-1 text-2xl font-semibold text-rose-600">{{ $achievementStats['rejected'] }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-900/5">
            <p class="mb-3 text-sm font-semibold text-slate-700">User Distribution</p>
            <div wire:key="admin-user-chart-{{ $userStats['students'] }}-{{ $userStats['faculty'] }}-{{ $userStats['admins'] }}"
                 x-data x-init="
                    new Chart($refs.userCanvas, {
                        type: 'doughnut',
                        data: {
                            labels: ['Students', 'Faculty', 'Admins'],
                            datasets: [{
                                data: [{{ $userStats['students'] }}, {{ $userStats['faculty'] }}, {{ $userStats['admins'] }}],
                                backgroundColor: ['#6366f1', '#10b981', '#64748b'],
                                borderWidth: 0,
                            }]
                        },
                        options: { plugins: { legend: { position: 'bottom', labels: { boxWidth: 10, font: { size: 11 } } } } }
                    })
                 " class="h-52">
                <canvas x-ref="userCanvas"></canvas>
            </div>
        </div>

        <div class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-slate-900/5">
            <p class="mb-3 text-sm font-semibold text-slate-700">Achievements by Category</p>
            <div wire:key="admin-category-chart-{{ $categoryCounts->sum() }}"
                 x-data x-init="
                    new Chart($refs.catCanvas, {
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
                        options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
                    })
                 " class="h-52">
                <canvas x-ref="catCanvas"></canvas>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap gap-3">
            <input type="text" wire:model.live.debounce.400ms="search" placeholder="Search name or email..."
                class="rounded-xl border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            <select wire:model.live="roleFilter" class="rounded-xl border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">All Roles</option>
                <option value="student">Student</option>
                <option value="faculty">Faculty</option>
                <option value="admin">Admin</option>
            </select>
        </div>
        <button wire:click="create" class="rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">
            + Add User
        </button>
    </div>

    <div class="overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-slate-900/5">
        <table class="min-w-full divide-y divide-slate-100 text-sm">
            <thead class="bg-slate-50">
                <tr class="text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <th class="px-5 py-3">Name</th>
                    <th class="px-5 py-3">Email</th>
                    <th class="px-5 py-3">Role</th>
                    <th class="px-5 py-3">Details</th>
                    <th class="px-5 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($users as $u)
                    <tr class="transition hover:bg-slate-50">
                        <td class="px-5 py-3 font-medium text-slate-900">{{ $u->name }}</td>
                        <td class="px-5 py-3 text-slate-600">{{ $u->email }}</td>
                        <td class="px-5 py-3">
                            <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold capitalize text-indigo-700 ring-1 ring-indigo-200">
                                {{ $u->role }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-slate-500">
                            @if ($u->role === 'student')
                                {{ $u->roll_number }} · {{ $u->branch }} · {{ $u->year }}
                            @else
                                &mdash;
                            @endif
                        </td>
                        <td class="px-5 py-3 text-right space-x-3">
                            <button wire:click="edit({{ $u->id }})" class="font-medium text-indigo-600 hover:text-indigo-500">Edit</button>
                            <button wire:click="delete({{ $u->id }})" wire:confirm="Delete this user permanently?" class="font-medium text-rose-600 hover:text-rose-500">Delete</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="border-t border-slate-100 px-5 py-3">
            {{ $users->links() }}
        </div>
    </div>

    {{-- Create/Edit Modal --}}
    @if ($showForm)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 p-4" wire:click.self="cancel"
             x-data x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
            <div class="w-full max-w-lg rounded-2xl bg-white p-6 shadow-xl"
                 x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100">
                <h3 class="text-lg font-semibold text-slate-900">{{ $editingId ? 'Edit User' : 'Add User' }}</h3>

                <form wire:submit="save" class="mt-4 space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Name</label>
                        <input type="text" wire:model="name" class="mt-1.5 w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('name') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Email</label>
                        <input type="email" wire:model="email" class="mt-1.5 w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('email') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Password {{ $editingId ? '(leave blank to keep unchanged)' : '' }}</label>
                        <input type="password" wire:model="password" class="mt-1.5 w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        @error('password') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700">Role</label>
                        <select wire:model.live="role" class="mt-1.5 w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="student">Student</option>
                            <option value="faculty">Faculty</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>

                    @if ($role === 'student')
                        <div class="grid grid-cols-3 gap-3">
                            <input type="text" wire:model="roll_number" placeholder="Roll Number" class="rounded-xl border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <input type="text" wire:model="branch" placeholder="Branch" class="rounded-xl border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <input type="text" wire:model="year" placeholder="Year" class="rounded-xl border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                    @endif

                    <div class="flex justify-end gap-3 pt-2">
                        <button type="button" wire:click="cancel" class="rounded-xl px-4 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-100">Cancel</button>
                        <button type="submit" class="rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Save</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
