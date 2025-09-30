<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    ClientController,
    BrandController,
    TechnicianController,
    DeviceController,
    ServiceController,
    ServiceStatusLogController
};

// Ruta inicial: redirige a servicios
Route::get('/', fn() => redirect()->route('services.index'));

// Rutas resource para cada entidad
Route::resources([
    'clients'       => ClientController::class,
    'brands'        => BrandController::class,
    'technicians'   => TechnicianController::class,
    'devices'       => DeviceController::class,
    'services'      => ServiceController::class,
    'service-logs'  => ServiceStatusLogController::class,
]);


