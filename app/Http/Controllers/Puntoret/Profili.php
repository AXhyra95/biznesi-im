<?php

namespace App\Http\Controllers\Puntoret;

use Spatie\Permission\Models\Permission;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;
use App\Models\Furnitori\FatureHyrese;
use App\Models\Klienti\FatureDalese;
use Illuminate\Http\Request;
use App\Models\User;
use DataTables;
use Exception;
use App\Helper\Helper;

class Profili extends Controller
{

    // Rikthen view per te pare profilin e punonjesit.
    public function riktheViewProfiliPunonjesi($punonjesid) {

        try {

            $punonjes = DB::table('users')
                ->join('para_qytetet', 'para_qytetet.id', '=', 'users.id_qyteti')
                ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
                ->select('users.*', 'para_qytetet.qyteti', 'model_has_roles.role_id', 'roles.desc')
                ->where([
                    ['users.id_admin', '=', Helper::getIdAdmin()],
                    ['model_has_roles.role_id', '!=', 1],
                    ['model_has_roles.role_id', '!=', 2],
                    ['model_has_roles.role_id', '!=', 3],
                    ['model_has_roles.role_id', '!=', 4],
                    ['users.delete','=', false],
                    ['users.id', '=', $punonjesid]
                ])
                ->first();

            if ($punonjes == null) {
                return back()->with('info', __('perkthime.nukkeniaksesperketerol'));
            }

            $rolet = DB::table('roles')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->get();

            $qytetet = DB::table('para_qytetet')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['delete', '=', false]
                ])
                ->get();

            $menyra_pageses = DB::table('para_tip_pagese')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['delete', '=', false]
                ])
                ->get();

            $konfigurimet = DB::table('para_konfigurimet')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->get();

            $llogaritebankare = DB::table('para_llogaria_bankare')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'para_llogaria_bankare.id_monedha')
                ->select('para_llogaria_bankare.*', 'para_monedhat.kodi')
                ->where([
                    ['para_llogaria_bankare.id_admin', '=', Helper::getIdAdmin()],
                    ['para_llogaria_bankare.delete', '=', false]
                ])
                ->get();

            return view('punonjesit.profili', compact('punonjes', 'qytetet', 'menyra_pageses', 'rolet', 'konfigurimet', 'llogaritebankare'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
        
    }

    // Merr per listim faturat hyrese per tek profili i nje punonjesi.
    public function merrFaturatHyrese($idpunonjes, $startdata, $enddata, $gjendja) {

        try {

            $perdorues = Auth::user();

            return DataTables::of(
                FatureHyrese::
                    leftJoin('users as furnitor', 'furnitor.id', '=', 'faturat_hyrese.id_funitori')
                    ->join('para_monedhat', 'para_monedhat.id', '=', 'faturat_hyrese.id_monedhe')
                    ->leftJoin('faturat_hyrse_transaksione', 'faturat_hyrse_transaksione.id_fature', '=', 'faturat_hyrese.id')
                    ->select(DB::raw('SUM(faturat_hyrse_transaksione.vlera) as vlerapaguar'),'faturat_hyrese.id','faturat_hyrese.numer_fature','faturat_hyrese.created_at','faturat_hyrese.data_fatures', 'faturat_hyrese.id_gjendje', 'faturat_hyrese.total', 'faturat_hyrese.nentotal_patvsh', 'faturat_hyrese.nentotal', 'faturat_hyrese.transporti', 'faturat_hyrese.zbritja_ekstra', 'furnitor.emer as emerfurnitor', 'furnitor.mbiemer as mbiemerfurnnitor', 'para_monedhat.kodi', 'faturat_hyrese.shenime')
                    ->groupBy('faturat_hyrese.id','faturat_hyrese.numer_fature','faturat_hyrese.created_at','faturat_hyrese.data_fatures','faturat_hyrese.total', 'faturat_hyrese.nentotal_patvsh', 'faturat_hyrese.nentotal', 'faturat_hyrese.transporti', 'faturat_hyrese.zbritja_ekstra', 'faturat_hyrese.id_gjendje', 'furnitor.emer', 'furnitor.mbiemer', 'para_monedhat.kodi', 'faturat_hyrese.shenime')
                    ->where([
                        ['faturat_hyrese.id_admin', '=', Helper::getIdAdmin()],
                        ['faturat_hyrese.data_fatures', '>=', $startdata],
                        ['faturat_hyrese.data_fatures', '<=', $enddata],
                        $gjendja != 0 ? ['faturat_hyrese.id_gjendje', '=', $gjendja] : ['faturat_hyrese.id_gjendje', '!=', $gjendja],
                        ['faturat_hyrese.id_punonjesi', '=', $idpunonjes],
                        ['faturat_hyrese.delete','=', false]
                    ])
                )
                ->filterColumn('furnitorfilter', function($query, $keyword) {
                    $query->where('furnitor.emer', 'LIKE', ["%{$keyword}%"])
                        ->orWhere('furnitor.mbiemer', 'LIKE', ["%{$keyword}%"]);
                })
                ->addColumn('furnitori', function($row) {
                    return $row->emerfurnitor.' '.$row->mbiemerfurnnitor;
                })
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
                    if ($perdorues->can('listofaturathyrese')) {
                        $privilegje .= '
                            <a href="javascript:;"
                                class="btn btn-sm btn-info"
                                onclick="printoFaturenHyrese('."'". $row->id ."'".')"
                                data-toggle="tooltip"
                                data-original-title="'.__('perkthime.tltprintofaturen').'">
                                <i class="fa fa-print"></i>
                            </a>
                        ';
                    }
                    if ($perdorues->can('paguajfaturenhyrese') && $row->id_gjendje == 1 || $row->id_gjendje == 2) {
                        $privilegje .= '
                            <a href="javascript:;"
                                class="btn btn-sm btn-primary"
                                onclick="paguajFaturenHyrese('."'". $row->id ."'".')"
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
                                onclick="anulloFaturenHyrese('."'". $row->id ."'".')"
                                data-toggle="tooltip" data-original-title="'.__('perkthime.tltanullofaturen').'">
                                <i class="far fa-window-close"></i>
                            </a>
                        ';
                    }
                    if ($perdorues->can('riktheanullimhyrese') && $row->id_gjendje == 4) {
                        $privilegje .= '
                            <a href="javascript:;"
                                class="btn btn-sm btn-info"
                                onclick="riktheFaturenEAnuluarHyrese('."'". $row->id ."'".')"
                                data-toggle="tooltip" data-original-title="'.__('perkthime.tltriktheftr').'">
                                <i class="fas fa-exchange-alt"></i>
                            </a>
                        ';
                    }
                    if ($perdorues->can('fshijfaturenhyrese') && $row->id_gjendje == 1) {
                        $privilegje .= '
                            <a href="javascript:;" 
                                class="btn btn-sm btn-danger"
                                onclick="fshijFaturenHyrese('."'". $row->id ."'".')"
                                data-toggle="tooltip" data-original-title="'.__('perkthime.tltfshijfaturen').'">
                                <i class="fa fa-trash"></i>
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
                ->rawColumns(['action', 'furnitori', 'gjendja', 'shumatotale', 'shumapaguar', 'nentotalipatvsh', 'nentotalimetvsh', 'kostotransporti', 'zbritjeextra', 'datakrijimit', 'tabeleArtikujt'])
                ->toJson();

        } catch (Exception $err) {
            return [];
        }
    }

    // Merr per listim faturat dalese per tek profili i nje punonjesi.
    public function merrFaturatDalese($idpunonjes, $startdata, $enddata, $gjendja) {

        try {

            $perdorues = Auth::user();
            return DataTables::of(
                FatureDalese::
                leftJoin('users as klienti', 'klienti.id', '=', 'faturat_dalese.id_klienti')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'faturat_dalese.id_monedhe')
                ->leftJoin('faturat_dalse_transaksione', 'faturat_dalse_transaksione.id_fature', '=', 'faturat_dalese.id')
                ->select(DB::raw('SUM(faturat_dalse_transaksione.vlera) as vlerapaguar'),'faturat_dalese.id','faturat_dalese.numer_fature','faturat_dalese.created_at','faturat_dalese.data_fatures','faturat_dalese.total', 'faturat_dalese.nentotal_patvsh', 'faturat_dalese.nentotal', 'faturat_dalese.transporti', 'faturat_dalese.zbritja_ekstra','faturat_dalese.id_gjendje', 'klienti.emer as emerklienti', 'klienti.mbiemer as mbiemerklienti', 'para_monedhat.kodi', 'faturat_dalese.shenime')
                ->groupBy('faturat_dalese.id','faturat_dalese.numer_fature','faturat_dalese.created_at','faturat_dalese.data_fatures','faturat_dalese.total', 'faturat_dalese.nentotal_patvsh', 'faturat_dalese.nentotal', 'faturat_dalese.transporti', 'faturat_dalese.zbritja_ekstra', 'klienti.emer', 'klienti.mbiemer', 'faturat_dalese.id_gjendje', 'para_monedhat.kodi', 'faturat_dalese.shenime')
                ->where([
                    ['faturat_dalese.id_admin', '=', Helper::getIdAdmin()],
                    ['faturat_dalese.data_fatures', '>=', $startdata],
                    ['faturat_dalese.data_fatures', '<=', $enddata],
                    $gjendja != 0 ? ['faturat_dalese.id_gjendje', '=', $gjendja] : ['faturat_dalese.id_gjendje', '!=', $gjendja],
                    ['faturat_dalese.id_punonjesi', '=', $idpunonjes],
                    ['faturat_dalese.delete', '=', false]
                ])
            )
            ->filterColumn('klientfilter', function($query, $keyword) {
                $query->where('klienti.emer', 'LIKE', ["%{$keyword}%"])
                    ->orWhere('klienti.mbiemer', 'LIKE', ["%{$keyword}%"]);
            })
            ->addColumn('action', function($row) use($perdorues) {
                $privilegje = '';
                if ($perdorues->can('listofaturatdalese')) {
                    $privilegje .= '
                        <a href="/klientet/shikofaturen/'. $row->id .' "
                            class="btn btn-sm btn-success"
                            data-toggle="tooltip"
                            data-original-title="'.__('perkthime.tltshikofaturen').'">
                            <i class="far fa-eye"></i>
                        </a>
                    ';
                }
                if ($perdorues->can('listofaturatdalese')) {
                    $privilegje .= '
                        <a href="javascript:;"
                            class="btn btn-sm btn-info"
                            onclick="printoFaturenDalese('."'". $row->id ."'".')"
                            data-toggle="tooltip"
                            data-original-title="'.__('perkthime.tltprintofaturen').'">
                            <i class="fa fa-print"></i>
                        </a>
                    ';
                }
                if ($perdorues->can('paguajfaturendalese') && $row->id_gjendje == 1 || $row->id_gjendje == 2) {
                    $privilegje .= '
                        <a href="javascript:;"
                            class="btn btn-sm btn-primary"
                            onclick="paguajFaturenDalese('."'". $row->id ."'".')"
                            data-toggle="tooltip"
                            data-original-title="'.__('perkthime.tltpaguajftr').'">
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
                            onclick="anulloFaturenDalese('."'". $row->id ."'".')"
                            data-toggle="tooltip" data-original-title="'.__('perkthime.tltanullofaturen').'">
                            <i class="far fa-window-close"></i>
                        </a>
                    ';
                }
                if ($perdorues->can('riktheanullimdalese') && $row->id_gjendje == 4) {
                    $privilegje .= '
                        <a href="javascript:;"
                            class="btn btn-sm btn-warning"
                            onclick="riktheFaturenEAnuluarDalese('."'". $row->id ."'".')"
                            data-toggle="tooltip" data-original-title="'.__('perkthime.tltriktheftr').'">
                            <i class="fas fa-exchange-alt"></i>
                        </a>
                    ';
                }
                if ($perdorues->can('fshijfaturendalese') && $row->id_gjendje == 1) {
                    $privilegje .= '
                        <a href="javascript:;" 
                            class="btn btn-sm btn-danger"
                            onclick="fshijFaturenDalese('."'". $row->id ."'".')"
                            data-toggle="tooltip" data-original-title="'.__('perkthime.tltfshijfaturen').'">
                            <i class="fa fa-trash"></i>
                        </a>
                    ';
                }
                return $privilegje;
            })
            ->addColumn('klienti', function($row) {
                $privilegje = '';
                $privilegje .=  ''.$row->emerklienti.' '.$row->mbiemerklienti.'';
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
            ->rawColumns(['action', 'klienti', 'shumatotale', 'shumapaguar', 'nentotalipatvsh', 'nentotalimetvsh', 'kostotransporti', 'zbritjeextra', 'gjendja', 'shumapaguar', 'datakrijimit', 'tabeleArtikujt'])
            ->toJson();
        } catch (Exception $err) {
            return [];
        }
    }

    // Perditeson profilin e nje punonjesi.
    public function perditesoProfilin(Request $request) {

        $request->validate([
            'id' => 'required|integer',
            'emer' => 'required',
            'mbiemer'=> 'required',
            'id_role' => 'required|integer',
            'id_qyteti'=> 'required|integer'
        ]);

        try {

            DB::beginTransaction();
            DB::table('users')
            ->where('id', $request->id)
            ->where('id_admin', '=', Helper::getIdAdmin())
            ->update([
                'emer' => $request->emer,
                'mbiemer' => $request->mbiemer,
                'id_qyteti' => $request->id_qyteti,
                'adresa' => $request->adresa,
                'lagja' => $request->lagja,
                'rruga' => $request->rruga,
                'telefon' => $request->telefon,
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            DB::table('model_has_roles')
            ->where('model_id', $request->id)
            ->delete();

            $user = User::find($request->id);
            $user->assignRole($request->id_role);
            DB::commit();
            return back()->with('mesazh', __('perkthime.updatemsgop'));

        } catch (Exception $err) {
            DB::rollBack();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Perditeso te dhenat e aksesit.
    public function perditesoAksesin(Request $request) {

        $request->validate([
            'username' => 'required',
            'email'=> 'required',
            'id' => 'required|integer'
        ]);

        try {

            $hasExistUsername = User::where([
                ['username', '=', $request->username],
                ['id', '!=', $request->id]
            ])->count();
            
            if ($hasExistUsername > 0) {
                return back()->with('info', __('perkthime.existpononjesusername'));
            }

            $hasExistEmail = User::where([
                ['email', '=', $request->email],
                ['id', '!=', $request->id]
            ])->count();

            if ($hasExistEmail > 0) {
                return back()->with('info', __('perkthime.existpononjesemail'));
            }

            if ($request->lejopasword) {
                DB::table('users')
                ->where('id', $request->id)
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->update([
                    'username' => $request->username,
                    'email' => $request->email,
                    'password'=> Hash::make($request->password),
                    'updated_at' => date('Y-m-d H:i:s')
                ]);
            } else {
                DB::table('users')
                ->where('id', $request->id)
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->update([
                    'username' => $request->username,
                    'email' => $request->email,
                    'updated_at' => date('Y-m-d H:i:s')
                ]);
            }

            return back()->with('mesazh', __('perkthime.updatemsgopakses'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

}
