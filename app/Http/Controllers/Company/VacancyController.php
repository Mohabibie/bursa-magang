<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Vacancy;
use Illuminate\Http\Request;

class VacancyController extends Controller
{
    private function company()
    {
        $company = auth()->user()->company;
        abort_if(!$company, 403, 'Profil perusahaan belum ada.');
        return $company;
    }

    private function ownedBy(Vacancy $vacancy): void
    {
        abort_if($vacancy->company_id !== $this->company()->id, 403);
    }

    private function rules(): array
    {
        return [
            'judul'     => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'lokasi'    => 'required|string|max:255',
            'tipe'      => 'required|in:magang,part-time',
            'deadline'  => 'required|date|after_or_equal:today',
            'status'    => 'required|in:buka,tutup',
        ];
    }

    public function index()
    {
        $vacancies = $this->company()->vacancies()
            ->withCount('applications')->latest()->paginate(10);
        return view('company.vacancies.index', compact('vacancies'));
    }

    public function create()
    {
        return view('company.vacancies.create');
    }

    public function store(Request $request)
    {
        $this->company()->vacancies()->create($request->validate($this->rules()));
        return redirect()->route('company.vacancies.index')
            ->with('success', 'Lowongan berhasil dibuat.');
    }

    public function edit(Vacancy $vacancy)
    {
        $this->ownedBy($vacancy);
        return view('company.vacancies.edit', compact('vacancy'));
    }

    public function update(Request $request, Vacancy $vacancy)
    {
        $this->ownedBy($vacancy);
        $vacancy->update($request->validate($this->rules()));
        return redirect()->route('company.vacancies.index')
            ->with('success', 'Lowongan berhasil diperbarui.');
    }

    public function destroy(Vacancy $vacancy)
    {
        $this->ownedBy($vacancy);
        $vacancy->delete();
        return redirect()->route('company.vacancies.index')
            ->with('success', 'Lowongan dihapus.');
    }
}