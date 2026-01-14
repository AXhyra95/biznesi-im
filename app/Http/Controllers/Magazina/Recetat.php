<?php

namespace App\Http\Controllers\Magazina;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Helper\Helper;

use Yajra\DataTables\Facades\DataTables;
use Exception;

class Recetat extends Controller
{

    // Rikthen view per te listuar dhe krijuar receta.
    public function krijoRecete() {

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

            $njesite_matese = DB::table('artikuj_njesi_matese')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['delete', '=', false]
                ])
                ->get();

            $artikujt_kategori = DB::table('artikujt_kategori')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['delete', '=', false]
                ])
                ->get();

            $monedhat = DB::table('para_monedhat')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['delete', '=', false]
                ])
                ->get();

            $tvshte = DB::table('para_tvsh')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['delete', '=', false]
                ])
                ->get();

            return view('magazina/recetat', compact('dyqanet', 'njesite_matese', 'artikujt_kategori', 'monedhat', 'tvshte'));


        } catch (Exception $err) {            
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Merr artikujt per ti shfaqur tek shitja e shpejt.
    function merrArtikujtPerRecete($tipi) {

        try {

            return DataTables::of(
                DB::table('artikujt')
                ->join('artikuj_njesi_matese as njesia_matese_shitje', 'njesia_matese_shitje.id', '=', 'artikujt.id_njesi_matese_shitje')
                ->join('artikuj_njesi_matese as njesia_matese_furnizim', 'njesia_matese_furnizim.id', '=', 'artikujt.id_njesi_matese_furnizim')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'artikujt.id_monedha')
                ->where([
                    ['artikujt.id_admin', '=', Helper::getIdAdmin()],
                    ['artikujt.id_tipi', '=', $tipi],
                    ['artikujt.delete', '=', false]
                ])
                ->leftJoinSub(
                    DB::table('artikuj_hyrje_dalje')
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
                        ->where('delete', false)
                        ->select('id_artikulli', DB::raw('sum(sasia) as sasiaShitje'))
                        ->groupBy('id_artikulli'),
                        'sasiaShitje', function ($join) {
                            $join->on('artikujt.id', '=', 'sasiaShitje.id_artikulli');
                        }
                )
                ->leftJoinSub(
                    DB::table('faturat_hyrse_artikuj')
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
        } catch(Exception $e) {
            return [];
        }

    }

    // Shton nje dyqan ne sitem.
    function shtoDyqan(Request $request) {

        $request->validate([
            'dyqani' => 'required',
            'id_qytetit' => 'required|integer',
            'adresa' => 'required'
        ]);

        try {

            DB::table('dyqanet')->insert([
                'id_admin' => Helper::getIdAdmin(),
                'id_qytetit' => $request->id_qytetit,
                'dyqani' => $request->dyqani,
                'njesia_biznesit' => $request->njesia_biznesit,
                'adresa' => $request->adresa,
                'telefon' => $request->telefon,
                'pershkrimi' => $request->pershkrimi
            ]);

            return back()->with('mesazh', __('perkthime.suksesmsgdyqan'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Liston dyqanet datatables
    public function merrDyqanet() {

        try {

            $perdorues = Auth::user();
            return DataTables::of(
                DB::table('dyqanet')
                ->join('para_qytetet', 'para_qytetet.id', '=', 'dyqanet.id_qytetit')
                ->select('dyqanet.*', 'para_qytetet.qyteti')
                ->where([
                    ['dyqanet.id_admin', '=', Helper::getIdAdmin()],
                    ['dyqanet.delete', '=', false]
                ])
            )
            ->addColumn('action', function($row) use($perdorues) {
                $privilegje = '';
                if ($perdorues->can('perditesodyqanin')) {
                    $privilegje .= '
                        <a href="javascript:;"
                            class="btn btn-sm btn-warning"
                            onclick="editoDyqanin(
                                '."'". $row->id ."'".',
                                '."'". $row->dyqani ."'".',
                                '."'". $row->njesia_biznesit ."'".',
                                '."'". $row->id_qytetit ."'".',
                                '."'". $row->adresa ."'".',
                                '."'". $row->telefon ."'".',
                                '."'". $row->pershkrimi ."'".'
                            )"
                            data-toggle="tooltip"
                            data-original-title="'.__('perkthime.tltperditesodyqan').'">
                            <i class="far fa-edit"></i>                               
                        </a>
                    ';
                }
                if ($perdorues->can('fshijdyqanin')) {
                    $privilegje .= '
                        <a href="javascript:;" 
                            class="btn btn-sm btn-danger"
                            onclick="fshijDyqanin('."'". $row->id ."'".')"
                            data-toggle="tooltip"
                            data-original-title="'.__('perkthime.tltfshijbtndyqan').'"
                        >
                            <i class="far fa-trash-alt"></i>   
                        </a>
                    ';
                }
                return $privilegje;

            })
            ->toJson();
        } catch(Exception $e) {
            return [];
        }
    }

    // Perditeson nje dyqan.
    function perditesoDyqanin(Request $request) {

        $request->validate([
            'iddyqani' => 'required|integer',
            'dyqani' => 'required',
            'id_qytetit' => 'required|integer',
            'adresa' => 'required'
        ]);

        try {

            DB::table('dyqanet')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->where('id', $request->iddyqani)
                ->update([
                    'id_qytetit' => $request->id_qytetit,
                    'dyqani' => $request->dyqani,
                    'njesia_biznesit' => $request->njesia_biznesit,
                    'adresa' => $request->adresa,
                    'telefon' => $request->telefon,
                    'pershkrimi' => $request->pershkrimi
                ]
            );

            return back()->with('mesazh', __('perkthime.updatemsgdyqan'));
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Fshin dyqanin.
    function fshijDyqanin(Request $request) {

        $validated = $request->validate([
            'iddyqaniperfshirje' => 'required|integer'
        ]);

        try {

            DB::table('dyqanet')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->where('id', $request->iddyqaniperfshirje)
                ->update([
                    'delete' => true
                ]);

            return back()->with('mesazh', __('perkthime.deletemsgdyqan'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }
}
