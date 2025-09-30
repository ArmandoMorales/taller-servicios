<?php

namespace App\Http\Controllers;

use App\Models\ServiceStatusLog;
use App\Models\Service;
use App\Models\Technician;
use Illuminate\Http\Request;

class ServiceStatusLogController extends Controller
{
    public function index()
    {
        $logs = ServiceStatusLog::with(['service.device.client','technician'])
            ->latest('changed_at')
            ->paginate(15);

        return view('service_logs.index', compact('logs'));
    }

    public function create()
    {
        return view('service_logs.create', [
            'services' => Service::with(['device.client'])->orderBy('id','desc')->get(),
            'technicians' => Technician::orderBy('full_name')->get(),
            'statuses' => ['recibido','reparando','finalizado','entregado'],
        ]);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'service_id' => ['required','exists:services,id'],
            'status' => ['required','in:recibido,reparando,finalizado,entregado'],
            'note' => ['nullable','string'],
            'changed_at' => ['nullable','date'],
            'changed_by_technician_id' => ['nullable','exists:technicians,id'],
        ]);

        if (empty($data['changed_at'])) {
            $data['changed_at'] = now();
        }

        ServiceStatusLog::create($data);

        return redirect()->route('service-logs.index')->with('ok','Registro de estado creado');
    }

    public function show(ServiceStatusLog $service_log)
    {
        $service_log->load(['service.device.client','technician']);
        return view('service_logs.show', compact('service_log'));
    }

    public function edit(ServiceStatusLog $service_log)
    {
        return view('service_logs.edit', [
            'service_log' => $service_log,
            'services' => Service::with(['device.client'])->orderBy('id','desc')->get(),
            'technicians' => Technician::orderBy('full_name')->get(),
            'statuses' => ['recibido','reparando','finalizado','entregado'],
        ]);
    }

    public function update(Request $r, ServiceStatusLog $service_log)
    {
        $data = $r->validate([
            'service_id' => ['required','exists:services,id'],
            'status' => ['required','in:recibido,reparando,finalizado,entregado'],
            'note' => ['nullable','string'],
            'changed_at' => ['nullable','date'],
            'changed_by_technician_id' => ['nullable','exists:technicians,id'],
        ]);

        $service_log->update($data);

        return redirect()->route('service-logs.show',$service_log)->with('ok','Registro actualizado');
    }

    public function destroy(ServiceStatusLog $service_log)
    {
        $service_log->delete();
        return redirect()->route('service-logs.index')->with('ok','Registro eliminado');
    }
}
