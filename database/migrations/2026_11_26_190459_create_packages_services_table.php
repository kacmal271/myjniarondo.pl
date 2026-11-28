<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use App\Models\Package;
use App\Models\Service;

return new class extends Migration
{
  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create('packages_services', function (Blueprint $table) {
      
      $table->foreignIdFor(Package::class)
        ->nullable(false)
        ->constrained()
        ->cascadeOnDelete();

      $table->foreignIdFor(Service::class)
        ->nullable(false)
        ->constrained()
        ->cascadeOnDelete();
      
      $table->primary(['package_id', 'service_id']);

    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('packages_services');
  }
};
