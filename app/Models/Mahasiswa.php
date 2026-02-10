<?php
// app/Models/Mahasiswa.php

namespace App\Models;

// Perbaikan: Memastikan HasFactory diimpor dengan benar
use Illuminate\Database\Eloquent\Factories\HasFactory; 
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi (fillable)
    protected $fillable = [
        'nim',
        'nama',
        'prodi',
    ];
}