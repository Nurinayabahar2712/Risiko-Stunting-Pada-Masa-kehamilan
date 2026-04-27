<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BantuanRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_nik',
        'deskripsi',
        'status',

    ];

    /**
     * Relasi ke user TPK berdasarkan NIK.
     */
    public function tpkUser()
    {
        return $this->belongsTo(User::class, 'user_nik', 'NIK');
    }

    /**
     * Relasi ke user yang mengirim permintaan (bisa admin atau TPK) berdasarkan ID.
     */
    public function requestedBy()
    {
        return $this->belongsTo(User::class, 'requested_by_id');
    }

    /**
     * Cek apakah permintaan ini dibuat oleh admin.
     */
    public function isRequestedByAdmin()
    {
        return $this->requested_by_role === 'admin';
    }

    /**
     * Cek apakah permintaan ini dibuat oleh TPK.
     */
    public function isRequestedByTPK()
    {
        return $this->requested_by_role === 'tpk';
    }
}
