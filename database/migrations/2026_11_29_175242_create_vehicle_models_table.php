<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use App\Models\Make;

return new class extends Migration
{
  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create('vehicle_models', function (Blueprint $table) {
      $table->id();
      $table->timestamps();

      $table->foreignIdFor(Make::class)
        ->nullable(false)
        ->constrained()
        ->cascadeOnDelete();
      
      $table->string('name', 255)
        ->nullable(false)
        ->unique(true);
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('vehicle_models');
  }
};
