<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use App\Observers\AuditObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[ObservedBy(AuditObserver::class)]
#[Fillable(['city_id', 'code', 'name'])]
class District extends Model
{
    use SoftDeletes;

    // supaya city_id selalu tampil sebagai angka di JSON
    protected $casts = ['city_id' => 'integer'];
    
    public function city()
    {
        return $this->belongsTo(City::class);
    }
}
