<?php

namespace App\Models\Platform;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Feature extends Model
{
    use HasUuids;

    protected $fillable = [
        'key',
        'name',
        'description',
    ];

    public function plans()
    {
        return $this->belongsToMany(Plan::class, 'feature_plan')
            ->withPivot('config')
            ->withTimestamps();
    }
}