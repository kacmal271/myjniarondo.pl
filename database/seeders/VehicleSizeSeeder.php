<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VehicleSizeSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    DB::table('vehicle_sizes')->insert([
      'description' => 'mikro',
      'sort_order' => 10
    ]);
    
    DB::table('vehicle_sizes')->insert([
      'description' => 'mały',
      'sort_order' => 20
    ]);
    
    DB::table('vehicle_sizes')->insert([
      'description' => 'średni',
      'sort_order' => 30
    ]);

    DB::table('vehicle_sizes')->insert([
      'description' => 'duży',
      'sort_order' => 40
    ]);

    DB::table('vehicle_sizes')->insert([
      'description' => 'minivan / pickup',
      'sort_order' => 50
    ]);

    DB::table('vehicle_sizes')->insert([
      'description' => 'bus / kamper (do 3,5 ton)',
      'sort_order' => 60
    ]);
  }
}
