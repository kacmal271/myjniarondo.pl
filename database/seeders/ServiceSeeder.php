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
      'description' => '+ (na życzenie, w cenie) hydrowosk<br />+ (na życzenie, w cenie) czyszczenie przednich dywaników',
      'sort_order' => 10,
      'is_featured' => false
    ]);

    DB::table('services')->insert([
      'slug' => 'podwozie',
      'category_id' => 1, // mycie zewnetrzne
      'name' => 'mycie podwozia',
      'description' => 'Mycie podwozia przy pomocy myjki ciśnieniowej podłogowej, usuwanie soli z podwozia po zimie.',
      'sort_order' => 20,
      'is_featured' => true
    ]);

    DB::table('services')->insert([
      'slug' => 'felgi',
      'category_id' => 1, // mycie zewnetrzne
      'name' => 'felgi: czyszczenie felg kwaśnym preparatem',
      'description' => 'Usuwanie trudnych zabrudzeń z felg, przykładowo od pyłu hamulcowego.',
      'sort_order' => 30,
      'is_featured' => false
    ]);

    DB::table('services')->insert([
      'slug' => 'odkurzanie',
      'category_id' => 2, // mycie wewnętrzne
      'name' => 'odkurzanie wewnątrz',
      'description' => 'Dmuchanie szczelin powietrzem pod ciśnieniem, czyszczenie dywaników (mycie gumowych dywaników) oraz maty z bagażnika, odkurzanie foteli oraz podłogi.',
      'sort_order' => 10,
      'is_featured' => false
    ]);

    DB::table('services')->insert([
      'slug' => 'szyby',
      'category_id' => 2, // mycie wewnętrzne
      'name' => 'mycie szyb',
      'description' => 'Mycie szyb od wewnątrz oraz usuwanie zacieków z zewnątrz, obejmuje także lusterka zewnętrzne i wewnętrzne.',
      'sort_order' => 20,
      'is_featured' => false
    ]);

    DB::table('services')->insert([
      'slug' => 'plastiki',
      'category_id' => 2, // mycie wewnętrzne
      'name' => 'mycie plastików wewnętrznych',
      'description' => 'Ścieranie kurzu oraz zabrudzeń od butów i tłustych plam z powierzchni plastikowych (deska rozdzielcza, drzwi samochodu, klapa bagażnika i inne).',
      'sort_order' => 30,
      'is_featured' => false
    ]);

    DB::table('services')->insert([
      'slug' => 'pranie',
      'category_id' => 2, // mycie wewnętrzne
      'name' => 'pranie foteli materiałowych',
      'description' => 'Bezpośrednia aplikacja chemii, szorowanie ciężkich zabrudzeń, mycie wodą pod ciśnieniem, płukanie oraz wyciąganie wody i suszenie na słońcu lub z użyciem ogrzewania.<br /><br /><b>Cena uwzględnia pranie 5 foteli: siedziska, oparcia, zagłówki, boki i tyły.</b> Zwracamy szczególną uwagę na usuwanie nieestetycznych plam.',
      'sort_order' => 40,
      'is_featured' => false
    ]);

    DB::table('services')->insert([
      'slug' => 'opony',
      'category_id' => 3, // kosmetyka zewnętrzna
      'name' => 'impregnacja opon',
      'description' => 'Opony impregnowane są preparatem natłuszczająco-nabłyszczającym.',
      'sort_order' => 10,
      'is_featured' => false
    ]);

    DB::table('services')->insert([
      'slug' => 'plastiki_zewnetrzne',
      'category_id' => 3, // kosmetyka zewnętrzna
      'name' => 'impregnacja plastików zewnętrznych',
      'description' => 'Ciemnoszare/czarne elementy plastikowe (przykładowo: niepolakierowane części zderzaka) impregnowane są preparatem natłuszczająco-nabłyszczającym.',
      'sort_order' => 20,
      'is_featured' => false
    ]);

    DB::table('services')->insert([
      'slug' => 'twardy_wosk',
      'category_id' => 3, // kosmetyka zewnętrzna
      'name' => 'twardy wosk: nakładanie twardego wosku na lakier',
      'description' => 'Powłoka konserwująca lakier, zabezpiecza na czas ok. 6 miesięcy.<br /><br /><b>Konserwacja twardym woskiem dotyczy całej powierzchni lakieru. Oferujemy także aplikację wybiórczą.</b>',
      'sort_order' => 30,
      'is_featured' => false
    ]);

    DB::table('services')->insert([
      'slug' => 'polerowanie',
      'category_id' => 3, // kosmetyka zewnętrzna
      'name' => 'polerowanie lakieru',
      'description' => 'Usuwanie niedoskonałości lakieru wynikającego z uszkodzeń mechanicznych lub organicznych (od owadów, od żywicy) oraz wypełnianie głębokich zarysowań.<br /><br /><b>Polerowanie dotyczy całej powierzchni lakieru. Oferujemy także polerowanie miejscowe, wybiórcze (przykładowo: małe zarysowanie na klapie bagażnika).</b>',
      'sort_order' => 40,
      'is_featured' => true
    ]);

    DB::table('services')->insert([
      'slug' => 'naklejki',
      'category_id' => 3, // kosmetyka zewnętrzna
      'name' => 'usuwanie naklejek',
      'description' => 'Usuwanie naklejek mało- oraz wielkopowierzchniowych, zmywanie pozostałości kleju oraz polerowanie śladów po naklejkach na lakierze.<br /><br /><b>Cena uzależniona jest również od rodzaju użytego kleju.</b>',
      'sort_order' => 50,
      'is_featured' => true
    ]);

    DB::table('services')->insert([
      'slug' => 'impregnacja_skor',
      'category_id' => 4, // kosmetyka wewnętrzna
      'name' => 'impregnacja skór',
      'description' => 'Umycie z zabrudzeń oraz aplikowanie preparatu konserwacyjnego na elementy skórzane siedzeń oraz drzwi od wewnątrz.<br /><br /><b>Podana cena dotyczy konserwacji 5 stanowisk z siedzeniami.</b>',
      'sort_order' => 10,
      'is_featured' => false
    ]);

    DB::table('services')->insert([
      'slug' => 'zapach',
      'category_id' => 4, // kosmetyka wewnętrzna
      'name' => 'perfumowanie kabiny',
      'description' => 'Aplikowanie preparatu zapachowego na podłogę lub dywaniki materiałowe przy siedzeniach.',
      'sort_order' => 20,
      'is_featured' => false
    ]);
  }
}
