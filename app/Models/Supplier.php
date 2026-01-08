<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $table = 'suppliers';
    protected $primaryKey = 'id_supplier';
    protected $fillable = ['nama_supplier', 'email', 'no_telepon', 'alamat'];

    public function bahans()
    {
        return $this->hasMany(Bahan::class, 'id_supplier');
    }


}
