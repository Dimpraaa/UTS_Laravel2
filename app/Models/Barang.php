<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Barang extends Model
{
    use HasFactory;

    protected $fillable = ['kode','nama','kategori','stok','harga','user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
