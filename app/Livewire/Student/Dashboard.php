<?php

namespace App\Livewire\Student;

use App\Models\Achievement;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
class Dashboard extends Component
{
    use WithFileUploads;

    // Achievement form
    public string $title = '';
    public string $category = 'Internship';
    public string $description = '';
    public $file;

    // Profile form
    public string $name = '';
    public string $roll_number = '';
    public string $branch = '';
    public string $year = '';

    public function mount(): void
    {
        $user = Auth::user();
        $this->name = $user->name;
        $this->roll_number = $user->roll_number ?? '';
        $this->branch = $user->branch ?? '';
        $this->year = $user->year ?? '';
    }

    public function submitAchievement(): void
    {
        $this->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:Internship,Certificate,Competition,Paper Publication'],
            'description' => ['required', 'string', 'max:2000'],
            'file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        $path = $this->file->store('achievements', 'public');

        Achievement::create([
            'user_id' => Auth::id(),
            'title' => $this->title,
            'category' => $this->category,
            'description' => $this->description,
            'file_path' => $path,
            'status' => 'Pending',
        ]);

        $this->reset(['title', 'description', 'file']);
        $this->category = 'Internship';

        session()->flash('success', 'Achievement submitted successfully! It is now pending faculty review.');
        $this->dispatch('switch-tab', tab: 'history');
    }

    public function updateProfile(): void
    {
        $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'roll_number' => ['required', 'string', 'max:50'],
            'branch' => ['required', 'string', 'max:100'],
            'year' => ['required', 'string', 'max:20'],
        ]);

        Auth::user()->update([
            'name' => $this->name,
            'roll_number' => $this->roll_number,
            'branch' => $this->branch,
            'year' => $this->year,
        ]);

        session()->flash('profile-success', 'Profile updated successfully!');
    }

    public function render()
    {
        $submissions = Achievement::where('user_id', Auth::id())->latest()->get();

        $categoryBreakdown = $submissions->groupBy('category')->map->count();

        return view('livewire.student.dashboard', [
            'submissions' => $submissions,
            'categoryBreakdown' => $categoryBreakdown,
            'stats' => [
                'total' => $submissions->count(),
                'pending' => $submissions->where('status', 'Pending')->count(),
                'approved' => $submissions->where('status', 'Approved')->count(),
                'rejected' => $submissions->where('status', 'Rejected')->count(),
            ],
        ]);
    }
}
