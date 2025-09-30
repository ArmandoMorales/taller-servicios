<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceStatusLog;
use App\Models\Device;
use App\Models\Technician;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    // GET /services
    public function index()
    {
        $services = Service::with(['device.brand','device.client','technician'])
            ->latest('received_at')->paginate(10);

        return view('services.index', compact('services'));
    }

    // GET /services/create
    public function create()
    {
        return view('services.create', [
            'devices' => Device::with(['brand','client'])->orderBy('id','desc')->get(),
            'technicians' => Technician::orderBy('full_name')->get(),
            'statuses' => ['recibido','reparando','finalizado','entregado'],
        ]);
    }

    // POST /services
    public function store(Request $r)
    {
        $data = $r->validate([
            'device_id' => ['required','exists:devices,id'],
            'received_at' => ['required','date'],
            'problem_description' => ['required','string'],
            'diagnosis' => ['nullable','string'],
            'solution' => ['nullable','string'],
            'assigned_technician_id' => ['nullable','exists:technicians,id'],
            'status' => ['required','in:recibido,reparando,finalizado,entregado'],
            'delivered_at' => ['nullable','date'],
            'cost' => ['required','numeric','min:0'],
        ]);

        $service = Service::create($data);

        ServiceStatusLog::create([
            'service_id'=>$service->id,
            'status'=>$service->status,
            'note'=>'Estado inicial',
            'changed_by_technician_id'=>$service->assigned_technician_id,
            'changed_at'=>now()
        ]);

        return redirect()->route('services.show',$service)->with('ok','Servicio creado');
    }

    // GET /services/{service}
    public function show(Service $service)
    {
        $service->load(['device.brand','device.client','technician','statusLogs.technician']);
        return view('services.show', compact('service'));
    }

    // GET /services/{service}/edit
    public function edit(Service $service)
    {
        return view('services.edit', [
            'service' => $service->load('device','technician'),
            'devices' => Device::with(['brand','client'])->orderBy('id','desc')->get(),
            'technicians' => Technician::orderBy('full_name')->get(),
            'statuses' => ['recibido','reparando','finalizado','entregado'],
        ]);
    }

    // PUT/PATCH /services/{service}
    public function update(Request $r, Service $service)
    {
        $old = $service->status;

        $data = $r->validate([
            'device_id' => ['required','exists:devices,id'],
            'received_at' => ['required','date'],
            'problem_description' => ['required','string'],
            'diagnosis' => ['nullable','string'],
            'solution' => ['nullable','string'],
            'assigned_technician_id' => ['nullable','exists:technicians,id'],
            'status' => ['required','in:recibido,reparando,finalizado,entregado'],
            'delivered_at' => ['nullable','date'],
            'cost' => ['required','numeric','min:0'],
        ]);

        $service->update($data);

        if ($old !== $service->status) {
            ServiceStatusLog::create([
                'service_id'=>$service->id,
                'status'=>$service->status,
                'note'=>'Cambio de estado',
                'changed_by_technician_id'=>$service->assigned_technician_id,
                'changed_at'=>now()
            ]);
        }

        return redirect()->route('services.show',$service)->with('ok','Servicio actualizado');
    }

    // DELETE /services/{service}
    public function destroy(Service $service)
    {
        $service->delete();
        return redirect()->route('services.index')->with('ok','Servicio eliminado');
    }
}
