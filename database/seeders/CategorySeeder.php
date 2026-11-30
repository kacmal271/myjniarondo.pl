<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    DB::table('categories')->insert([
      'name' => 'mycie zewnętrzne',
      'sort_order' => 1
    ]);

    DB::table('categories')->insert([
      'name' => 'mycie wewnętrzne',
      'sort_order' => 2
    ]);

    DB::table('categories')->insert([
      'name' => 'kosmetyka zewnętrzna',
      'sort_order' => 3
    ]);

    DB::table('categories')->insert([
      'name' => 'kosmetyka wewnętrzna',
      'sort_order' => 4
    ]);
  }
}
