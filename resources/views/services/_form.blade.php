@csrf
<div class="grid md:grid-cols-2 gap-4">
  <x-forms/select name="device_id" label="Equipo" :required="true"
    :value="$service->device_id ?? null"
    :options="$devices->mapWithKeys(fn($d)=>[$d->id => '#'.$d->id.' - '.$d->brand->name.' '.$d->model.' ('.$d->client->full_name.')'])->toArray()" />

  <x-forms/select name="assigned_technician_id" label="Técnico asignado"
    :value="$service->assigned_technician_id ?? null"
    :options="['' => '-- ninguno --'] + $technicians->mapWithKeys(fn($t)=>[$t->id => $t->full_name])->toArray()" />

  <x-forms/input type="datetime-local" name="received_at" label="Recibido en" :required="true"
    :value="isset($service)?$service->received_at->format('Y-m-d\TH:i'):now()->format('Y-m-d\TH:i')" />

  <x-forms/select name="status" label="Estado" :required="true"
    :value="$service->status ?? 'recibido'"
    :options="collect($statuses)->mapWithKeys(fn($s)=>[$s=>ucfirst($s)])->toArray()" />

  <x-forms/textarea name="problem_description" label="Problema reportado" :required="true"
    :value="$service->problem_description ?? ''" class="md:col-span-2" />

  <x-forms/textarea name="diagnosis" label="Diagnóstico" :value="$service->diagnosis ?? ''" />
  <x-forms/textarea name="solution" label="Solución" :value="$service->solution ?? ''" />

  <x-forms/input type="datetime-local" name="delivered_at" label="Fecha entrega (opcional)"
    :value="isset($service)&&$service->delivered_at ? $service->delivered_at->format('Y-m-d\TH:i') : ''" />

  <x-forms/input type="number" step="0.01" min="0" name="cost" label="Costo (Q)" :required="true"
    :value="$service->cost ?? 0" />
</div>
