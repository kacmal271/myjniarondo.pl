<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

use App\Models\VehicleModel;

class VehicleModelSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    DB::table('vehicle_models')->insert([
      'make_id' => VehicleModel::where('name', '=', 'škoda')->first(),
      'name' => 'skala',
    ]);

    DB::table('vehicle_models')->insert([
      'make_id' => VehicleModel::where('name', '=', 'bmw')->first(),
      'name' => 'X1',
    ]);

    DB::table('vehicle_models')->insert([
      'make_id' => VehicleModel::where('name', '=', 'smart')->first(),
      'name' => 'fortwo',
    ]);

    DB::table('vehicle_models')->insert([
      'make_id' => VehicleModel::where('name', '=', 'citroën')->first(),
      'name' => 'C1',
    ]);

    DB::table('vehicle_models')->insert([
      'make_id' => VehicleModel::where('name', '=', 'citroën')->first(),
      'name' => 'scenic',
    ]);

    DB::table('vehicle_models')->insert([
      'make_id' => VehicleModel::where('name', '=', 'vw')->first(),
      'name' => 'golf',
    ]);

    DB::table('vehicle_models')->insert([
      'make_id' => VehicleModel::where('name', '=', 'vw')->first(),
      'name' => 'passat',
    ]);

    DB::table('vehicle_models')->insert([
      'make_id' => VehicleModel::where('name', '=', 'vw')->first(),
      'name' => 'transporter',
    ]);

    DB::table('vehicle_models')->insert([
      'make_id' => VehicleModel::where('name', '=', 'ford')->first(),
      'name' => 'transit',
    ]);

    DB::table('vehicle_models')->insert([
      'make_id' => VehicleModel::where('name', '=', 'ford')->first(),
      'name' => 'transit',
    ]);
  }
}
