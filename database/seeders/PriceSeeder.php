<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\VehicleSize;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PriceSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    // ZEWNETRZNE

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'mikro')->first(),
      'service_id' => Service::where('slug', '=', 'zewnetrzne')->first(),
      
      'price' => 60,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'mały')->first(),
      'service_id' => Service::where('slug', '=', 'zewnetrzne')->first(),
      
      'price' => 70,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'średni')->first(),
      'service_id' => Service::where('slug', '=', 'zewnetrzne')->first(),
      
      'price' => 80,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'duży')->first(),
      'service_id' => Service::where('slug', '=', 'zewnetrzne')->first(),
      
      'price' => 90,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'minivan / pickup')->first(),
      'service_id' => Service::where('slug', '=', 'zewnetrzne')->first(),
      
      'price' => 100,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'bus / kamper (do 3,5 ton)')->first(),
      'service_id' => Service::where('slug', '=', 'zewnetrzne')->first(),
      
      'price' => 110,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    // PODWOZIE

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'mikro')->first(),
      'service_id' => Service::where('slug', '=', 'podwozie')->first(),
      
      'price' => null,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'mały')->first(),
      'service_id' => Service::where('slug', '=', 'podwozie')->first(),
      
      'price' => null,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'średni')->first(),
      'service_id' => Service::where('slug', '=', 'podwozie')->first(),
      
      'price' => null,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'duży')->first(),
      'service_id' => Service::where('slug', '=', 'podwozie')->first(),
      
      'price' => null,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'minivan / pickup')->first(),
      'service_id' => Service::where('slug', '=', 'podwozie')->first(),
      
      'price' => null,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'bus / kamper (do 3,5 ton)')->first(),
      'service_id' => Service::where('slug', '=', 'podwozie')->first(),
      
      'price' => null,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);
    
    // FELGI

    DB::table('prices')->insert([
      'vehicle_size_id' => null,
      'service_id' => Service::where('slug', '=', 'felgi')->first(),
      
      'price' => 10,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    // ODKURZANIE

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'mikro')->first(),
      'service_id' => Service::where('slug', '=', 'odkurzanie')->first(),
      
      'price' => null,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'mały')->first(),
      'service_id' => Service::where('slug', '=', 'odkurzanie')->first(),
      
      'price' => null,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'średni')->first(),
      'service_id' => Service::where('slug', '=', 'odkurzanie')->first(),
      
      'price' => null,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'duży')->first(),
      'service_id' => Service::where('slug', '=', 'odkurzanie')->first(),
      
      'price' => null,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'minivan / pickup')->first(),
      'service_id' => Service::where('slug', '=', 'odkurzanie')->first(),
      
      'price' => null,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'bus / kamper (do 3,5 ton)')->first(),
      'service_id' => Service::where('slug', '=', 'odkurzanie')->first(),
      
      'price' => null,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    // SZYBY

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'mikro')->first(),
      'service_id' => Service::where('slug', '=', 'szyby')->first(),
      
      'price' => null,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'mały')->first(),
      'service_id' => Service::where('slug', '=', 'szyby')->first(),
      
      'price' => null,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'średni')->first(),
      'service_id' => Service::where('slug', '=', 'szyby')->first(),
      
      'price' => null,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'duży')->first(),
      'service_id' => Service::where('slug', '=', 'szyby')->first(),
      
      'price' => null,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'minivan / pickup')->first(),
      'service_id' => Service::where('slug', '=', 'szyby')->first(),
      
      'price' => null,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'bus / kamper (do 3,5 ton)')->first(),
      'service_id' => Service::where('slug', '=', 'szyby')->first(),
      
      'price' => null,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    // PLASTIKI

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'mikro')->first(),
      'service_id' => Service::where('slug', '=', 'plastiki')->first(),
      
      'price' => null,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'mały')->first(),
      'service_id' => Service::where('slug', '=', 'plastiki')->first(),
      
      'price' => null,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'średni')->first(),
      'service_id' => Service::where('slug', '=', 'plastiki')->first(),
      
      'price' => null,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'duży')->first(),
      'service_id' => Service::where('slug', '=', 'plastiki')->first(),
      
      'price' => null,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'minivan / pickup')->first(),
      'service_id' => Service::where('slug', '=', 'plastiki')->first(),
      
      'price' => null,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'bus / kamper (do 3,5 ton)')->first(),
      'service_id' => Service::where('slug', '=', 'plastiki')->first(),
      
      'price' => null,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    // PRANIE

    DB::table('prices')->insert([
      'vehicle_size_id' => null,
      'service_id' => Service::where('slug', '=', 'pranie')->first(),
      
      'price' => 250,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    // OPONY

    DB::table('prices')->insert([
      'vehicle_size_id' => null,
      'service_id' => Service::where('slug', '=', 'opony')->first(),
      
      'price' => 10,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    // PLASTIKI ZEWNETRZNE

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'mikro')->first(),
      'service_id' => Service::where('slug', '=', 'plastiki_zewnetrzne')->first(),
      
      'price' => null,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'mały')->first(),
      'service_id' => Service::where('slug', '=', 'plastiki_zewnetrzne')->first(),
      
      'price' => null,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'średni')->first(),
      'service_id' => Service::where('slug', '=', 'plastiki_zewnetrzne')->first(),
      
      'price' => null,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'duży')->first(),
      'service_id' => Service::where('slug', '=', 'plastiki_zewnetrzne')->first(),
      
      'price' => null,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'minivan / pickup')->first(),
      'service_id' => Service::where('slug', '=', 'plastiki_zewnetrzne')->first(),
      
      'price' => null,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'bus / kamper (do 3,5 ton)')->first(),
      'service_id' => Service::where('slug', '=', 'plastiki_zewnetrzne')->first(),
      
      'price' => null,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    // TWARDY WOSK

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'mikro')->first(),
      'service_id' => Service::where('slug', '=', 'twardy_wosk')->first(),
      
      'price' => null,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'mały')->first(),
      'service_id' => Service::where('slug', '=', 'twardy_wosk')->first(),
      
      'price' => null,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'średni')->first(),
      'service_id' => Service::where('slug', '=', 'twardy_wosk')->first(),
      
      'price' => null,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'duży')->first(),
      'service_id' => Service::where('slug', '=', 'twardy_wosk')->first(),
      
      'price' => null,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'minivan / pickup')->first(),
      'service_id' => Service::where('slug', '=', 'twardy_wosk')->first(),
      
      'price' => null,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'bus / kamper (do 3,5 ton)')->first(),
      'service_id' => Service::where('slug', '=', 'twardy_wosk')->first(),
      
      'price' => null,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    // POLEROWANIE

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'mikro')->first(),
      'service_id' => Service::where('slug', '=', 'polerowanie')->first(),
      
      'price' => null,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'mały')->first(),
      'service_id' => Service::where('slug', '=', 'polerowanie')->first(),
      
      'price' => null,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'średni')->first(),
      'service_id' => Service::where('slug', '=', 'polerowanie')->first(),
      
      'price' => null,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'duży')->first(),
      'service_id' => Service::where('slug', '=', 'polerowanie')->first(),
      
      'price' => null,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'minivan / pickup')->first(),
      'service_id' => Service::where('slug', '=', 'polerowanie')->first(),
      
      'price' => null,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    DB::table('prices')->insert([
      'vehicle_size_id' => VehicleSize::where('description', '=', 'bus / kamper (do 3,5 ton)')->first(),
      'service_id' => Service::where('slug', '=', 'polerowanie')->first(),
      
      'price' => null,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    // NAKLEJKI

    DB::table('prices')->insert([
      'vehicle_size_id' => null,
      'service_id' => Service::where('slug', '=', 'naklejki')->first(),
      
      'price' => null,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    // IMPREGNACJA SKOR

    DB::table('prices')->insert([
      'vehicle_size_id' => null,
      'service_id' => Service::where('slug', '=', 'impregnacja_skor')->first(),
      
      'price' => 100,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    // IMPREGNACJA SKOR

    DB::table('prices')->insert([
      'vehicle_size_id' => null,
      'service_id' => Service::where('slug', '=', 'impregnacja_skor')->first(),
      
      'price' => 100,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    // IMPREGNACJA SKOR

    DB::table('prices')->insert([
      'vehicle_size_id' => null,
      'service_id' => Service::where('slug', '=', 'impregnacja_skor')->first(),
      
      'price' => 100,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

    // ZAPACH

    DB::table('prices')->insert([
      'vehicle_size_id' => null,
      'service_id' => Service::where('slug', '=', 'zapach')->first(),
      
      'price' => null,
      'price_low' => null,
      'price_high' => null,
      'price_tag' => null,
      
      'time' => null,
      'time_low' => null,
      'time_high' => null,
      'time_tag' => null,

    ]);

  }
}
