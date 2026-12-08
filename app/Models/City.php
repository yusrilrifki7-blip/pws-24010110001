<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['province_id', 'code', 'name'])]
class City extends Model
{
    use SoftDeletes;

    // supaya province_id selalu tampil sebagai angka di JSON
    protected $casts = ['province_id' => 'integer'];

    public function province()
    {
        return $this->belongsTo(Province::class);
    }
    
    public function districts()
    {
        return $this->hasMany(District::class);
    }
}
