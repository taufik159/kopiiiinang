<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    /**
     * Atribut yang dapat diisi secara massal.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'order_number',
        'customer_name',
        'total_amount',
        'status',
        'amount_paid',      // <-- TAMBAHKAN INI
        'change_amount',    // <-- TAMBAHKAN INI
    ];

    /**
     * Mendefinisikan relasi "has-many" dengan OrderDetail.
     * Satu Pesanan memiliki banyak Detail Pesanan.
     */
    public function details()
    {
        return $this->hasMany(OrderDetail::class);
    }
}
