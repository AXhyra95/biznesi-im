<?php

namespace App\Http\Controllers\Parametrat;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Helper\Helper;
use Exception;
use File;

class Konfigurimet extends Controller
{
    
    // Rikthen nje view per te listuar konfigurimet
    public function konfigurimet() {

        try {

            $konfigurimet = DB::table('para_konfigurimet')
                ->orderBy('id', 'asc')
                ->where('id_admin', Helper::getIdAdmin())
                ->get();

            // if (PHP_OS_FAMILY === 'Windows') {
            //     exec('wmic printer list brief', $printerDevice);
            // } else {
            //     exec('lpstat -p', $printerDevice);
            // }
            
            // $printerat = [];
            // $x = 0;
            // foreach ($printerDevice as $key => $printer) {
            //     if ($key > 0) {
            //         $printerArray = explode(' ', $printer);
            //         if (isset($printerArray[10])) {
            //             $printerat[$x] = $printerArray[10];
            //             $x ++;
            //         }
            //     }
            // }

            return view('parametrat.konfigurimet', compact('konfigurimet'));
            
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Perditeso konfigurimet
    public function perditesoConfig(Request $request) {
        
        $request->validate([
            'subjekti_tregtar' => 'required',
            'nuis' => 'required',
            'telefon' => 'required',
            'email' => 'required',
            'adresa' => 'required'
        ]);

        try {
                    
            DB::beginTransaction();
            if($request->fotografia != null) {
                $image = $request->fotografia;
                $image = str_replace('data:image/png;base64,', '', $image);
                $image = str_replace(' ', '+', $image);
                $imageName = 'logo-photo-' . time() .'.'.'png';
                File::put(public_path(). '/img/konfigurime/' . $imageName, base64_decode($image));

                $fotojaVjeter = DB::table('para_konfigurimet')
                    ->where([
                        ['id_admin', '=', Helper::getIdAdmin()],
                        ['tipi', '=', 'logo_fature']
                    ])
                    ->value('vlera');

                File::delete(public_path(). '/img/konfigurime/'.$fotojaVjeter);

                DB::table('para_konfigurimet')
                    ->where([
                        ['id_admin', '=', Helper::getIdAdmin()],
                        ['tipi', '=', 'logo_fature']
                    ])
                    ->update([
                        'vlera' => $imageName,
                    ]
                );
            }

            DB::table('para_konfigurimet')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['tipi', '=', 'subjekti_tregtar']
                ])
                ->update([
                    'vlera' => $request->subjekti_tregtar,
                ]);

            DB::table('para_konfigurimet')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['tipi', '=', 'nuis']
                ])
                ->update([
                    'vlera' => $request->nuis,
                ]);

            DB::table('para_konfigurimet')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['tipi', '=', 'telefon']
                ])
                ->update([
                    'vlera' => $request->telefon,
                ]);

            DB::table('para_konfigurimet')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['tipi', '=', 'email']
                ])
                ->update([
                    'vlera' => $request->email,
                ]);

            DB::table('para_konfigurimet')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['tipi', '=', 'adresa']
                ])
                ->update([
                    'vlera' => $request->adresa,
                ]);

            DB::table('para_konfigurimet')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['tipi', '=', 'sasia_konvertuese']
                ])
                ->update([
                    'vlera' => $request->sasia_konvertuese ? true : false,
                ]);

            // $kaPrinter = DB::table('para_konfigurimet')
            //     ->where([
            //         ['id_admin', '=', Helper::getIdAdmin()],
            //         ['tipi', '=', 'emri_printerit']
            //     ])
            //     ->first();
            // if ($kaPrinter) {
            //     DB::table('para_konfigurimet')
            //     ->where([
            //         ['id_admin', '=', Helper::getIdAdmin()],
            //         ['tipi', '=', 'emri_printerit']
            //     ])
            //     ->update([
            //         'vlera' => $request->emri_printerit,
            //     ]);
            // } else {
            //     DB::table('para_konfigurimet')->insert([
            //         'id_admin' => Helper::getIdAdmin(),
            //         'tipi' => 'emri_printerit',
            //         'vlera' => $request->emri_printerit
            //     ]);
            // }

            DB::commit();
            return back()->with('mesazh', __('perkthime.sukseskonfig'));
        } catch(Exception $e) {
            DB::rollback();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }
    
}
