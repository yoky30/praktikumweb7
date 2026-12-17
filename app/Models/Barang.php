<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';

    protected $guarded = ['id'];

    public $timestamps = false;

    public function status(): string
    {
        $stok = (int) $this->stok;

        if ($stok <= 5) {
            return 'Menipis';
        }

        return $stok <= 20 ? 'Sedang' : 'Aman';
    }
}
