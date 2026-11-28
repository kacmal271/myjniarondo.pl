<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

use App\Models\Category;

return new class extends Migration
{
  /**
   * Run the migrations.
   */
  public function up(): void
  {
    Schema::create('services', function (Blueprint $table) {
      $table->id();
      $table->timestamps();

      $table->string('slug', 255)
        ->nullable(false)
        ->unique(true);

      $table->foreignIdFor(Category::class)
        ->constrained()
        ->nullOnDelete();

      $table->string('name', 255)
        ->nullable(false)
        ->unique(true);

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
    Schema::dropIfExists('services');
  }
};
