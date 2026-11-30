<?php

use App\Models\Service;
use App\Models\VehicleSize;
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
    Schema::create('prices', function (Blueprint $table) {
      $table->id();
      $table->timestamps();
      
      // nullable: 'usuwanie_naklejek'
      // price cell spans the whole row
      $table->foreignIdFor(VehicleSize::class)
        ->constrained()
        ->cascadeOnDelete();

      $table->foreignIdFor(Service::class)
        ->nullable(false)
        ->constrained()
        ->cascadeOnDelete();

      // if price exists														=> "{{price}}"
      // if price_low exists && price_high exists	  => "{{price_low}}-{{price_high}}
      // if price_low exists 											  => "Od {{price_low}}"
      // if price_high exists											  => "Do {{price_high}}"
      // if price_tag exists												=> "Cena do negocjacji"
      // otherwise return default: "Wycena do ustalenia"

      $table->unsignedInteger('price');

      $table->unsignedInteger('price_low');

      $table->unsignedInteger('price_high');

      $table->string('price_tag', 255);

      // minutes are the smallest window interval
      
      // you can implement this logic as: Value Object Casting
      
      // https://laravel.com/framework/docs/eloquent-mutators#value-object-casting

      $table->unsignedInteger('time');

      $table->unsignedInteger('time_low');

      $table->unsignedInteger('time_high');

      $table->string('time_tag', 255);
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('prices');
  }
};
