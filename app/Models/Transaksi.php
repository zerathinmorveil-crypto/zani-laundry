<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksi';

    protected $fillable = [
        'customer_id',
        'service_id',
        'berat',
        'total_bayar',
        'tgl_transaksi',
        'tgl_ambil',
        'metode_bayar'
    ];

    protected $casts = [
        'tgl_transaksi' => 'date',
        'tgl_ambil' => 'date',
    ];

    public function customer() 
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function member()
    {
        return $this->belongsTo(Member::class, 'customer_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }
}