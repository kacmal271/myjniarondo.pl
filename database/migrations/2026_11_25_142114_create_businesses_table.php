<?php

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
    Schema::create('businesses', function (Blueprint $table) {
      
      $table->id();
      
      $table->timestamps();

      $table->string('slug', 255)
        ->nullable(false)
        ->unique(true);

      $table->string('name', 255)
        ->nullable(false);
      
      $table->string('slogan', 255)
        ->nullable(false);
      
      $table->string('email', 255)
        ->nullable(false);
      
      $table->string('photo', 12)
        ->nullable(false);
      
      $table->string('street', 255)
        ->nullable(false);
      
      $table->string('city', 255)
        ->nullable(false);
      
      $table->string('postal_code', 6)
        ->nullable(false);
      
      $table->float('latitude', precision: 16)
        ->nullable(false);
      
      $table->float('longitude', precision: 16)
        ->nullable(false);
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('businesses');
  }
};
