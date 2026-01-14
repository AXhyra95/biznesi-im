<?php
namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class ParametratSeeder extends Seeder
{
    public function run(){

        // Shtojme gjendjet e fatures.
        DB::table('faturat_gjendje')->insert([
            [
                'id' => '1',
                'gjendje' => 'Pa paguar',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'id' => '2',
                'gjendje' => 'Pjeserisht',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'id' => '3',
                'gjendje' => 'Paguar',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'id' => '4',
                'gjendje' => 'Anuluar',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'id' => '5',
                'gjendje' => 'Fshire',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ]);

        // Kur bejme hyrje ose dalje nga magazina, pa fatura.
        DB::table('tipi_hyrje_dalje')->insert([
            [
                'id' => '1',
                'tipi' => 'Hyrje',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'id' => '2',
                'tipi' => 'Dalje',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ]);

        // Tipet e artikullit.
        DB::table('tipi_artikullit')->insert([
            [
                'id' => '1',
                'emri' => 'Produkt',
                'kodi' => 'produkt'
            ],
            [
                'id' => '2',
                'emri' => 'Recete',
                'kodi' => 'recete'
            ],
            [
                'id' => '3',
                'emri' => 'Sherbim',
                'kodi' => 'sherbim'
            ],
            [
                'id' => '4',
                'emri' => 'Investim',
                'kodi' => 'investim'
            ]
        ]);

        // Shtim fiktiv i konfigurimeve.
        DB::table('para_konfigurimet')->insert([
            [
                'id' => '1',
                'tipi' => 'logo_fature',
                'vlera' => '',
                'id_admin' => '1',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'id' => '2',
                'tipi' => 'subjekti_tregtar',
                'vlera' => '',
                'id_admin' => '1',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'id' => '3',
                'tipi' => 'nuis',
                'vlera' => '',
                'id_admin' => '1',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'id' => '4',
                'tipi' => 'telefon',
                'vlera' => '',
                'id_admin' => '1',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'id' => '5',
                'tipi' => 'email',
                'vlera' => '',
                'id_admin' => '1',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'id' => '6',
                'tipi' => 'adresa',
                'vlera' => '',
                'id_admin' => '1',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ]);

        // Gjendja e dhomave.
        DB::table('gjendja_dhomes')->insert([
            [
                'id' => '1',
                'gjendja' => 'E pastruar',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'id' => '2',
                'gjendja' => 'E pa pastruar',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'id' => '3',
                'gjendja' => 'Duke pastruar',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ]);

        // Statuset e rezervimit.
        DB::table('status_rezervimi')->insert([
            [
                'id' => '1',
                'statusi' => 'konfirmuar'
            ],
            [
                'id' => '2',
                'statusi' => 'larguarpapaguar'
            ],
            [
                'id' => '3',
                'statusi' => 'anulluar'
            ],
            [
                'id' => '4',
                'statusi' => 'nedhome'
            ],
            [
                'id' => '5',
                'statusi' => 'delngadhoma'
            ],
            [
                'id' => '6',
                'statusi' => 'nepritje'
            ],
            [
                'id' => '7',
                'statusi' => 'listeezeze'
            ]
        ]);
    }
}