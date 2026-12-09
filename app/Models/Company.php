<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    //
    protected $fillable = ['user_id', 'nama_perusahaan', 'alamat', 'deskripsi'];
    public function user() { return $this->belongsTo(User::class); }
    public function vacancies() { return $this->hasMany(Vacancy::class); }
}
