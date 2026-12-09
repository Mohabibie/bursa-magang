<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use App\Models\User;
use App\Models\Vacancy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'pelamar'    => User::where('role', 'applicant')->count(),
            'perusahaan' => User::where('role', 'company')->count(),
            'lowongan'   => Vacancy::count(),
            'lamaran'    => JobApplication::count(),
        ];
        $latest = JobApplication::with(['user', 'vacancy'])->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'latest'));
    }

    public function users(Request $request)
    {
        $users = User::when($request->role, fn ($q, $r) => $q->where('role', $r))
            ->when($request->q, fn ($q, $s) => $q->where(fn ($w) =>
                $w->where('name', 'like', "%{$s}%")->orWhere('email', 'like', "%{$s}%")))
            ->latest()->paginate(10)->withQueryString();

        return view('admin.users', compact('users'));
    }

    public function destroyUser(User $user)
    {
        abort_if($user->role === 'admin', 403, 'Akun admin tidak bisa dihapus.');

        // hapus file CV milik user (pelamar) atau milik lowongan user (perusahaan)
        $apps = $user->role === 'company'
            ? JobApplication::whereIn('vacancy_id', $user->company?->vacancies()->pluck('id') ?? [])->get()
            : $user->applications;
        Storage::delete($apps->pluck('cv_path')->all());

        $user->delete(); // data terkait ikut terhapus (cascade)

        return back()->with('success', 'User dihapus.');
    }

    public function vacancies()
    {
        $vacancies = Vacancy::with('company')->withCount('applications')->latest()->paginate(10);

        return view('admin.vacancies', compact('vacancies'));
    }

    public function destroyVacancy(Vacancy $vacancy)
    {
        Storage::delete($vacancy->applications()->pluck('cv_path')->all());
        $vacancy->delete();

        return back()->with('success', 'Lowongan dihapus.');
    }
}