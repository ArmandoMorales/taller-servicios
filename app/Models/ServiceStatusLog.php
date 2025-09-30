<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceStatusLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'service_id','status','changed_at','note','changed_by_technician_id'
    ];

    protected $casts = [
        'changed_at' => 'datetime',
    ];

    public function service()   { return $this->belongsTo(Service::class); }
    public function technician(){ return $this->belongsTo(Technician::class, 'changed_by_technician_id'); }
}
