<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanPernikahan extends Model
{
    protected $table = 'laporan_pernikahan';
    protected $primaryKey = 'id_laporan';

    protected $fillable = [
        'tanggal_perkawinan',
        'nama_suami',
        'nik_suami',
        'ttl_suami',
        'nama_istri',
        'nik_istri',
        'ttl_istri',
        'nomor_akta_nikah',
        'id_kecamatan',
        'status_validasi',
        'validated_by',
        'validated_at',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'tanggal_perkawinan' => 'date',
        'validated_at' => 'datetime',
    ];

    public function kecamatan()
    {
        return $this->belongsTo(Kecamatan::class, 'id_kecamatan', 'id_kecamatan');
    }

    public function validator()
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
