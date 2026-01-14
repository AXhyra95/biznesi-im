<?php

namespace App\Http\Controllers\Klientet;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use App\Helper\Helper;
use App\Models\Klienti\FatureDalese;
use App\Models\User;

use App\SherbimiFiskal\Faturat;
use App\Printeri\PrintoFature;

use Exception;
use DataTables;

class ShitjeShpejte extends Controller
{

    // Rikthen nje view per te gjeneruar formen e shitjes se shpejte.
    public function krijoShitjeShpejte() {

        try {

            if (Helper::isAdmin()) {
                $dyqanet = DB::table('dyqanet')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['delete', '=', false]
                ])
                ->get();
            } else {
                $dyqanet = DB::table('dyqanet')
                ->join('punonjes_dyqane', 'punonjes_dyqane.id_dyqani', '=', 'dyqanet.id')
                ->where([
                    ['dyqanet.id_admin', '=', Helper::getIdAdmin()],
                    ['punonjes_dyqane.id_punonjesi', '=', Auth::id()],
                    ['dyqanet.delete', '=', false]
                ])
                ->select('dyqanet.*')
                ->get();
            }

            $monedha = DB::table('para_monedhat')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['delete', '=', false]
                ])
                ->get();

            $gjendja = DB::table('faturat_gjendje')
                ->where('delete', '=', false)
                ->get();

            $menyra_pageses = DB::table('para_tip_pagese')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['delete', '=', false]
                ])
                ->get();
            
            $kategorite = DB::table('artikujt_kategori')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['delete', '=', false]
                ])
                ->get();

            return view('klientet.shitje_shpejte', compact('kategorite', 'dyqanet', 'monedha', 'gjendja', 'menyra_pageses'));
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Merr artikujt per ti shfaqur tek shitja e shpejt.
    function merrArtikujt($idDyqani, $idKategorie) {

        try {

            if ($idKategorie == 0) {
                return DataTables::of(
                    DB::table('artikujt')
                    ->join('artikuj_dyqane', 'artikuj_dyqane.id_artikulli', '=', 'artikujt.id')
                    ->join('artikuj_njesi_matese as njesia_matese_shitje', 'njesia_matese_shitje.id', '=', 'artikujt.id_njesi_matese_shitje')
                    ->join('artikuj_njesi_matese as njesia_matese_furnizim', 'njesia_matese_furnizim.id', '=', 'artikujt.id_njesi_matese_furnizim')
                    ->join('para_tvsh', 'para_tvsh.id', '=', 'artikujt.id_tvsh')
                    ->join('para_monedhat', 'para_monedhat.id', '=', 'artikujt.id_monedha')
                    ->leftJoin('artikujt_kategori', 'artikujt_kategori.id', '=', 'artikujt.id_kategorie')
                    ->where([
                        ['artikujt.id_admin', '=', Helper::getIdAdmin()],
                        ['artikuj_dyqane.id_dyqani', '=', $idDyqani],
                        ['artikujt.delete', '=', false]
                    ])
                    ->leftJoinSub(
                        DB::table('artikuj_hyrje_dalje')
                            ->where('id_dyqani', '=', $idDyqani)
                            ->where('id_tipi', 1)
                            ->where('delete', false)
                            ->select('id_artikull', DB::raw('sum(sasia) as sasiaHyrje'))
                            ->groupBy('id_artikull'),
                            'sasiaHyrje', function ($join) {
                                $join->on('artikujt.id', '=', 'sasiaHyrje.id_artikull');
                            }
                    )
                    ->leftJoinSub(
                        DB::table('artikuj_hyrje_dalje')
                            ->where('id_dyqani', '=', $idDyqani)
                            ->where('id_tipi', 2)
                            ->where('delete', false)
                            ->select('id_artikull', DB::raw('sum(sasia) as sasiaDalje'))
                            ->groupBy('id_artikull'),
                            'sasiaDalje', function ($join) {
                                $join->on('artikujt.id', '=', 'sasiaDalje.id_artikull');
                            }
                    )
                    ->leftJoinSub(
                        DB::table('faturat_dalese_artikuj')
                            ->where('id_dyqani', '=', $idDyqani)
                            ->where('delete', false)
                            ->select('id_artikulli', DB::raw('sum(sasia) as sasiaShitje'))
                            ->groupBy('id_artikulli'),
                            'sasiaShitje', function ($join) {
                                $join->on('artikujt.id', '=', 'sasiaShitje.id_artikulli');
                            }
                    )
                    ->leftJoinSub(
                        DB::table('faturat_hyrse_artikuj')
                            ->where('id_dyqani', '=', $idDyqani)
                            ->where('delete', false)
                            ->select('id_artikulli', DB::raw('sum(sasia) as sasiaBlerje'))
                            ->groupBy('id_artikulli'),
                            'sasiaBlerje', function ($join) {
                                $join->on('artikujt.id', '=', 'sasiaBlerje.id_artikulli');
                            }
                    )
                    ->select(
                        'artikujt.id',
                        'artikujt.barkodi',
                        'artikujt.artikulli',
                        'artikujt.id_monedha',
                        'para_tvsh.vlera as vleratvsh',
                        'para_monedhat.kodi',
                        'para_monedhat.kursi_kembimit',
                        'artikujt.cmimi_ref_dalje',
                        'artikujt.cmimi_ref_hyrje',
                        'artikujt.maredhenja',
                        'njesia_matese_shitje.simboli as simboli',
                        'njesia_matese_furnizim.simboli as simboli_furnizim',
                        'sasiaHyrje.sasiaHyrje',
                        'sasiaDalje.sasiaDalje',
                        'sasiaShitje.sasiaShitje',
                        'sasiaBlerje.sasiaBlerje'
                    )
                )
                ->addColumn('sasiaGjendje', function($row) {
                    $sasiaHyrje = 0;
                    if ($row->sasiaHyrje == null) {
                        $sasiaHyrje = 0;
                    } else {
                        $sasiaHyrje = $row->sasiaHyrje;
                    }
                    $sasiaDalje = 0;
                    if ($row->sasiaDalje == null) {
                        $sasiaDalje = 0;
                    } else {
                        $sasiaDalje = $row->sasiaDalje;
                    }
                    $sasiaShitje = 0;
                    if ($row->sasiaShitje == null) {
                        $sasiaShitje = 0;
                    } else {
                        $sasiaShitje = $row->sasiaShitje;
                    }
                    $sasiaBlerje = 0;
                    if ($row->sasiaBlerje == null) {
                        $sasiaBlerje = 0;
                    } else {
                        $sasiaBlerje = $row->sasiaBlerje;
                    }
                    $sasiaGjendje = $sasiaHyrje + $sasiaBlerje - $sasiaDalje - $sasiaShitje;
                    return $sasiaGjendje;
                })
                ->rawColumns(['sasiaGjendje'])
                ->toJson();
            } else {
                return DataTables::of(
                    DB::table('artikujt')
                    ->join('artikuj_dyqane', 'artikuj_dyqane.id_artikulli', '=', 'artikujt.id')
                    ->join('para_tvsh', 'para_tvsh.id', '=', 'artikujt.id_tvsh')
                    ->join('para_monedhat', 'para_monedhat.id', '=', 'artikujt.id_monedha')
                    ->join('artikuj_njesi_matese', 'artikuj_njesi_matese.id', '=', 'artikujt.id_njesi_matese_shitje')
                    ->leftJoin('artikujt_kategori', 'artikujt_kategori.id', '=', 'artikujt.id_kategorie')
                    ->where([
                        ['artikujt.id_admin', '=', Helper::getIdAdmin()],
                        ['artikuj_dyqane.id_dyqani', '=', $idDyqani],
                        ['artikujt.id_kategorie', '=', $idKategorie],
                        ['artikujt.delete', '=', false]
                    ])
                    ->leftJoinSub(
                        DB::table('artikuj_hyrje_dalje')
                            ->where('id_dyqani', '=', $idDyqani)
                            ->where('id_tipi', 1)
                            ->where('delete', false)
                            ->select('id_artikull', DB::raw('sum(sasia) as sasiaHyrje'))
                            ->groupBy('id_artikull'),
                            'sasiaHyrje', function ($join) {
                                $join->on('artikujt.id', '=', 'sasiaHyrje.id_artikull');
                            }
                    )
                    ->leftJoinSub(
                        DB::table('artikuj_hyrje_dalje')
                            ->where('id_dyqani', '=', $idDyqani)
                            ->where('id_tipi', 2)
                            ->where('delete', false)
                            ->select('id_artikull', DB::raw('sum(sasia) as sasiaDalje'))
                            ->groupBy('id_artikull'),
                            'sasiaDalje', function ($join) {
                                $join->on('artikujt.id', '=', 'sasiaDalje.id_artikull');
                            }
                    )
                    ->leftJoinSub(
                        DB::table('faturat_dalese_artikuj')
                            ->where('id_dyqani', '=', $idDyqani)
                            ->where('delete', false)
                            ->select('id_artikulli', DB::raw('sum(sasia) as sasiaShitje'))
                            ->groupBy('id_artikulli'),
                            'sasiaShitje', function ($join) {
                                $join->on('artikujt.id', '=', 'sasiaShitje.id_artikulli');
                            }
                    )
                    ->leftJoinSub(
                        DB::table('faturat_hyrse_artikuj')
                            ->where('id_dyqani', '=', $idDyqani)
                            ->where('delete', false)
                            ->select('id_artikulli', DB::raw('sum(sasia) as sasiaBlerje'))
                            ->groupBy('id_artikulli'),
                            'sasiaBlerje', function ($join) {
                                $join->on('artikujt.id', '=', 'sasiaBlerje.id_artikulli');
                            }
                    )
                    ->select(
                        'artikujt.id',
                        'artikujt.barkodi',
                        'artikujt_kategori.kategoria',
                        'artikujt.artikulli',
                        'artikujt.pershkrimi',
                        'artikujt.id_monedha',
                        'para_tvsh.vlera as vleratvsh',
                        'para_monedhat.kodi',
                        'artikujt.cmimi_ref_dalje',
                        'artikuj_njesi_matese.simboli',
                        'sasiaHyrje.sasiaHyrje',
                        'sasiaDalje.sasiaDalje',
                        'sasiaShitje.sasiaShitje',
                        'sasiaBlerje.sasiaBlerje'
                    )
                )
                ->addColumn('sasiaGjendje', function($row) {
                    $sasiaHyrje = 0;
                    if ($row->sasiaHyrje == null) {
                        $sasiaHyrje = 0;
                    } else {
                        $sasiaHyrje = $row->sasiaHyrje;
                    }
                    $sasiaDalje = 0;
                    if ($row->sasiaDalje == null) {
                        $sasiaDalje = 0;
                    } else {
                        $sasiaDalje = $row->sasiaDalje;
                    }
                    $sasiaShitje = 0;
                    if ($row->sasiaShitje == null) {
                        $sasiaShitje = 0;
                    } else {
                        $sasiaShitje = $row->sasiaShitje;
                    }
                    $sasiaBlerje = 0;
                    if ($row->sasiaBlerje == null) {
                        $sasiaBlerje = 0;
                    } else {
                        $sasiaBlerje = $row->sasiaBlerje;
                    }
                    $sasiaGjendje = $sasiaHyrje + $sasiaBlerje - $sasiaDalje - $sasiaShitje;
                    return $sasiaGjendje;
                })
                ->rawColumns(['sasiaGjendje'])
                ->toJson();
            }
        } catch(Exception $e) {
            return [];
        }

    }

    // Shton nje fature ne sistem.
    function gjeneroShitjeEShpejte(Request $request) {

        $validated = $request->validate([
            "id_dyqani" => 'required',
            "id_monedhe" => 'required',
            "id_gjendje" => 'required',
            "id_artikulli.*" => 'required|min:1',
            "sasia.*" => 'required|min:1',
            "cmimi.*" => 'required|min:1',
            "cmimi_patvsh.*" => 'required|min:1',
            "zbritje.*" => 'required|min:1',
            "total_artikull.*" => 'required|min:1',
            "total_artikull_patvsh.*" => 'required|min:1',
            "nentotal" => 'required',
            "nentotal_patvsh" => 'required',
            "zbritja_ekstra" => 'required',
            "total" => 'required'
        ]);

        try {

            DB::beginTransaction();

            $nr_fature = DB::table('faturat_dalese')
            ->where('id_admin', '=', Helper::getIdAdmin())
            ->count();

            if ($request->eshte_fiskale == 'false') {

                $id = DB::table('faturat_dalese')->insertGetId([
                    'id_admin' => Helper::getIdAdmin(),
                    'id_punonjesi' => Auth::id(),
                    'id_klienti' => $request->id_klienti,
                    'id_dyqani' => $request->id_dyqani,
                    'id_gjendje' => $request->id_gjendje,
                    'id_monedhe' => $request->id_monedhe,
                    'id_tip_pagese' => $request->id_tip_pagese,
                    'data_fatures' => date('Y-m-d'),
                    'nentotal_patvsh' => $request->nentotal_patvsh,
                    'nentotal' => $request->nentotal,
                    'total' => $request->total,
                    'transporti' => 0,
                    'zbritja_ekstra' => $request->zbritja_ekstra,
                    'numer_fature' => ++ $nr_fature,
                    'shenime' => ""
                ]);

                foreach ($request->id_artikulli as $key => $value) {
                    DB::table('faturat_dalese_artikuj')->insert([
                        'id_admin' => Helper::getIdAdmin(),
                        'id_fature' => $id,
                        'id_dyqani' => $request->id_dyqani,
                        'id_artikulli' => $request->id_artikulli[$key],
                        'cmimi' => $request->cmimi[$key],
                        'cmimi_patvsh' => $request->cmimi_patvsh[$key],
                        'sasia' => $request->sasia[$key],
                        'sasia_konvertuese' => $request->sasia[$key],
                        'zbritje' => $request->zbritje[$key],
                        'total_artikull' => $request->total_artikull[$key],
                        'total_artikull_patvsh' => $request->total_artikull_patvsh[$key]
                    ]);
                }

                if ($request->id_gjendje == 3) {
                    DB::table('faturat_dalse_transaksione')->insert([
                        'id_admin' => Helper::getIdAdmin(),
                        'id_fature' => $id,
                        'id_punonjesi' => Auth::id(),
                        'id_tip_pagese' => $request->id_tip_pagese,
                        'vlera' => $request->total,
                        'data_pageses' => date('Y-m-d')
                    ]);
                }

                DB::commit();

                // $kaPrinter = DB::table('para_konfigurimet')
                // ->where([
                //     ['id_admin', '=', Helper::getIdAdmin()],
                //     ['tipi', '=', 'emri_printerit']
                // ])
                // ->first();
                // Nese ka printer te zgjedhur therrasim metoden e printimit
                // if ($kaPrinter) {
                //     // Therrasim metoden per te printuar faturen ne printer termik.
                //     $request['numer_fature'] = $nr_fature;
                //     $suksesPrinter = PrintoFature::printoPrinterTermikJoFiskal($request->all(), $kaPrinter);
                // }

                return back()->with('mesazh', __('perkthime.suksesmsshitjeshpejte'));

            } else {

                $user = User::find(Helper::getIdAdmin());
                $faturaFiskale = Faturat::organizoTeDhenat($request->all());
                $response = Http::retry(3, 100)->withToken($user->fiskal_token)->post($user->fiskal_url.'/invoices/generateinvoice', $faturaFiskale);
                $faturaFiskale = $response->json();
                $statusMesazh = "";
                if ($faturaFiskale['response']['status'] == 'error') {
                    if (isset($faturaFiskale['response']['result']['cisError']['faultString'])) {
                        $statusMesazh = $faturaFiskale['response']['result']['cisError']['faultString'];
                    }
                }
                $id = DB::table('faturat_dalese')->insertGetId([
                    'id_admin' => Helper::getIdAdmin(),
                    'id_punonjesi' => Auth::id(),
                    'id_klienti' => $request->id_klienti,
                    'id_dyqani' => $request->id_dyqani,
                    'id_gjendje' => $request->id_gjendje,
                    'id_tip_pagese' => $request->id_tip_pagese,
                    'id_monedhe' => $request->id_monedhe,
                    'data_fatures' => date('Y-m-d'),
                    'nentotal_patvsh' => $request->nentotal_patvsh,
                    'nentotal' => $request->nentotal,
                    'total' => $request->total,
                    'transporti' => 0,
                    'zbritja_ekstra' => $request->zbritja_ekstra,
                    'numer_fature' => ++$nr_fature,
                    'shenime' => "",
                    // Te dhenat fiskale.
                    'eshte_fiskale' => true,
                    'njesia_biznesit' => isset($faturaFiskale['response']['businessUnitCode']) ? $faturaFiskale['response']['businessUnitCode'] : null,
                    'kodi_operatorit' => isset($faturaFiskale['response']['operatorCode']) ? $faturaFiskale['response']['operatorCode'] : null,
                    'numer_fiskal' => isset($faturaFiskale['response']['invoiceNumber']) ? $faturaFiskale['response']['invoiceNumber'] : null,
                    'iic' => isset($faturaFiskale['response']['iic']) ? $faturaFiskale['response']['iic'] : null,
                    'fic' => isset($faturaFiskale['response']['fic']) ? $faturaFiskale['response']['fic'] : null,
                    'link_qrcode_fiskal' => isset($faturaFiskale['response']['link']) ? $faturaFiskale['response']['link'] : null,
                    'status_fiskal' => isset($faturaFiskale['response']['status']) ? $faturaFiskale['response']['status'] : null,
                    'status_mesazh' => $statusMesazh
                ]);

                foreach ($request->id_artikulli as $key => $value) {
                    DB::table('faturat_dalese_artikuj')->insert([
                        'id_admin' => Helper::getIdAdmin(),
                        'id_fature' => $id,
                        'id_dyqani' => $request->id_dyqani,
                        'id_artikulli' => $request->id_artikulli[$key],
                        'cmimi' => $request->cmimi[$key],
                        'cmimi_patvsh' => $request->cmimi_patvsh[$key],
                        'sasia' => $request->sasia[$key],
                        'sasia_konvertuese' => $request->sasia[$key],
                        'zbritje' => $request->zbritje[$key],
                        'total_artikull' => $request->total_artikull[$key],
                        'total_artikull_patvsh' => $request->total_artikull_patvsh[$key],
                    ]);
                }

                if ($request->id_gjendje == 3) {
                    DB::table('faturat_dalse_transaksione')->insert([
                        'id_admin' => Helper::getIdAdmin(),
                        'id_fature' => $id,
                        'id_punonjesi' => Auth::id(),
                        'id_tip_pagese' => $request->id_tip_pagese,
                        'vlera' => $request->total,
                        'data_pageses' => date('Y-m-d'),
                    ]);
                }

                // $kaPrinter = DB::table('para_konfigurimet')
                // ->where([
                //     ['id_admin', '=', Helper::getIdAdmin()],
                //     ['tipi', '=', 'emri_printerit']
                // ])
                // ->first();

                // // Nese ka printer te zgjedhur therrasim metoden e printimit
                // if ($kaPrinter) {
                //     $request['invoiceNumber'] = isset($faturaFiskale['response']['invoiceNumber']) ? $faturaFiskale['response']['invoiceNumber'] : null;
                //     $request['businessUnitCode'] = isset($faturaFiskale['response']['businessUnitCode']) ? $faturaFiskale['response']['businessUnitCode'] : null;
                //     $request['operatorCode'] = isset($faturaFiskale['response']['operatorCode']) ? $faturaFiskale['response']['operatorCode'] : null;
                //     $request['iic'] = $faturaFiskale['response']['iic'] ? $faturaFiskale['response']['iic'] : null;
                //     $request['fic'] = isset($faturaFiskale['response']['fic']) ? $faturaFiskale['response']['fic'] : null;
                //     $request['link'] = isset($faturaFiskale['response']['link']) ? $faturaFiskale['response']['link'] : null;

                //     // Therrasim metoden per te printuar faturen ne printer termik.
                //     $suksesPrinter = PrintoFature::printoPrinterTermikFiskal($request->all(), $kaPrinter);
                // }

                DB::commit();
                if ($faturaFiskale['response']['status'] == 'error') {
                    return back()->with('info', __('perkthime.faturanukufiskalizua'));
                } else {
                    return back()->with('mesazh', __('perkthime.faturaufiskalizua'));
                }
            }

        } catch (Exception $err) {            
            DB::rollBack();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }
}
