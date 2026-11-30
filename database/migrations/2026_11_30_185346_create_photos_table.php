<?php

use App\Models\Service;
use App\Models\VehicleModel;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create('photos', function (Blueprint $table) {
      $table->id();
      $table->timestamps();

      $table->foreignIdFor(VehicleModel::class)
        ->nullable(false)
        ->constrained()
        ->nullOnDelete();
      
      $table->foreignIdFor(Service::class)
        ->nullable(false)
        ->constrained()
        ->cascadeOnDelete();

      $table->unsignedTinyInteger('sort_order')
        ->nullable(false);

      $table->boolean('is_service_done')
        ->nullable(false);

      $table->string('caption', 255);

      $table->string('path', 1024)
        ->nullable(false);
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('photos');
  }
};
