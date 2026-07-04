<?php

namespace App\Livewire\Faculty;

use App\Models\Achievement;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class Dashboard extends Component
{
    use WithPagination;

    public string $search = '';
    public string $statusFilter = 'Pending';
    public string $categoryFilter = '';
    public ?int $selectedId = null;
    public string $remark = '';

    public function updatingSearch(): void { $this->resetPage(); }
    public function updatingStatusFilter(): void { $this->resetPage(); }
    public function updatingCategoryFilter(): void { $this->resetPage(); }

    public function selectSubmission(int $id): void
    {
        $this->selectedId = $id;
        $this->remark = '';
    }

    public function closeModal(): void
    {
        $this->selectedId = null;
        $this->remark = '';
    }

    public function decide(string $status): void
    {
        $achievement = Achievement::findOrFail($this->selectedId);

        $achievement->update([
            'status' => $status,
            'remark' => $this->remark ?: null,
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        $this->closeModal();
        session()->flash('success', "Submission marked as {$status}.");
    }

    public function render()
    {
        $query = Achievement::with('student')
            ->when($this->search, function ($q) {
                $term = $this->search;
                $q->where(function ($qq) use ($term) {
                    $qq->where('title', 'like', "%{$term}%")
                        ->orWhereHas('student', function ($s) use ($term) {
                            $s->where('name', 'like', "%{$term}%")
                                ->orWhere('roll_number', 'like', "%{$term}%");
                        });
                });
            })
            ->when($this->statusFilter, fn ($q) => $q->where('status', $this->statusFilter))
            ->when($this->categoryFilter, fn ($q) => $q->where('category', $this->categoryFilter))
            ->latest();

        $submissions = $query->paginate(8);

        $selected = $this->selectedId ? Achievement::with('student')->find($this->selectedId) : null;

        $counts = [
            'pending' => Achievement::where('status', 'Pending')->count(),
            'approved' => Achievement::where('status', 'Approved')->count(),
            'rejected' => Achievement::where('status', 'Rejected')->count(),
        ];

        $categoryCounts = Achievement::selectRaw('category, count(*) as c')
            ->groupBy('category')
            ->pluck('c', 'category');

        return view('livewire.faculty.dashboard', [
            'submissions' => $submissions,
            'selected' => $selected,
            'counts' => $counts,
            'categoryCounts' => $categoryCounts,
        ]);
    }
}
