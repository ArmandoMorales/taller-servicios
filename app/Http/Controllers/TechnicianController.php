<?php

namespace App\Http\Controllers;

use App\Models\Technician;
use Illuminate\Http\Request;

class TechnicianController extends Controller
{
    public function index()
    {
        $technicians = Technician::orderBy('full_name')->paginate(10);
        return view('technicians.index', compact('technicians'));
    }

    public function create()
    {
        return view('technicians.create');
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'full_name' => ['required','string','max:100'],
            'email'     => ['required','email','max:100','unique:technicians,email'],
            'phone'     => ['nullable','string','max:25'],
        ]);
        $technician = Technician::create($data);
        return redirect()->route('technicians.show',$technician)->with('ok','Técnico creado');
    }

    public function show(Technician $technician)
    {
        // si quieres, carga relaciones: $technician->load('services');
        return view('technicians.show', compact('technician'));
    }

    public function edit(Technician $technician)
    {
        return view('technicians.edit', compact('technician'));
    }

    public function update(Request $r, Technician $technician)
    {
        $data = $r->validate([
            'full_name' => ['required','string','max:100'],
            'email'     => ['required','email','max:100','unique:technicians,email,'.$technician->id],
            'phone'     => ['nullable','string','max:25'],
        ]);
        $technician->update($data);
        return redirect()->route('technicians.show',$technician)->with('ok','Técnico actualizado');
    }

    public function destroy(Technician $technician)
    {
        $technician->delete();
        return redirect()->route('technicians.index')->with('ok','Técnico eliminado');
    }
}
