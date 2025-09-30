<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Technician extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['full_name','email','phone'];

    public function services()
    {
        return $this->hasMany(Service::class, 'assigned_technician_id');
    }

    public function statusLogs()
    {
        return $this->hasMany(ServiceStatusLog::class, 'changed_by_technician_id');
    }
}
