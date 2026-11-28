<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB;

class BusinessSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    DB::table('businesses')->insert([
      'slug' => 'rondo',
      'name' => 'RONDO auto myjnia',
      'slogan' => 'motory, osobówki, kompery i busy',
      'email' => 'pawel.malicki@onet.eu',
      'phone' => '502073395',
      'street' => 'juraszów',
      'number' => '22',
      'city' => 'poznań',
      'postal_code' => '60-479',
      'latitude' => 52.4407128,
      'longitude' => 16.9017688
    ]);
  }
}
