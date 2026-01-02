<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory; //data uniq

    protected $table = 'products'; //ini adalah tabel product
    protected $primaryKey = 'id'; 
    protected $fillable = ['name', 'description', 'price', 'stock','image', 'created_at', 'updated_at']; //memanggil fungsi input dari tabel product
    


}
