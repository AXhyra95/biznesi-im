<?php

namespace App\Http\Controllers\Magazina;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Exception;
use Maatwebsite\Excel\Facades\Excel;
use App\LaravelExcel\MerrTeDhenatExcel;
use App\LaravelExcel\Magazina\ExportShembullRishikimMagazine;
use Yajra\DataTables\Facades\DataTables;
use App\Helper\Helper;
use Carbon\Carbon;
// Model.
use App\Models\Magazina\Artikulli;


class HyrjeDaljeArtikuj extends Controller
{

    // Shton sasine e artikullit ne magazine.
    function shtoSasi(Request $request) {

        $request->validate([
            'id_dyqani' => 'required|integer',
            'id_artikull' => 'required|integer',
            'sasia' => 'required|integer'
        ]);

        try {

            DB::table('artikuj_hyrje_dalje')->insert([
                'id_admin' => Helper::getIdAdmin(),
                'id_dyqani' => $request->id_dyqani,
                'id_artikull' => $request->id_artikull,
                'id_tipi' => 1,
                'sasia' => $request->sasia,
                'pershkrimi'=> $request->pershkrimi            
            ]);

            return redirect('/magazina/gjendjemagazine')->with('mesazh', __('perkthime.suksesmsgsasia'));
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Hiq sasine e artikullit ne magazine.
    function hiqSasi(Request $request) {

        $request->validate([
            'id_dyqani' => 'required|integer',
            'id_artikull' => 'required|integer',
            'sasia' => 'required|integer'
        ]);

        try {

            DB::table('artikuj_hyrje_dalje')->insert([
                'id_admin' => Helper::getIdAdmin(),
                'id_dyqani' => $request->id_dyqani,
                'id_artikull' => $request->id_artikull,
                'id_tipi' => 2,
                'sasia' => $request->sasia,
                'pershkrimi'=> $request->pershkrimi            
            ]);

            return redirect('/magazina/gjendjemagazine')->with('mesazh', __('perkthime.suksesmsghiqsasia'));
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Hap view per te shtuar hyrje ose dalje jo per nje artikull por per disa.
    function shtoHyrjeDaljeView() {
        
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

            $sasiaKonvertuese = DB::table('para_konfigurimet')
            ->where([
                ['id_admin', '=', Helper::getIdAdmin()],
                ['tipi', '=', 'sasia_konvertuese']
            ])
            ->value('vlera');

            return view('magazina.shto_hyrje_dalje', compact('dyqanet', 'sasiaKonvertuese'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Kryen shtimin e hyrje ose dalje jo per nje artikull por per disa.
    function shtoHyrjeDalje(Request $request) {

        $request->validate([
            'id_dyqani' => 'required|integer',
            'id_tipi' => 'required|integer',
            'id_artikull.*' => 'required|min:1',
            'sasia.*' => 'required|min:1',
            'sasia_konvertuese.*' => 'required|min:1'
        ]);

        try {

            DB::beginTransaction();

            foreach ($request->id_artikull as $key => $value) {
                DB::table('artikuj_hyrje_dalje')->insert([
                    'id_admin' => Helper::getIdAdmin(),
                    'id_dyqani' => $request->id_dyqani,
                    'id_tipi' => $request->id_tipi,
                    'id_artikull' => $request->id_artikull[$key],
                    'sasia' => $request->sasia[$key],
                    'pershkrimi'=> $request->pershkrimi[$key]
                ]);
            }

            DB::commit();
            return redirect('/magazina/gjendjemagazine')->with('mesazh', __('perkthime.suksesshtimhyrjedalje'));
        } catch (Exception $err) {
            DB::rollBack();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Hap view per te rishikuar magazinen jo per nje artikull por per disa.
    function rishikoMagazinenView() {
        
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

            $sasiaKonvertuese = DB::table('para_konfigurimet')
            ->where([
                ['id_admin', '=', Helper::getIdAdmin()],
                ['tipi', '=', 'sasia_konvertuese']
            ])
            ->value('vlera');

            return view('magazina.rishiko_magazinen', compact('dyqanet', 'sasiaKonvertuese'));
           
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Kryen shtimin e hyrje ose dalje jo per nje artikull por per disa.
    function rishikoMagazinen(Request $request) {

        $request->validate([
            'id_dyqani' => 'required|integer',
            'id_artikull.*' => 'required|min:1',
            'sasia.*' => 'required|min:1',
            'gjendjaAktuale.*' => 'required|min:1',
            'sasia_konvertuese.*' => 'required|min:1'
        ]);

        try {

            DB::beginTransaction();

            foreach ($request->id_artikull as $key => $value) {

                $sasiaLlogaritur = $request->sasia[$key] - $request->gjendjaAktuale[$key];
                if ($sasiaLlogaritur > 0) {
                   DB::table('artikuj_hyrje_dalje')->insert([
                        'id_admin' => Helper::getIdAdmin(),
                        'id_dyqani' => $request->id_dyqani,
                        'id_tipi' => 1,
                        'id_artikull' => $request->id_artikull[$key],
                        'sasia' => $sasiaLlogaritur,
                        'pershkrimi'=> $request->pershkrimi[$key]
                    ]);
                } else {
                    DB::table('artikuj_hyrje_dalje')->insert([
                        'id_admin' => Helper::getIdAdmin(),
                        'id_dyqani' => $request->id_dyqani,
                        'id_tipi' => 2,
                        'id_artikull' => $request->id_artikull[$key],
                        'sasia' => $sasiaLlogaritur * -1,
                        'pershkrimi'=> $request->pershkrimi[$key]
                    ]);
                }
            }

            DB::commit();
            return redirect('/magazina/gjendjemagazine')->with('mesazh', __('perkthime.suksesrishikimi'));
        } catch (Exception $err) {
            DB::rollBack();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Kryen rishikimin e sasise ne magazine per nje artikull te caktuar.
    function rishikoSasineArtikullit(Request $request) {

        $request->validate([
            'id_dyqani' => 'required|integer',
            'id_artikull' => 'required',
            'sasia_aktuale' => 'required',
            'sasia' => 'required'
        ]);

        try {

            $sasiaLlogaritur = $request->sasia - $request->sasia_aktuale;
            if ($sasiaLlogaritur > 0) {
                DB::table('artikuj_hyrje_dalje')->insert([
                    'id_admin' => Helper::getIdAdmin(),
                    'id_dyqani' => $request->id_dyqani,
                    'id_tipi' => 1,
                    'id_artikull' => $request->id_artikull,
                    'sasia' => $sasiaLlogaritur,
                    'pershkrimi'=> $request->pershkrimi
                ]);
            } else {
                DB::table('artikuj_hyrje_dalje')->insert([
                    'id_admin' => Helper::getIdAdmin(),
                    'id_dyqani' => $request->id_dyqani,
                    'id_tipi' => 2,
                    'id_artikull' => $request->id_artikull,
                    'sasia' => $sasiaLlogaritur * -1,
                    'pershkrimi'=> $request->pershkrimi
                ]);
            }

            return redirect('/magazina/gjendjemagazine')->with('mesazh', __('perkthime.suksesshtimhyrjedalje'));
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Shkarkon skedarin shembull i cili do te perdoret si reference per te kryer rishikimin e gjendjes se magazines.
    public function shkarkoSkedarinShembullRishikimMagazine() {

        try {
            return Excel::download(new ExportShembullRishikimMagazine, __('perkthime.shembullrishikogjendjen').'.xlsx');
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Marrim skedarin excel dhe kryejm rishikimin e magazines.
    public function rishikoMagazinenMeExcel(Request $request) {

        $request->validate([
            'id_dyqani' => 'required|integer',
            'skedari_excel' => 'required'
        ]);

        try {

            $artikujt = Excel::toCollection(new MerrTeDhenatExcel, $request->file('skedari_excel'));

            DB::beginTransaction();
            $artikujtEPaGjendur = "";
            $numriArtikujvePaGjendur = 0;
            $transaksionet = [];
            foreach ($artikujt[0] as $key => $value) {
                if ($key != 0) {
                    if ($value[0] && $value[2]) {

                        $sasiakalkuluar = DB::table('artikujt')
                            ->where([
                                ['id_admin', '=', Helper::getIdAdmin()],
                                ['id', '=', $value[0]],
                                ['delete', '=', 0]
                            ])
                            ->leftJoinSub(
                                DB::table('artikuj_hyrje_dalje')
                                ->where('id_dyqani', '=', $request->id_dyqani)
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
                                ->where('id_dyqani', '=', $request->id_dyqani)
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
                                ->where('id_dyqani', '=', $request->id_dyqani)
                                ->where('delete', false)
                                ->select('id_artikulli', DB::raw('sum(sasia) as sasiaShitje'))
                                ->groupBy('id_artikulli'),
                                'sasiaShitje', function ($join) {
                                    $join->on('artikujt.id', '=', 'sasiaShitje.id_artikulli');
                                }
                            )
                            ->leftJoinSub(
                                DB::table('faturat_hyrse_artikuj')
                                ->where('id_dyqani', '=', $request->id_dyqani)
                                ->where('delete', false)
                                ->select('id_artikulli', DB::raw('sum(sasia) as sasiaBlerje'))
                                ->groupBy('id_artikulli'),
                                'sasiaBlerje', function ($join) {
                                    $join->on('artikujt.id', '=', 'sasiaBlerje.id_artikulli');
                                }
                            )
                            ->first();

                        if ($sasiakalkuluar) {
                            $sasiaHyrje = 0;
                            if ($sasiakalkuluar->sasiaHyrje == null) {
                                $sasiaHyrje = 0;
                            } else {
                                $sasiaHyrje = $sasiakalkuluar->sasiaHyrje;
                            }
                            $sasiaDalje = 0;
                            if ($sasiakalkuluar->sasiaDalje == null) {
                                $sasiaDalje = 0;
                            } else {
                                $sasiaDalje = $sasiakalkuluar->sasiaDalje;
                            }
                            $sasiaShitje = 0;
                            if ($sasiakalkuluar->sasiaShitje == null) {
                                $sasiaShitje = 0;
                            } else {
                                $sasiaShitje = $sasiakalkuluar->sasiaShitje;
                            }
                            $sasiaBlerje = 0;
                            if ($sasiakalkuluar->sasiaBlerje == null) {
                                $sasiaBlerje = 0;
                            } else {
                                $sasiaBlerje = $sasiakalkuluar->sasiaBlerje;
                            }

                            $gjendja = $sasiaHyrje + $sasiaBlerje - $sasiaDalje - $sasiaShitje;
                            $sasiaParsuar = (float) $value[2];
                            $sasiaLlogaritur = $sasiaParsuar - $gjendja;

                            if ($sasiaLlogaritur > 0) {
                                $container = array(
                                    'id_admin' => Helper::getIdAdmin(),
                                    'id_dyqani' => $request->id_dyqani,
                                    'id_tipi' => 1,
                                    'id_artikull' => $value[0],
                                    'sasia' => $sasiaLlogaritur,
                                    'pershkrimi'=>  __('perkthime.rishikimmagazine')
                                );
                                array_push($transaksionet, $container);
                            } else if($sasiaLlogaritur < 0) {
                                $container = array(
                                    'id_admin' => Helper::getIdAdmin(),
                                    'id_dyqani' => $request->id_dyqani,
                                    'id_tipi' => 2,
                                    'id_artikull' => $value[0],
                                    'sasia' => $sasiaLlogaritur * -1,
                                    'pershkrimi'=>  __('perkthime.rishikimmagazine')
                                );
                                array_push($transaksionet, $container);
                            }
                        } else {
                            $artikujtEPaGjendur .= $value[0] .'-'. $value[1] .', ';
                            $numriArtikujvePaGjendur ++;
                            continue;
                        }
                    } else {
                        $artikujtEPaGjendur .= $value[0] .'-'. $value[1] .', ';
                        $numriArtikujvePaGjendur ++;
                        continue;
                    }
                }
            }
            DB::table('artikuj_hyrje_dalje')->insert($transaksionet);
            DB::commit();

            if ($numriArtikujvePaGjendur == 0) {
                return redirect('/magazina/gjendjemagazine')->with('mesazh', __('perkthime.suksesrishikimi'));
            } else if(count($artikujt[0]) - 1 == $numriArtikujvePaGjendur) {
                return back()->with('info', __('perkthime.rishikiminkukrye'));
            } else {
                return back()->with('rishikuarPjeserisht', $numriArtikujvePaGjendur .__('perkthime.artnkugjenden'). $artikujtEPaGjendur);
            }

        } catch (Exception $err) {
            DB::rollBack();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Hap view per te transferuar magazinen nga nje dyqan ne nje dyqan tjter.
    function transferoMagazinenView() {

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

            return view('magazina.transfero_magazinen', compact('dyqanet'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Kryen transferimin e magazines nga nje dyqan ne tjetrin.
    function transferoMagazinen(Request $request) {

        $request->validate([
            'id_dyqani_dergues' => 'required|integer',
            'id_dyqani_prites' => 'required|integer',
            'id_artikull.*' => 'required|min:1',
            'sasia.*' => 'required|min:1',
            'gjendjaAktuale.*' => 'required|min:1'
        ]);

        try {

            $transaksionet = [];
            foreach ($request->id_artikull as $key => $value) {
                $containerDales = array(
                    'id_admin' => Helper::getIdAdmin(),
                    'id_dyqani' => $request->id_dyqani_dergues,
                    'id_tipi' => 2,
                    'transferim' => true,
                    'id_artikull' => $request->id_artikull[$key],
                    'sasia' => $request->sasia[$key],
                    'pershkrimi'=> $request->pershkrimi[$key]
                );
                array_push($transaksionet, $containerDales);

                $containerHyres = array(
                    'id_admin' => Helper::getIdAdmin(),
                    'id_dyqani' => $request->id_dyqani_prites,
                    'id_tipi' => 1,
                    'transferim' => true,
                    'id_artikull' => $request->id_artikull[$key],
                    'sasia' => $request->sasia[$key],
                    'pershkrimi'=> $request->pershkrimi[$key]
                );
                array_push($transaksionet, $containerHyres);
            }

            DB::table('artikuj_hyrje_dalje')->insert($transaksionet);

            return redirect('/magazina/gjendjemagazine')->with('mesazh', __('perkthime.suksestransferimimagazines'));
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Kryen transferimin e magazines nga nje dyqan ne tjetrin per nje artikull.
    function transferoMagazinenArtikullit(Request $request) {

        $request->validate([
            'id_dyqani_dergues' => 'required|integer',
            'id_dyqani_prites' => 'required|integer',
            'sasia' => 'required',
            'id_artikull' => 'required|integer'
        ]);

        try {

            $transaksionet = [];
            $containerDales = array(
                'id_admin' => Helper::getIdAdmin(),
                'id_dyqani' => $request->id_dyqani_dergues,
                'id_tipi' => 2,
                'transferim' => true,
                'id_artikull' => $request->id_artikull,
                'sasia' => $request->sasia,
                'pershkrimi'=> $request->pershkrimi
            );
            array_push($transaksionet, $containerDales);

            $containerHyres = array(
                'id_admin' => Helper::getIdAdmin(),
                'id_dyqani' => $request->id_dyqani_prites,
                'id_tipi' => 1,
                'transferim' => true,
                'id_artikull' => $request->id_artikull,
                'sasia' => $request->sasia,
                'pershkrimi'=> $request->pershkrimi
            );
            array_push($transaksionet, $containerHyres);

            DB::table('artikuj_hyrje_dalje')->insert($transaksionet);

            return redirect('/magazina/gjendjemagazine')->with('mesazh', __('perkthime.suksestransferimimagazines'));
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Merr historikun e levizjeve te artikujve te nje subjekti.
    public function hyrjeDaljeMagazine($idDyqani, $startdata, $enddata, $tipi) {

        try {

            $perdorues = Auth::user();

            return DataTables::of(
                DB::table('artikuj_hyrje_dalje')
                    ->join('tipi_hyrje_dalje', 'tipi_hyrje_dalje.id', '=', 'artikuj_hyrje_dalje.id_tipi')
                    ->join('artikujt', 'artikujt.id', '=', 'artikuj_hyrje_dalje.id_artikull')
                    ->join('artikuj_njesi_matese', 'artikuj_njesi_matese.id', '=', 'artikujt.id_njesi_matese_shitje')
                    ->orderBy('artikuj_hyrje_dalje.created_at', 'desc')
                    ->select('artikuj_hyrje_dalje.*', 'tipi_hyrje_dalje.tipi', 'artikujt.artikulli', 'artikuj_njesi_matese.njesia')
                    ->where([
                        ['artikuj_hyrje_dalje.id_admin', '=', Helper::getIdAdmin()],
                        ['artikuj_hyrje_dalje.id_dyqani', '=', $idDyqani],
                        ['artikuj_hyrje_dalje.created_at', '>=', Carbon::parse($startdata)->addHour(0)],
                        ['artikuj_hyrje_dalje.created_at', '<=', Carbon::parse($enddata)->addHour(23)],
                        $tipi != 0 ? ['artikuj_hyrje_dalje.id_tipi', '=', $tipi] : ['artikuj_hyrje_dalje.id_tipi', '!=', $tipi],
                        ['artikuj_hyrje_dalje.delete', '=', false]
                    ])
                )
                ->addColumn('gjendja', function($row){
                    if($row->id_tipi == 1) {
                        if (!$row->transferim) {
                            return '<span class="artikull_dhenie">'.__('perkthime.hyrjetipi').'</span>';
                        } else {
                            return '<span class="artikull_dhenie">'.__('perkthime.hyrjetipi').'</span> <span class="artikull_transferim">'.__('perkthime.transferimtipi').'</span>';
                        }
                    } else {
                        if (!$row->transferim) {
                            return '<span class="artikull_rikthim">'.__('perkthime.daljetipi').'</span>';
                        } else {
                            return '<span class="artikull_rikthim">'.__('perkthime.daljetipi').'</span> <span class="artikull_transferim">'.__('perkthime.transferimtipi').'</span>';
                        }
                    }
                })
                ->rawColumns(['gjendja'])
                ->toJson();
        } catch(Exception $e) {
            return [];
        }
    }

    // Merr historikun e levizjeve te nje artikulli
    public function hyrjeDaljeMagazinePerNjeArtikull($idartikull) {

        try {

            return DataTables::of(
                DB::table('artikuj_hyrje_dalje')
                    ->join('tipi_hyrje_dalje', 'tipi_hyrje_dalje.id', '=', 'artikuj_hyrje_dalje.id_tipi')
                    ->join('artikujt', 'artikujt.id', '=', 'artikuj_hyrje_dalje.id_artikull')
                    ->join('artikuj_njesi_matese', 'artikuj_njesi_matese.id', '=', 'artikujt.id_njesi_matese_shitje')
                    ->orderBy('artikuj_hyrje_dalje.created_at', 'desc')
                    ->where([
                        ['artikuj_hyrje_dalje.id_admin', '=', Helper::getIdAdmin()],
                        ['artikuj_hyrje_dalje.delete', '=', false],
                        ['artikuj_hyrje_dalje.id_artikull', '=', $idartikull]
                    ])
                    ->select('artikuj_hyrje_dalje.*', 'tipi_hyrje_dalje.tipi', 'artikujt.artikulli', 'artikuj_njesi_matese.njesia')
                )
                ->addColumn('gjendja', function($row){
                    if($row->id_tipi == 1) {
                        if (!$row->transferim) {
                            return '<span class="artikull_dhenie">'.__('perkthime.hyrjetipi').'</span>';
                        } else {
                            return '<span class="artikull_dhenie">'.__('perkthime.hyrjetipi').'</span> <span class="artikull_transferim">'.__('perkthime.transferimtipi').'</span>';
                        }
                    } else {
                        if (!$row->transferim) {
                            return '<span class="artikull_rikthim">'.__('perkthime.daljetipi').'</span>';
                        } else {
                            return '<span class="artikull_rikthim">'.__('perkthime.daljetipi').'</span> <span class="artikull_transferim">'.__('perkthime.transferimtipi').'</span>';
                        }
                    }
                })
                ->rawColumns(['gjendja'])
                ->toJson();

        } catch(Exception $e) {
            return [];
        }
    }

}
