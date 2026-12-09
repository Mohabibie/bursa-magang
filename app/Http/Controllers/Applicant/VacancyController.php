<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use App\Models\Vacancy;
use Illuminate\Http\Request;

class VacancyController extends Controller
{
    public function index(Request $request)
    {
        $vacancies = Vacancy::with('company')
            ->where('status', 'buka')
            ->whereDate('deadline', '>=', today())
            ->when($request->q, fn ($query, $s) => $query->where(fn ($w) =>
                $w->where('judul', 'like', "%{$s}%")->orWhere('lokasi', 'like', "%{$s}%")))
            ->when($request->tipe, fn ($query, $t) => $query->where('tipe', $t))
            ->latest()->paginate(9)->withQueryString();

        return view('applicant.vacancies.index', compact('vacancies'));
    }

    public function show(Vacancy $vacancy)
    {
        $vacancy->load('company');
        $applied = JobApplication::where('vacancy_id', $vacancy->id)
            ->where('user_id', auth()->id())->exists();

        return view('applicant.vacancies.show', compact('vacancy', 'applied'));
    }
}