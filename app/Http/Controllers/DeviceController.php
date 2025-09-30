<?php

namespace App\Http\Controllers;

use App\Models\{Device, Client, Brand};
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    public function index()
    {
        $devices = Device::with(['client','brand'])->latest()->paginate(10);
        return view('devices.index', compact('devices'));
    }

    public function create()
    {
        return view('devices.create', [
            'clients' => Client::orderBy('full_name')->get(),
            'brands'  => Brand::orderBy('name')->get(),
            'types'   => ['laptop','smartphone','desktop','printer','otro'],
        ]);
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'client_id'    => ['required','exists:clients,id'],
            'brand_id'     => ['required','exists:brands,id'],
            'type'         => ['required','in:laptop,smartphone,desktop,printer,otro'],
            'model'        => ['nullable','string','max:80'],
            'serial_number'=> ['nullable','string','max:120','unique:devices,serial_number'],
            'notes'        => ['nullable','string'],
        ]);
        $device = Device::create($data);
        return redirect()->route('devices.show',$device)->with('ok','Equipo creado');
    }

    public function show(Device $device)
    {
        $device->load(['client','brand','services']);
        return view('devices.show', compact('device'));
    }

    public function edit(Device $device)
    {
        return view('devices.edit', [
            'device'  => $device,
            'clients' => Client::orderBy('full_name')->get(),
            'brands'  => Brand::orderBy('name')->get(),
            'types'   => ['laptop','smartphone','desktop','printer','otro'],
        ]);
    }

    public function update(Request $r, Device $device)
    {
        $data = $r->validate([
            'client_id'    => ['required','exists:clients,id'],
            'brand_id'     => ['required','exists:brands,id'],
            'type'         => ['required','in:laptop,smartphone,desktop,printer,otro'],
            'model'        => ['nullable','string','max:80'],
            'serial_number'=> ['nullable','string','max:120','unique:devices,serial_number,'.$device->id],
            'notes'        => ['nullable','string'],
        ]);
        $device->update($data);
        return redirect()->route('devices.show',$device)->with('ok','Equipo actualizado');
    }

    public function destroy(Device $device)
    {
        $device->delete();
        return redirect()->route('devices.index')->with('ok','Equipo eliminado');
    }
}
