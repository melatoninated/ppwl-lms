<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MataPelajaran extends Model
{
    protected $fillable = [
        'nama',
        'kode_kelas',
        'deskripsi',
        'thumbnail',
        'guru_id',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    // Guru yang mengajar mata pelajaran ini
    public function guru(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    // Siswa yang bergabung ke kelas ini
    public function siswa(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'class_student',
            'mata_pelajaran_id',
            'student_id'
        )->withPivot('joined_at')->withTimestamps();
    }

    // Materi pembelajaran dalam kelas ini
    public function materiPembelajaran(): HasMany
    {
        return $this->hasMany(MateriPembelajaran::class);
    }
}
