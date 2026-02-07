<?php
// app/Models/Customer.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'lat',
        'lng',
        'odp_id',
        'status',
        'package',
        'speed',
        'router_mac',
    ];

    protected $casts = [
        'lat' => 'float',
        'lng' => 'float',
        'odp_id' => 'integer',
    ];

    public function odp()
    {
        return $this->belongsTo(ODP::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeSuspended($query)
    {
        return $query->where('status', 'suspended');
    }

    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }
}