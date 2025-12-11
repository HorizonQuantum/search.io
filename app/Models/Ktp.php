<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ktp extends Model
{
    use SoftDeletes;

    protected $table = 'ktp';

    protected $fillable = [
        'nik',
        'nama_lengkap',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'alamat',
        'kecamatan',
        'kelurahan',
        'agama',
        'status_perkawinan',
        'kewarganegaraan',
        'masa_berlaku',
        'foto',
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

    public function scopeByStatusCetak($query, $status)
    {
        return $query->where('status_cetak', $status);
    }

    // Methods
    public function getUmurAttribute()
    {
        return $this->tanggal_lahir->age;
    }

    public function getAlamatLengkapAttribute()
    {
        return "{$this->alamat}, RT {$this->rt}/RW {$this->rw}, {$this->kelurahan_desa}, {$this->kecamatan}, {$this->kabupaten_kota}, {$this->provinsi}";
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

    public function markAsPrinted()
    {
        $this->update([
            'status_cetak' => 'selesai',
            'tanggal_cetak' => now(),
        ]);
    }
}