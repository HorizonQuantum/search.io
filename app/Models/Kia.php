<?php
// app/Models/Kia.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kia extends Model
{
    use SoftDeletes;

    protected $table = 'kia';

    protected $fillable = [
        'nomor_kia',
        'nama_anak',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'alamat',
        'kecamatan',
        'kelurahan',
        'nama_ibu',
        'nama_ayah',
        'masa_berlaku',
        'status',
        'foto_anak',
        'user_id',
    ];

    // Relationships
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scopes
    public function scopeBelumCetak($query)
    {
        return $query->where('status_cetak', 'belum');
    }

    public function scopeProsesCetak($query)
    {
        return $query->where('status_cetak', 'proses');
    }

    public function scopeSelesaiCetak($query)
    {
        return $query->where('status_cetak', 'selesai');
    }

    public function scopeImunisasiLengkap($query)
    {
        return $query->where('status_imunisasi', 'lengkap');
    }

    // Methods
    public function getUmurAttribute()
    {
        return $this->tanggal_lahir->age;
    }

    public function getStatusCetakLabelAttribute()
    {
        $labels = [
            'belum' => 'Belum Dicetak',
            'proses' => 'Proses Cetak',
            'selesai' => 'Selesai Dicetak',
        ];
        
        return $labels[$this->status_cetak] ?? $this->status_cetak;
    }

    public function getStatusImunisasiLabelAttribute()
    {
        $labels = [
            'lengkap' => 'Lengkap',
            'belum_lengkap' => 'Belum Lengkap',
        ];
        
        return $labels[$this->status_imunisasi] ?? $this->status_imunisasi;
    }

    public function markAsPrinted()
    {
        $this->update([
            'status_cetak' => 'selesai',
            'tanggal_cetak' => now(),
        ]);
    }

    public function addImunisasi($jenis_imunisasi, $tanggal)
    {
        $riwayat = $this->riwayat_imunisasi ?? [];
        $riwayat[] = [
            'jenis' => $jenis_imunisasi,
            'tanggal' => $tanggal,
            'waktu' => now(),
        ];
        
        $this->update([
            'riwayat_imunisasi' => $riwayat,
        ]);
    }
}