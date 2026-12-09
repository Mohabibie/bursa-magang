<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use App\Models\Vacancy;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ApplicationController extends Controller
{
    private function authorizeVacancy(Vacancy $vacancy): void
    {
        abort_if($vacancy->company_id !== auth()->user()->company?->id, 403);
    }

    public function index(Vacancy $vacancy)
    {
        $this->authorizeVacancy($vacancy);
        $applications = $vacancy->applications()->with('user')->latest()->get();

        return view('company.applications.index', compact('vacancy', 'applications'));
    }

    public function updateStatus(Request $request, JobApplication $application)
    {
        $this->authorizeVacancy($application->vacancy);

        $data = $request->validate([
            'status' => 'required|in:Dikirim,Diproses,Diterima,Ditolak',
        ]);
        $application->update($data);

        return back()->with('success', 'Status pelamar diperbarui.');
    }

    public function downloadCv(JobApplication $application)
    {
        $this->authorizeVacancy($application->vacancy);
        abort_unless(Storage::exists($application->cv_path), 404);

        return Storage::download(
            $application->cv_path,
            'CV_' . Str::slug($application->user->name) . '.pdf'
        );
    }

    public function pdf(Vacancy $vacancy)
    {
        $this->authorizeVacancy($vacancy);
        $applications = $vacancy->applications()->with('user')->latest()->get();
        $vacancy->load('company');

        return Pdf::loadView('company.applications.pdf', compact('vacancy', 'applications'))
            ->download('rekap-pelamar-' . Str::slug($vacancy->judul) . '.pdf');
    }
}