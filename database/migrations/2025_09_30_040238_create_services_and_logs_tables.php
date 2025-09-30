<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void {
    Schema::create('clients', function (Blueprint $t) {
      $t->id(); $t->string('full_name',100);
      $t->string('phone',25)->nullable();
      $t->string('email',100)->nullable()->unique();
      $t->string('address',255)->nullable();
      $t->timestamps(); $t->softDeletes();
    });

    Schema::create('technicians', function (Blueprint $t) {
      $t->id(); $t->string('full_name',100);
      $t->string('email',100)->unique();
      $t->string('phone',25)->nullable();
      $t->timestamps(); $t->softDeletes();
    });

    Schema::create('brands', function (Blueprint $t) {
      $t->id(); $t->string('name',80)->unique();
      $t->timestamps(); $t->softDeletes();
    });

    Schema::create('devices', function (Blueprint $t) {
      $t->id();
      $t->unsignedBigInteger('client_id');
      $t->unsignedBigInteger('brand_id');
      $t->string('type',20);
      $t->string('model',80)->nullable();
      $t->string('serial_number',120)->nullable()->unique();
      $t->text('notes')->nullable();
      $t->timestamps(); $t->softDeletes();
      $t->index(['client_id','brand_id','type']);
    });

    Schema::create('services', function (Blueprint $t) {
      $t->id();
      $t->unsignedBigInteger('device_id');
      $t->dateTime('received_at');
      $t->text('problem_description');
      $t->text('diagnosis')->nullable();
      $t->text('solution')->nullable();
      $t->unsignedBigInteger('assigned_technician_id')->nullable();
      $t->string('status',15)->default('recibido');
      $t->dateTime('delivered_at')->nullable();
      $t->decimal('cost',10,2)->default(0);
      $t->timestamps(); $t->softDeletes();
      $t->index(['device_id','status','assigned_technician_id']);
    });

    Schema::create('service_status_logs', function (Blueprint $t) {
      $t->id();
      $t->unsignedBigInteger('service_id');
      $t->string('status',15);
      $t->dateTime('changed_at')->useCurrent();
      $t->text('note')->nullable();
      $t->unsignedBigInteger('changed_by_technician_id')->nullable();
      $t->timestamps();
      $t->index(['service_id','status']);
    });
  }

  public function down(): void {
    Schema::dropIfExists('service_status_logs');
    Schema::dropIfExists('services');
    Schema::dropIfExists('devices');
    Schema::dropIfExists('brands');
    Schema::dropIfExists('technicians');
    Schema::dropIfExists('clients');
  }
};
