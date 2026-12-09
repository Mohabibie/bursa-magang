<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use App\Models\Vacancy;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function index()
    {
        $applications = auth()->user()->applications()
            ->with('vacancy.company')->latest()->paginate(10);

        return view('applicant.applications.index', compact('applications'));
    }

    public function store(Request $request, Vacancy $vacancy)
    {
        abort_unless($vacancy->isOpen(), 403, 'Lowongan sudah ditutup.');

        $already = JobApplication::where('vacancy_id', $vacancy->id)
            ->where('user_id', auth()->id())->exists();
        if ($already) {
            return back()->with('error', 'Kamu sudah melamar lowongan ini.');
        }

        $data = $request->validate([
            'cv'    => 'required|file|mimes:pdf|max:2048',
            'pesan' => 'nullable|string|max:1000',
        ]);

        $path = $request->file('cv')->store('cv'); // disk private, tidak bisa diakses lewat URL

        JobApplication::create([
            'vacancy_id' => $vacancy->id,
            'user_id'    => auth()->id(),
            'cv_path'    => $path,
            'pesan'      => $data['pesan'] ?? null,
        ]);

        return redirect()->route('applicant.applications.index')
            ->with('success', 'Lamaran berhasil dikirim.');
    }
}