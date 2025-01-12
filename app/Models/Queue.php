<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Queue extends Model
{
    protected $guarded = [
        "id"
    ];

    protected static function booted()
    {
        static::saved(function ($queue) {
            // Setiap kali ada perubahan, update cache
            Cache::put('queues_data', Queue::all(), now()->addSeconds(10));
        });

        static::deleted(function ($queue) {
            // Setiap kali ada data yang dihapus, hapus cache
            Cache::forget('queues_data');
        });
    }
}
