<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB;

use App\Models\Package;
use App\Models\Service;

class PackageServiceSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    // MYCIE WEWNETRZNE

    DB::table('packages_services')->insert([

      'package_id' => Package::where('slug', '=', 'srodek')->first()->id,
      'service_id' => Service::where('slug', '=', 'odkurzanie')->first()->id

    ]);

    DB::table('packages_services')->insert([

      'package_id' => Package::where('slug', '=', 'srodek')->first()->id,
      'service_id' => Service::where('slug', '=', 'szyby')->first()->id

    ]);

    DB::table('packages_services')->insert([

      'package_id' => Package::where('slug', '=', 'srodek')->first()->id,
      'service_id' => Service::where('slug', '=', 'plastiki')->first()->id

    ]);

    // KOMPLET

    // dziedziczy z: mycie wewnetrzne

    DB::table('packages_services')->insert([

      'package_id' => Package::where('slug', '=', 'komplet')->first()->id,
      'service_id' => Service::where('slug', '=', 'zewnetrzne')->first()->id

    ]);

    // PRZYGOTOWYWANIE AUTA DO SPRZEDAZY

    // brak: uslug stalych
    // dziedziczy z: kompleksowego
  }
}
