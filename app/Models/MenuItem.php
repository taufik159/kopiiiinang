<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str; // Import Str untuk membuat slug otomatis

class MenuItem extends Model
{
    use HasFactory;

    /**
     * Atribut yang dapat diisi secara massal (mass assignable).
     *
     * @var array<int, string>
     */
    protected $fillable = [
        // 'category_id' telah dihapus
        'name',
        'slug',
        'description',
        'price',
        'image',
        'is_visible',
    ];

    // Relasi 'category()' telah dihapus karena tidak lagi diperlukan.
    
    /**
     * Boot a new instance of the model.
     * Kita akan menggunakan event 'creating' untuk membuat slug secara otomatis
     * setiap kali menu baru dibuat, jika slug tidak diisi manual.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($menuItem) {
            if (empty($menuItem->slug)) {
                $menuItem->slug = Str::slug($menuItem->name);
            }
        });
    }
}
