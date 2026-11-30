<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use App\Models\Package;

return new class extends Migration
{
  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create('packages', function (Blueprint $table) {
      $table->id();
      $table->timestamps();

      $table->string('slug', 255)
        ->nullable(false);

      $table->foreignIdFor(Package::class)
        ->constrained()
        ->cascadeOnDelete();
      
      $table->boolen('is_price_fixed')
        ->nullable(false);

      $table->string('name', 255)
        ->nullable(false);
      
      $table->text('description')
        ->nullable(false);

      $table->unsignedTinyInteger('sort_order')
        ->nullable(false);

      $table->boolean('is_featured')
        ->nullable(false);
    });
  }

  /**
   * Reverse the migrations.
   */
  public function down(): void
  {
    Schema::dropIfExists('packages');
  }
};
