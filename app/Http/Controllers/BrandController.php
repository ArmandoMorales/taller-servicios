<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function index()
    {
        $brands = Brand::orderBy('name')->paginate(10);
        return view('brands.index', compact('brands'));
    }

    public function create()
    {
        return view('brands.create');
    }

    public function store(Request $r)
    {
        $data = $r->validate([
            'name' => ['required','string','max:80','unique:brands,name'],
        ]);

        $brand = Brand::create($data);

        return redirect()->route('brands.show',$brand)->with('ok','Marca creada');
    }

    public function show(Brand $brand)
    {
        return view('brands.show', compact('brand'));
    }

    public function edit(Brand $brand)
    {
        return view('brands.edit', compact('brand'));
    }

    public function update(Request $r, Brand $brand)
    {
        $data = $r->validate([
            'name' => ['required','string','max:80','unique:brands,name,'.$brand->id],
        ]);

        $brand->update($data);

        return redirect()->route('brands.show',$brand)->with('ok','Marca actualizada');
    }

    public function destroy(Brand $brand)
    {
        $brand->delete();
        return redirect()->route('brands.index')->with('ok','Marca eliminada');
    }
}
