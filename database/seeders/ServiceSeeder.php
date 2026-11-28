<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB;

class ServiceSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    DB::table('services')->insert([
      'slug' => 'zewnetrzne',
      'category_id' => 1, // mycie zewnetrzne
      'name' => 'mycie zewnętrzne',
      'description' => '+ (na życzenie, w cenie) hydrowosk\r\n+ (na życzenie, w cenie) czyszczenie przednich dywaników',
      'sort_order' => 10,
      'is_featured' => false
    ]);

    DB::table('services')->insert([
      'slug' => 'podwozie',
      'category_id' => 1, // mycie zewnetrzne
      'name' => 'mycie podwozia',
      'description' => 'mycie podwozia przy pomocy myjki ciśnieniowej podłogowej, usuwanie soli z podwozia po zimie',
      'sort_order' => 20,
      'is_featured' => true
    ]);

    DB::table('services')->insert([
      'slug' => 'felgi',
      'category_id' => 1, // mycie zewnetrzne
      'name' => 'felgi: czyszczenie felg kwaśnym preparatem',
      'description' => 'usuwanie trudnych zabrudzeń z felg, przykładowo od pyłu hamulcowego',
      'sort_order' => 30,
      'is_featured' => false
    ]);

    DB::table('services')->insert([
      'slug' => 'odkurzanie',
      'category_id' => 2, // mycie wewnętrzne
      'name' => 'odkurzanie wewnątrz',
      'description' => 'dmuchanie szczelin powietrzem pod ciśnieniem, czyszczenie dywaników (mycie gumowych dywaników) oraz maty z bagażnika, odkurzanie foteli oraz podłogi',
      'sort_order' => 10,
      'is_featured' => false
    ]);

    DB::table('services')->insert([
      'slug' => 'szyby',
      'category_id' => 2, // mycie wewnętrzne
      'name' => 'mycie szyb',
      'description' => 'mycie szyb od wewnątrz oraz usuwanie zacieków z zewnątrz, obejmuje także lusterka zewnętrzne i wewnętrzne',
      'sort_order' => 20,
      'is_featured' => false
    ]);

    DB::table('services')->insert([
      'slug' => 'plastiki',
      'category_id' => 2, // mycie wewnętrzne
      'name' => 'mycie plastików wewnętrznych',
      'description' => 'ścieranie kurzy oraz zabrudzeń od butów i tłustych plam z powierzchni plastikowych (deska rozdzielcza, drzwi samochodu, klapa bagażnika i inne)',
      'sort_order' => 30,
      'is_featured' => false
    ]);

    DB::table('services')->insert([
      'slug' => 'pranie',
      'category_id' => 2, // mycie wewnętrzne
      'name' => 'pranie foteli materiałowych',
      'description' => 'bezpośrednia aplikacja chemii, szorowanie ciężkich zabrudzeń, mycie ciśnieniowe, płukanie oraz wyciąganie wody i suszenie',
      'sort_order' => 40,
      'is_featured' => false
    ]);

    DB::table('services')->insert([
      'slug' => 'opony',
      'category_id' => 3, // kosmetyka zewnętrzna
      'name' => 'impregnacja opon',
      'description' => 'opony impregnowane są preparatem natłuszczająco-nabłyszczającym',
      'sort_order' => 10,
      'is_featured' => false
    ]);

    DB::table('services')->insert([
      'slug' => 'plastiki_zewnetrzne',
      'category_id' => 3, // kosmetyka zewnętrzna
      'name' => 'impregnacja plastików zewnętrznych',
      'description' => 'ciemnoszare/czarne elementy plastikowe (przykładowo: niepolakierowane części zderzaka) impregnowane są preparatem natłuszczająco-nabłyszczającym',
      'sort_order' => 20,
      'is_featured' => false
    ]);

    DB::table('services')->insert([
      'slug' => 'twardy_wosk',
      'category_id' => 3, // kosmetyka zewnętrzna
      'name' => 'twardy wosk: nakładanie twardego wosku na lakier',
      'description' => 'powłoka konserwująca lakier, zabezpiecza na czas ok. 6 miesięcy',
      'sort_order' => 30,
      'is_featured' => false
    ]);

    DB::table('services')->insert([
      'slug' => 'polerowanie',
      'category_id' => 3, // kosmetyka zewnętrzna
      'name' => 'polerowanie lakieru',
      'description' => 'usuwanie niedoskonałości lakieru wynikającego z uszkodzeń mechanicznych lub organicznych (od owadów, od żywicy) oraz wypełnianie głębokich zarysowań',
      'sort_order' => 40,
      'is_featured' => true
    ]);

    DB::table('services')->insert([
      'slug' => 'impregnacja_skor',
      'category_id' => 4, // kosmetyka wewnętrzna
      'name' => 'impregnacja skór',
      'description' => 'umycie z zabrudzeń oraz aplikowanie preparatu konserwacyjnego na elementy skórzane siedzeń oraz drzwi od wewnątrz',
      'sort_order' => 10,
      'is_featured' => false
    ]);

    DB::table('services')->insert([
      'slug' => 'zapach',
      'category_id' => 4, // kosmetyka wewnętrzna
      'name' => 'perfumowanie kabiny',
      'description' => 'aplikowanie preparatu zapachowego na podłogę lub dywaniki materiałowe przy siedzeniach',
      'sort_order' => 20,
      'is_featured' => false
    ]);
  }
}
