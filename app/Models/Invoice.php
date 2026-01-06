<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor_invoice',
        'tanggal_invoice',
        'nama_pelanggan',
        'alamat_pelanggan',
        'nomor_transaksi',
        'total_biaya',
        'deskripsi',
    ];
}
