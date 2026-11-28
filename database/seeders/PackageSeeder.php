<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB;

class PackageSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    DB::table('packages')->insert([
      
      'id' => 1,
      'slug' => 'komplet',
      'package_id' => null,
      'name' => 'mycie kompleksowe',
      'description' => 'mycie zewnętrzne + odkurzanie wewnątrz + mycie plastików + mycie szyb',
      'sort_order' => 10,
      'is_featured' => true

    ]);

    DB::table('packages')->insert([
      
      'id' => 2,
      'slug' => 'na_sprzedaz',
      'package_id' => 1,
      'name' => 'przygotowywanie auta do sprzedaży',
      'description' => 'mycie kompleksowe wraz z innymi usługami dodatkowymi. Celem jest doprowadzenie pojazdu do stanu atrakcyjności sprzedażowej',
      'sort_order' => 20,
      'is_featured' => true

    ]);

    DB::table('packages')->insert([
      
      'id' => 3,
      'slug' => 'srodek',
      'package_id' => null,
      'name' => 'mycie wewnętrzne',
      'description' => 'odkurzanie wewnątrz + mycie plastików + mycie szyb',
      'sort_order' => 30,
      'is_featured' => false

    ]);
  }
}
