<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterItem extends Model
{
    use HasFactory,SoftDeletes;

    protected $table = 'master_items';

    protected $fillable = [
        'kode',
        'nama',
        'harga_beli',
        'laba',
        'supplier',
        'jenis',
        'foto',
        'kategori_id'
    ];

    public function category()
    {
        return $this->belongsTo(CategoryItem::class, 'kategori_id');
    }
}
