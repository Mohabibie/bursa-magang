<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vacancy extends Model
{
    //
    protected $fillable = ['company_id', 'judul', 'deskripsi', 'lokasi', 'tipe', 'deadline', 'status'];
    protected $casts = ['deadline' => 'date'];
    public function company() { return $this->belongsTo(Company::class); }
    public function applications() { return $this->hasMany(JobApplication::class); }
    public function isOpen(): bool
    {
        return $this->status === 'buka' && $this->deadline->gte(today());
    }
}
