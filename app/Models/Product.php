<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products'; // Pastikan ini sesuai dengan nama tabel di DB Anda

    protected $fillable = [
        'id', // Ini mungkin ID internal atau kode produk, sesuaikan jika beda
        'name',
        'image', // Nama kolom untuk gambar
        'description', // Nama kolom untuk deskripsi
        'price',
        'stock',
    ];
}