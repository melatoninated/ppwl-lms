<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Kelas yang diajar oleh guru
    public function mataPelajaranDiajar(): HasMany
    {
        return $this->hasMany(MataPelajaran::class, 'guru_id');
    }

    // Kelas yang diikuti oleh siswa
    public function kelasDiikuti(): BelongsToMany
    {
        return $this->belongsToMany(
            MataPelajaran::class,
            'class_student',
            'student_id',
            'mata_pelajaran_id'
        )->withPivot('joined_at')->withTimestamps();
    }

    // Materi yang diunggah oleh pengguna
    public function materiDiunggah(): HasMany
    {
        return $this->hasMany(MateriPembelajaran::class, 'uploaded_by');
    }
}
