<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    // Izinkan semua kolom diisi secara mass assignment
    protected $guarded = [];

    // Jika mau lebih ketat, bisa pakai fillable = [ 'kolom1', 'kolom2', ...]
    // Tapi karena banyak kolom, guarded kosong adalah opsi aman untuk import.
}
