<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Movie extends Model
{
    protected $table = 'movie';
    protected $fillable = [
        'mov_name_th',
        'mov_year',
        'mov_budget',
        'mov_income',
        'mov_dtc_id'
    ];

   public function distributor()
{
    return $this->belongsTo(Distributor::class, 'mov_dtc_id');
}
}
