<?php

namespace App\Http\Controllers\Furnitoret;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Furnitori\FatureHyrese;
use App\Helper\Helper;
use DataTables;
use Exception;

class Profili extends Controller
{

    // Rikthen view per te listuar profilin
    public function shikoProfilin($furnitorid) {
       
        try {

            $qytetet = DB::table('para_qytetet')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['delete', '=', false]
                ])
                ->get();

            $furnitori = DB::table('furnitoret')
                ->join('para_qytetet', 'para_qytetet.id', '=', 'furnitoret.id_qyteti')
                ->select('furnitoret.*', 'para_qytetet.qyteti')
                ->where([
                    ['furnitoret.id_admin', '=', Helper::getIdAdmin()],
                    ['furnitoret.id', '=', $furnitorid],
                    ['furnitoret.delete', '=', false]
                ])
                ->first();

            $shumatotale = DB::table('faturat_hyrese')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'faturat_hyrese.id_monedhe')
                ->where([
                    ['faturat_hyrese.id_admin', '=', Helper::getIdAdmin()],
                    ['faturat_hyrese.id_funitori', '=', $furnitorid],
                    ['faturat_hyrese.delete', '=', false]
                ])
                ->select(
                    'para_monedhat.kodi',
                    DB::raw('SUM(faturat_hyrese.total) AS shumatotale'),
                )
                ->groupBy('para_monedhat.kodi')
                ->get();

            $shumapaguar = DB::table('faturat_hyrese')
                ->leftJoin('faturat_hyrse_transaksione', 'faturat_hyrese.id', '=', 'faturat_hyrse_transaksione.id_fature')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'faturat_hyrese.id_monedhe')
                ->where([
                    ['faturat_hyrese.id_admin', '=', Helper::getIdAdmin()],
                    ['faturat_hyrese.id_funitori', '=', $furnitorid],
                    ['faturat_hyrese.delete', '=', false]
                ])
                ->select(
                    'para_monedhat.kodi',
                    DB::raw('SUM(faturat_hyrse_transaksione.vlera) AS shumapaguar')
                )
                ->groupBy('para_monedhat.kodi')
                ->get();

            $menyra_pageses = DB::table('para_tip_pagese')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['delete', '=', false]
                ])
                ->get();

            if ($furnitori) {
                return view('furnitoret.profili', compact('furnitori', 'qytetet', 'shumatotale','shumapaguar', 'menyra_pageses'));
            } else {
                return back()->with('gabim', __('perkthime.dicshkoikeq'));
            }
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Perditeson te dhenat gjeneraliste te profilit te furnitorit
    function perditesoProfilin(Request $request) {

        $validated = $request->validate([
            'id' => 'required|integer',
            'emer' => 'required',
            'mbiemer' => 'required',
            'id_qyteti' => 'required|integer'
        ]);
       
        try {
            
            DB::table('furnitoret')
                ->where('id', $request->id)
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->update([
                    'emer' => $request->emer,
                    'mbiemer' => $request->mbiemer,
                    'nipti' => $request->nipti,
                    'id_qyteti' => $request->id_qyteti,
                    'adresa' => $request->adresa,
                    'telefon' => $request->telefon,
                    'email' => $request->email,
                    'kompania'=>  $request->kompania
                ]
            );

            return back()->with('mesazh', __('perkthime.updatemsgfurn'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Merr faturat e nje furnitori datatable
    function listoFaturat($id, $startdata, $enddata, $gjendja) {

        try {

            $perdorues = Auth::user();
            return DataTables::of(
                FatureHyrese::
                leftJoin('users', 'users.id', '=', 'faturat_hyrese.id_punonjesi')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'faturat_hyrese.id_monedhe')
                ->leftJoin('faturat_hyrse_transaksione', 'faturat_hyrse_transaksione.id_fature', '=', 'faturat_hyrese.id')
                ->select(DB::raw('SUM(faturat_hyrse_transaksione.vlera) as vlerapaguar'),'faturat_hyrese.id','faturat_hyrese.numer_fature','faturat_hyrese.created_at','faturat_hyrese.data_fatures', 'faturat_hyrese.id_gjendje', 'faturat_hyrese.total', 'faturat_hyrese.nentotal_patvsh', 'faturat_hyrese.nentotal', 'faturat_hyrese.transporti', 'faturat_hyrese.zbritja_ekstra', 'users.emer', 'users.mbiemer', 'para_monedhat.kodi', 'faturat_hyrese.shenime')
                ->groupBy('faturat_hyrese.id','faturat_hyrese.numer_fature','faturat_hyrese.created_at','faturat_hyrese.data_fatures','faturat_hyrese.total', 'faturat_hyrese.nentotal_patvsh', 'faturat_hyrese.nentotal', 'faturat_hyrese.transporti', 'faturat_hyrese.zbritja_ekstra', 'faturat_hyrese.id_gjendje', 'users.emer', 'users.mbiemer', 'para_monedhat.kodi', 'faturat_hyrese.shenime')
                ->where([
                    ['faturat_hyrese.id_admin', '=', Helper::getIdAdmin()],
                    ['faturat_hyrese.data_fatures', '>=', $startdata],
                    ['faturat_hyrese.data_fatures', '<=', $enddata],
                    $gjendja != 0 ? ['faturat_hyrese.id_gjendje', '=', $gjendja] : ['faturat_hyrese.id_gjendje', '!=', $gjendja],
                    ['faturat_hyrese.delete','=', false],
                    ['faturat_hyrese.id_funitori','=', $id]
                ])
            )
            ->addColumn('action', function($row) use($perdorues) {
                $privilegje = '';
                if ($perdorues->can('listofaturathyrese')) {
                    $privilegje .= '
                        <a href="/furnitoret/shikofaturen/'. $row->id .' "
                            class="btn btn-sm btn-success"
                            data-toggle="tooltip" data-original-title="'.__('perkthime.tltshikofaturen').'">
                            <i class="far fa-eye"></i>
                        </a>
                    ';
                }
                if ($perdorues->can('paguajfaturenhyrese') && $row->id_gjendje == 1 || $row->id_gjendje == 2) {
                    $privilegje .= '
                        <a href="javascript:;" 
                            class="btn btn-sm btn-primary"
                            onclick="paguajFaturen('."'". $row->id ."'".')"
                            data-toggle="tooltip" data-original-title="'.__('perkthime.tltpaguajftr').'">
                            <i class="far fa-check-square"></i>
                        </a>
                    ';
                }
                if ($perdorues->can('listotransaksionethyrese') && $row->id_gjendje == 3 || $row->id_gjendje == 2) {
                    $privilegje .= '
                        <a href="/furnitoret/listotransaksionethyrese/'. $row->id .' "
                            class="btn btn-sm btn-warning"
                            data-toggle="tooltip" data-original-title="'.__('perkthime.tltshikotransaksionet').'">
                            <i class="far fa-arrow-alt-circle-left"></i>
                        </a>
                    ';
                }
                if ($perdorues->can('anullofaturehyrese') && $row->id_gjendje == 1 || $row->id_gjendje == 2) {
                    $privilegje .= '
                        <a href="javascript:;" 
                            class="btn btn-sm btn-secondary"
                            onclick="anulloFaturen('."'". $row->id ."'".')"
                            data-toggle="tooltip" data-original-title="'.__('perkthime.tltanullofaturen').'">
                            <i class="far fa-window-close"></i>
                        </a>
                    ';
                }
                if ($perdorues->can('riktheanullimhyrese') && $row->id_gjendje == 4) {
                    $privilegje .= '
                        <a href="javascript:;"
                            class="btn btn-sm btn-info"
                            onclick="riktheFaturenEAnuluar('."'". $row->id ."'".')"
                            data-toggle="tooltip" data-original-title="'.__('perkthime.tltriktheftr').'">
                            <i class="fas fa-exchange-alt"></i>
                        </a>
                    ';
                }
                return $privilegje;
            })
            ->filterColumn('punonjesfilter', function($query, $keyword) {
                $query->where('users.emer', 'LIKE', ["%{$keyword}%"])
                    ->orWhere('users.mbiemer', 'LIKE', ["%{$keyword}%"]);
            })
            ->addColumn('punonjes', function($row) {
                return $row->emer.' '.$row->mbiemer;
            })
            ->addColumn('datakrijimit', function($row) {
                $privilegje = '';
                $privilegje .=  ''.date('Y-m-d h:m:s', strtotime($row->created_at)).'';
                return $privilegje;
            })
            ->addColumn('shumatotale', function($row) {
                $privilegje = '';
                $privilegje .=  ''.number_format($row->total, 2).' '.$row->kodi.'';
                return $privilegje;
            })
            ->addColumn('shumapaguar', function($row) {
                $privilegje = '';
                $x = 0;
                if ($row->vlerapaguar == '') {
                    $privilegje .=  ''.$x.' '.$row->kodi.'';
                } else {
                    $privilegje .= ''.number_format($row->vlerapaguar, 2).' '.$row->kodi.'';
                }
                return $privilegje;
            })
            ->addColumn('nentotalipatvsh', function($row) {
                $privilegje = '';
                $privilegje .= ''.number_format($row->nentotal_patvsh, 2).' '.$row->kodi.'';
                return $privilegje;
            })
            ->addColumn('nentotalimetvsh', function($row) {
                $privilegje = '';
                $privilegje .= ''.number_format($row->nentotal, 2).' '.$row->kodi.'';
                return $privilegje;
            })
            ->addColumn('kostotransporti', function($row) {
                $privilegje = '';
                $privilegje .= ''.number_format($row->transporti, 2).' '.$row->kodi.'';
                return $privilegje;
            })
            ->addColumn('zbritjeextra', function($row) {
                $privilegje = '';
                $privilegje .= ''.number_format($row->zbritja_ekstra, 2).' '.$row->kodi.'';
                return $privilegje;
            })
            ->addColumn('gjendja', function($row) {
                if($row->id_gjendje == 4) {
                    return '<span class="statusfature1">'.__('perkthime.statusgjendjefatureanulluar').'</span>';
                } elseif($row->id_gjendje == 3){
                    return '<span class="statusfature2">'.__('perkthime.statusgjendjefaturepaguar').'</span>';
                } elseif($row->id_gjendje == 2) {
                    return '<span class="statusfature4">'.__('perkthime.statusgjendjefaturepjeserisht').'</span>';
                } elseif($row->id_gjendje == 1) {
                    return '<span class="statusfature3">'.__('perkthime.statusgjendjefaturepapaguar').'</span>';
                }
            })
            ->addColumn('tabeleArtikujt', function($row){
                $nrTable = 0;
                $artikujt = $row->artikujtEFatures()->with('artikulli')->get();
                $tabeleArtikujtHtml = '<table class="table table-striped" style="width: 50%;"><thead><th class="roundet-colona-pare">'.__('perkthime.tabelanumer').'</th><th>'.__('perkthime.artikulli').'</th><th>'.__('perkthime.sasiart').'</th><th>'.__('perkthime.cmimipatvshftr').'</th><th>'.__('perkthime.cmimiftr').'</th><th>'.__('perkthime.zbritjaftr').'</th><th>'.__('perkthime.totalipatvshtable').'</th><th class="roundet-colona-fundit">'.__('perkthime.totalitable').'</th></thead>';
                foreach ($artikujt as $artikulli) {
                    $nrTable ++;
                    $tabeleArtikujtHtml.= '<tr><td>'.$nrTable.'</td><td>'.$artikulli->artikulli->artikulli.'</td><td>'.$artikulli->sasia.' '. $artikulli->artikulli->njesiaMateseShitje->simboli.'</td><td>'.number_format($artikulli->cmimi_patvsh, 2).'</td><td>'.number_format($artikulli->cmimi, 2).'</td><td>'.number_format($artikulli->zbritje, 2).'</td><td>'.number_format($artikulli->total_artikull_patvsh, 2).'</td><td>'.number_format($artikulli->total_artikull, 2).'</td></tr>';
                }
                $tabeleArtikujtHtml.= '</table>';
                return $tabeleArtikujtHtml;
            })
            ->rawColumns(['action', 'punonjes', 'gjendja', 'shumatotale', 'shumapaguar', 'nentotalipatvsh', 'nentotalimetvsh', 'kostotransporti', 'zbritjeextra', 'datakrijimit', 'tabeleArtikujt'])
            ->toJson();
        } catch(Exception $e) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Merr transaksionet e nje furnitori datatable
    function listoTransaksionet($furnitori, $startdata, $enddata) {

        try {

            $perdorues = Auth::user();
            return DataTables::of(
                DB::table('faturat_hyrse_transaksione')
                ->leftJoin('users', 'users.id', '=', 'faturat_hyrse_transaksione.id_punonjesi')
                ->join('faturat_hyrese', 'faturat_hyrese.id', '=', 'faturat_hyrse_transaksione.id_fature')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'faturat_hyrese.id_monedhe')
                ->join('para_tip_pagese', 'para_tip_pagese.id', '=', 'faturat_hyrse_transaksione.id_tip_pagese')
                ->select('faturat_hyrse_transaksione.*', 'para_tip_pagese.pershkrimi_pageses', 'faturat_hyrese.numer_fature', 'para_monedhat.kodi', 'users.emer', 'users.mbiemer')
                ->where([
                    ['faturat_hyrese.id_admin', '=', Helper::getIdAdmin()],
                    ['faturat_hyrse_transaksione.data_pageses', '>=', $startdata],
                    ['faturat_hyrse_transaksione.data_pageses', '<=', $enddata],
                    ['faturat_hyrse_transaksione.delete', '=', false],
                    ['faturat_hyrese.id_funitori','=', $furnitori]
                ])
            )
            ->filterColumn('punonjesfilter', function($query, $keyword) {
                $query->where('users.emer', 'LIKE', ["%{$keyword}%"])
                    ->orWhere('users.mbiemer', 'LIKE', ["%{$keyword}%"]);
            })
            ->addColumn('punonjes', function($row) {
                return $row->emer.' '.$row->mbiemer;
            })
            ->addColumn('shumapaguar', function($row) {
                return number_format($row->vlera, 2).' '.$row->kodi;
            })
            ->rawColumns(['shumapaguar', 'punonjes'])
            ->toJson();            
        } catch(Exception $e) {
            return [];
        }
    }
}
