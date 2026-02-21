<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CategoryItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'categories_item'; // ⬅️ penting, karena bukan default Laravel
    protected $fillable = [
        'kode',
        'name',
    ];

    public function masterItems()
    {
        return $this->hasMany(MasterItem::class, 'kategori_id');
    }
}
