<?php

namespace App\Http\Controllers\Klientet;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\Klienti\FatureDalese;
use App\Models\User;
use App\Helper\Helper;
use Carbon\Carbon;
use DataTables;
use Exception;

class Profili extends Controller
{

    // Rikthen view per te listuar profilin e klientit
    public function shikoProfilin($klientid) {

        try {

            $qytetet = DB::table('para_qytetet')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['delete', '=', false]
                ])
                ->get();

            $klienti = DB::table('klientet')
                ->where([
                    ['klientet.id_admin', '=', Helper::getIdAdmin()],
                    ['klientet.id', '=', $klientid],
                    ['klientet.delete', '=', false]
                ])
                ->first();

            $shumatotale = DB::table('faturat_dalese')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'faturat_dalese.id_monedhe')
                ->where([
                    ['faturat_dalese.id_klienti', '=', $klientid],
                    ['faturat_dalese.delete', '=', false],
                    ['faturat_dalese.id_admin', '=', Helper::getIdAdmin()]
                ])
                ->select(
                    'para_monedhat.kodi',
                    DB::raw('SUM(faturat_dalese.total) AS shumatotale'),
                )
                ->groupBy('para_monedhat.kodi')
                ->get();

            $shumapaguar = DB::table('faturat_dalese')
                ->leftJoin('faturat_dalse_transaksione', 'faturat_dalese.id', '=', 'faturat_dalse_transaksione.id_fature')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'faturat_dalese.id_monedhe')
                ->where([
                    ['faturat_dalese.id_admin', '=', Helper::getIdAdmin()],
                    ['faturat_dalese.id_klienti', '=', $klientid],
                    ['faturat_dalese.delete', '=', false]
                ])
                ->select(
                    'para_monedhat.kodi',
                    DB::raw('SUM(faturat_dalse_transaksione.vlera) AS shumapaguar')
                )
                ->groupBy('para_monedhat.kodi')
                ->get();

            $menyra_pageses = DB::table('para_tip_pagese')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['delete', '=', false]
                ])
                ->get();

            if ($klienti) {
                return view('klientet.profili', compact('klienti', 'qytetet', 'shumatotale','shumapaguar', 'menyra_pageses'));
            } else {
                return back()->with('gabim', __('perkthime.dicshkoikeq'));
            }
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
        
    }

    // Perditeson te dhenat gjeneraliste te profilit te klientit.
    function perditesoProfilin(Request $request) {
        
        $validated = $request->validate([
            'id' => 'required|integer',
            'emer' => 'required',
            'mbiemer' => 'required'
        ]);
       
        try {
            
            DB::table('klientet')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->where('id', $request->id)
                ->update([
                    'emer' => $request->emer,
                    'mbiemer' => $request->mbiemer,
                    'nipti' => $request->nipti,
                    'qyteti' => $request->qyteti,
                    'adresa' => $request->adresa,
                    'telefon' => $request->telefon,
                    'email' => $request->email,
                    'kompania'=>  $request->kompania
                ]
            );

            return back()->with('mesazh', __('perkthime.updatemsgklj'));
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Merr faturat e nje klienti datatable
    function listoFaturat($id, $startdata, $enddata, $gjendja) {

        try {

            $perdorues = Auth::user();
            return DataTables::of(
                FatureDalese::
                leftJoin('users', 'users.id', '=', 'faturat_dalese.id_punonjesi')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'faturat_dalese.id_monedhe')
                ->leftJoin('faturat_dalse_transaksione', 'faturat_dalse_transaksione.id_fature', '=', 'faturat_dalese.id')
                ->select(DB::raw('SUM(faturat_dalse_transaksione.vlera) as vlerapaguar'),'faturat_dalese.id','faturat_dalese.numer_fature','faturat_dalese.created_at','faturat_dalese.data_fatures','faturat_dalese.total', 'faturat_dalese.nentotal_patvsh', 'faturat_dalese.nentotal', 'faturat_dalese.transporti', 'faturat_dalese.zbritja_ekstra','faturat_dalese.id_gjendje', 'users.emer', 'users.mbiemer', 'para_monedhat.kodi', 'faturat_dalese.shenime')
                ->groupBy('faturat_dalese.id','faturat_dalese.numer_fature','faturat_dalese.created_at','faturat_dalese.data_fatures','faturat_dalese.total', 'faturat_dalese.nentotal_patvsh', 'faturat_dalese.nentotal', 'faturat_dalese.transporti', 'faturat_dalese.zbritja_ekstra', 'faturat_dalese.id_gjendje', 'users.emer', 'users.mbiemer', 'para_monedhat.kodi', 'faturat_dalese.shenime')
                ->where([
                    ['faturat_dalese.id_admin', '=', Helper::getIdAdmin()],
                    ['faturat_dalese.delete','=', false],
                    ['faturat_dalese.data_fatures', '>=', $startdata],
                    ['faturat_dalese.data_fatures', '<=', $enddata],
                    $gjendja != 0 ? ['faturat_dalese.id_gjendje', '=', $gjendja] : ['faturat_dalese.id_gjendje', '!=', $gjendja],
                    ['faturat_dalese.id_klienti','=', $id]
                ])
            )
            ->filterColumn('punonjesfilter', function($query, $keyword) {
                $query->where('users.emer', 'LIKE', ["%{$keyword}%"])
                    ->orWhere('users.mbiemer', 'LIKE', ["%{$keyword}%"]);
            })
            ->addColumn('punonjes', function($row) {
                return $row->emer.' '.$row->mbiemer;
            })
            ->addColumn('action', function($row) use($perdorues) {
                $privilegje = '';
                if ($perdorues->can('listofaturatdalese')) {
                    $privilegje .= '
                        <a href="/klientet/shikofaturen/'. $row->id .' "
                            class="btn btn-sm btn-success"
                            data-toggle="tooltip" data-original-title="'.__('perkthime.tltshikofaturen').'">
                            <i class="far fa-eye"></i>
                        </a>
                    ';
                }
                if ($perdorues->can('paguajfaturendalese') && $row->id_gjendje == 1 || $row->id_gjendje == 2) {
                    $privilegje .= '
                        <a href="javascript:;"
                            class="btn btn-sm btn-primary"
                            onclick="paguajFaturen('."'". $row->id ."'".')"
                            data-toggle="tooltip" data-original-title="'.__('perkthime.tltpaguajftr').'">
                            <i class="far fa-check-square"></i>
                        </a>
                    ';
                }
                if ($perdorues->can('listotransaksionetdalese') && $row->id_gjendje == 3 || $row->id_gjendje == 2) {
                    $privilegje .= '
                        <a href="/klientet/listotransaksionetdalese/'. $row->id .' "
                            class="btn btn-sm btn-warning"
                            data-toggle="tooltip" data-original-title="'.__('perkthime.tltshikotransaksionet').'">
                            <i class="far fa-arrow-alt-circle-left"></i>
                        </a>
                    ';
                }
                if ($perdorues->can('anullofaturedalese') && $row->id_gjendje == 1 || $row->id_gjendje == 2) {
                    $privilegje .= '
                        <a href="javascript:;" 
                            class="btn btn-sm btn-secondary"
                            onclick="anulloFaturen('."'". $row->id ."'".')"
                            data-toggle="tooltip" data-original-title="'.__('perkthime.tltanullofaturen').'">
                            <i class="far fa-window-close"></i>
                        </a>
                    ';
                }
                if ($perdorues->can('riktheanullimdalese') && $row->id_gjendje == 4) {
                    $privilegje .= '
                        <a href="javascript:;"
                            class="btn btn-sm btn-warning"
                            onclick="riktheFaturenEAnuluar('."'". $row->id ."'".')"
                            data-toggle="tooltip" data-original-title="'.__('perkthime.tltriktheftr').'">
                            <i class="fas fa-exchange-alt"></i>
                        </a>
                    ';
                }
                return $privilegje;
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
            ->addColumn('tabeleArtikujt', function($row) use($perdorues){
                if ($perdorues->can('listofaturatdalese')) {
                    $nrTable = 0;
                    $artikujt = $row->artikujtEFatures()->with('artikulli')->get();
                    $tabeleArtikujtHtml = '<table class="table table-striped" style="width: 50%;"><thead><th class="roundet-colona-pare">'.__('perkthime.tabelanumer').'</th><th>'.__('perkthime.artikulli').'</th><th>'.__('perkthime.sasiart').'</th><th>'.__('perkthime.cmimipatvshftr').'</th><th>'.__('perkthime.cmimiftr').'</th><th>'.__('perkthime.zbritjaftr').'</th><th>'.__('perkthime.totalipatvshtable').'</th><th class="roundet-colona-fundit">'.__('perkthime.totalitable').'</th></thead>';
                    foreach ($artikujt as $artikulli) {
                        $nrTable ++;
                        $tabeleArtikujtHtml.= '<tr><td>'.$nrTable.'</td><td>'.$artikulli->artikulli->artikulli.'</td><td>'.$artikulli->sasia.' '. $artikulli->artikulli->njesiaMateseShitje->simboli.'</td><td>'.number_format($artikulli->cmimi_patvsh, 2).'</td><td>'.number_format($artikulli->cmimi, 2).'</td><td>'.number_format($artikulli->zbritje, 2).'</td><td>'.number_format($artikulli->total_artikull_patvsh, 2).'</td><td>'.number_format($artikulli->total_artikull, 2).'</td></tr>';
                    }
                    $tabeleArtikujtHtml.= '</table>';
                    return $tabeleArtikujtHtml;
                }
                if ($perdorues->can('listofaturatrezervimit')) {
                    $nrTable = 0;
                    $artikujt = $row->rezervimFatureDhome()->get();
                    $tabeleArtikujtHtml = '<table class="table table-striped" style="width: 50%;"><thead><th class="roundet-colona-pare">'.__('perkthime.tabelanumer').'</th><th>'.__('perkthime.artikullpershkrimirezervim').'</th><th>'.__('perkthime.sasiart').'</th><th>'.__('perkthime.cmimiftr').'</th><th>'.__('perkthime.zbritjaftr').'</th><th>'.__('perkthime.totalipatvshtable').'</th><th class="roundet-colona-fundit">'.__('perkthime.totalitable').'</th></thead>';
                    foreach ($artikujt as $artikulli) {
                        $nrTable ++;
                        $njesia = "";
                        if ($artikulli->id_rezervimi_dhome) {
                            $njesia = __('perkthime.nete');
                        } else {
                            $njesia = $artikulli->rezervimePorosi->artikulli->njesiaMateseShitje->simboli;
                        }
                        $tabeleArtikujtHtml.= '<tr><td>'.$nrTable.'</td><td>'.$artikulli->pershkrimi.'</td><td>'.$artikulli->sasia.' '.$njesia.'</td><td>'.number_format($artikulli->cmimi, 2).'</td><td>'.number_format($artikulli->zbritja, 2).'</td><td>'.number_format($artikulli->total_patvsh, 2).'</td><td>'.number_format($artikulli->totali, 2).'</td></tr>';
                    }
                    $tabeleArtikujtHtml.= '</table>';
                    return $tabeleArtikujtHtml;
                }
            })
            ->rawColumns(['action', 'punonjes', 'shumatotale', 'shumapaguar', 'nentotalipatvsh', 'nentotalimetvsh', 'kostotransporti', 'zbritjeextra', 'gjendja', 'shumapaguar', 'datakrijimit', 'tabeleArtikujt'])
            ->toJson();
        } catch(Exception $e) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Merr transaksionet e nje klienti datatable.
    function listoTransaksionet($klienti, $startdata, $enddata) {

        try {

            $perdorues = Auth::user();
            return DataTables::of(
                DB::table('faturat_dalse_transaksione')
                ->leftJoin('users', 'users.id', '=', 'faturat_dalse_transaksione.id_punonjesi')
                ->join('faturat_dalese', 'faturat_dalese.id', '=', 'faturat_dalse_transaksione.id_fature')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'faturat_dalese.id_monedhe')
                ->join('para_tip_pagese', 'para_tip_pagese.id', '=', 'faturat_dalse_transaksione.id_tip_pagese')
                ->select('faturat_dalse_transaksione.*', 'para_tip_pagese.pershkrimi_pageses', 'faturat_dalese.numer_fature', 'para_monedhat.kodi', 'users.emer', 'users.mbiemer')
                ->where([
                    ['faturat_dalse_transaksione.id_admin', '=', Helper::getIdAdmin()],
                    ['faturat_dalse_transaksione.data_pageses', '>=', $startdata],
                    ['faturat_dalse_transaksione.data_pageses', '<=', $enddata],
                    ['faturat_dalse_transaksione.delete', '=', false],
                    ['faturat_dalese.id_klienti', '=', $klienti]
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
            ->rawColumns(['shumapaguar'])
            ->toJson();
        } catch(Exception $e) {
            return [];
        }
    }

}
