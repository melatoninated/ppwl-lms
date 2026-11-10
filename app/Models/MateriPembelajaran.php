<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MateriPembelajaran extends Model
{
    protected $fillable = [
        'mata_pelajaran_id',
        'uploaded_by',
        'judul',
        'deskripsi',
        'file_path',
        'nama_file_asli',
        'mime_type',
        'ukuran_file',
    ];

    public function mataPelajaran(): BelongsTo
    {
        return $this->belongsTo(MataPelajaran::class);
    }

    public function pengunggah(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
