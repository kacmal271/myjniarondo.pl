<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MakeSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    DB::table('makes')->insert([
      'name' => 'škoda'
    ]);

    DB::table('makes')->insert([
      'name' => 'bmw'
    ]);

    DB::table('makes')->insert([
      'name' => 'vw'
    ]);

    DB::table('makes')->insert([
      'name' => 'smart'
    ]);

    DB::table('makes')->insert([
      'name' => 'citroën'
    ]);

    DB::table('makes')->insert([
      'name' => 'ford'
    ]);
  }
}
