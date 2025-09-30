<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'device_id','received_at','problem_description','diagnosis','solution',
        'assigned_technician_id','status','delivered_at','cost'
    ];

    protected $casts = [
        'received_at' => 'datetime',
        'delivered_at' => 'datetime',
        'cost' => 'decimal:2',
    ];

    public function device()     { return $this->belongsTo(Device::class); }
    public function technician() { return $this->belongsTo(Technician::class, 'assigned_technician_id'); }
    public function statusLogs() { return $this->hasMany(ServiceStatusLog::class); }
}
