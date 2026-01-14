<?php

namespace App\Http\Controllers\Magazina;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use App\Helper\Helper;
use Exception;
use Carbon\Carbon;

class Magazina extends Controller
{

    // Shiko gjendjen e magazines
    function gjendjeMagazineView() {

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

            return view('magazina.gjendja_magazines', compact('dyqanet'));
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Merr artikujt per gjendjen e magazines datatable
    function gjendjeMagazine($idDyqani) {
        
        try {

            $perdorues = Auth::user();
            return DataTables::of(
                DB::table('artikujt')
                ->join('artikuj_dyqane', 'artikuj_dyqane.id_artikulli', '=', 'artikujt.id')
                ->join('artikuj_njesi_matese', 'artikuj_njesi_matese.id', '=', 'artikujt.id_njesi_matese_shitje')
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
                    'artikujt_kategori.kategoria',
                    'artikujt.artikulli',
                    'artikujt.pershkrimi',
                    'artikuj_njesi_matese.njesia',
                    'sasiaHyrje.sasiaHyrje',
                    'sasiaDalje.sasiaDalje',
                    'sasiaShitje.sasiaShitje',
                    'sasiaBlerje.sasiaBlerje'
                )
            )
            ->addColumn('sasiaGjendje', function($row) use($perdorues) {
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
                $privilegje = '';
                if ($sasiaGjendje > 0) {
                    $privilegje .=  '<span class="statusfature2">'.$sasiaGjendje.'</span>';
                } else if($sasiaGjendje == 0) {
                    $privilegje .=  '<span class="statusfature3">'.$sasiaGjendje.'</span>';
                } else if($sasiaGjendje < 0) {
                    $privilegje .=  '<span class="statusfature1">'.$sasiaGjendje.'</span>';
                }
                
                return $privilegje;
            })
            ->addColumn('totaliHyrjeve', function($row) use($perdorues) {
                $sasiaHyrje = 0;
                if ($row->sasiaHyrje == null) {
                    $sasiaHyrje = 0;
                } else {
                    $sasiaHyrje = $row->sasiaHyrje;
                }
                $sasiaBlerje = 0;
                if ($row->sasiaBlerje == null) {
                    $sasiaBlerje = 0;
                } else {
                    $sasiaBlerje = $row->sasiaBlerje;
                }

                $privilegje = '';
                $privilegje .=  ''.$sasiaHyrje + $sasiaBlerje.'';
                return $privilegje;
            })
            ->addColumn('totaliDaljeve', function($row) use($perdorues) {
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
                $privilegje = '';
                $privilegje .=  ''.$sasiaDalje + $sasiaShitje.'';
                return $privilegje;
            })
            ->addColumn('action', function($row) use($perdorues) {
                $privilegje = '';
                if ($perdorues->can('futjemagazine')) {
                    $privilegje .= '
                        <a href="javascript:;"
                            class="btn btn-sm btn-success"
                            onclick="shtoSasi('."'". $row->id ."'".')"
                            data-toggle="tooltip"
                            data-original-title="'.__('perkthime.tltfshtosasiart').'"
                        >
                            <i class="fas fa-plus-circle"></i>
                        </a>
                    ';
                }
                if ($perdorues->can('heqjemagazine')) {
                    $privilegje .= '
                        <a href="javascript:;" 
                            class="btn btn-sm btn-dark"
                            onclick="hiqSasi('."'". $row->id ."'".')"
                            data-toggle="tooltip"
                            data-original-title="'.__('perkthime.tltfhiqsasiart').'"
                        >
                            <i class="fas fa-minus-circle"></i>
                        </a>
                    ';
                }
                if ($perdorues->can('rishikimmagazine')) {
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
                    $privilegje .= '
                        <a href="javascript:;" 
                            class="btn btn-sm btn-info"
                            onclick="rishikoSasine(
                                '."'". $row->id ."'".',
                                '."'". $sasiaGjendje ."'".'
                            )"
                            data-toggle="tooltip"
                            data-original-title="'.__('perkthime.tltfrishikimsasiart').'"
                        >
                            <i class="fa fa-reply-all"></i>
                        </a>
                    ';
                }
                if ($perdorues->can('transferomagazinen')) {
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
                    $privilegje .= '
                        <a href="javascript:;" 
                            class="btn btn-sm btn-secondary"
                            onclick="transferoGjendjenArtikullit(
                                '."'". $row->id ."'".',
                                '."'". $sasiaGjendje ."'".'
                            )"
                            data-toggle="tooltip"
                            data-original-title="'.__('perkthime.tlttransferomagazinen').'"
                        >
                            <i class="fa fa-share"></i>
                        </a>
                    ';
                }
                return $privilegje;
            })
            ->rawColumns(['action', 'sasiaGjendje', 'totaliHyrjeve', 'totaliDaljeve'])
            ->toJson();
        } catch(Exception $e) {
            return [];
        }

    }

    // Merr historikun e blerje shitjeve te artikujve.
    public function shitjeBlerjeMagazine($idDyqani, $startdata, $enddata, $tipi) {

        try {

            $perdorues = Auth::user();
            $faturatHyreseArtikuj = DB::table('artikujt')
            ->join('faturat_hyrse_artikuj', 'faturat_hyrse_artikuj.id_artikulli', '=', 'artikujt.id')
            ->join('faturat_hyrese', 'faturat_hyrese.id', '=', 'faturat_hyrse_artikuj.id_fature')
            ->join('para_monedhat', 'faturat_hyrese.id_monedhe', '=', 'para_monedhat.id')
            ->join('artikuj_njesi_matese', 'artikuj_njesi_matese.id', '=', 'artikujt.id_njesi_matese_shitje')
            ->where([
                ['faturat_hyrse_artikuj.id_admin', '=', Helper::getIdAdmin()],
                ['faturat_hyrse_artikuj.id_dyqani', '=', $idDyqani],
                ['faturat_hyrse_artikuj.created_at', '>=', Carbon::parse($startdata)->addHour(0)],
                ['faturat_hyrse_artikuj.created_at', '<=', Carbon::parse($enddata)->addHour(23)],
                ['faturat_hyrse_artikuj.delete', '=', false],
                $tipi == 1 || $tipi == 0 ? ['faturat_hyrse_artikuj.id', '!=', 0] : ['faturat_hyrse_artikuj.id', '=', 0]
            ])
            ->select(
                'artikujt.id',
                'faturat_hyrse_artikuj.sasia',
                'faturat_hyrse_artikuj.cmimi',
                'faturat_hyrse_artikuj.total_artikull',
                'artikujt.artikulli',
                'faturat_hyrse_artikuj.created_at',
                'artikuj_njesi_matese.njesia',
                'para_monedhat.kodi'
            )
            ->selectRaw("1 AS tipi");

            $FaturatDaleseArtikuj = DB::table('artikujt')
            ->join('faturat_dalese_artikuj', 'faturat_dalese_artikuj.id_artikulli', '=', 'artikujt.id')
            ->join('faturat_dalese', 'faturat_dalese.id', '=', 'faturat_dalese_artikuj.id_fature')
            ->join('para_monedhat', 'faturat_dalese.id_monedhe', '=', 'para_monedhat.id')
            ->join('artikuj_njesi_matese', 'artikuj_njesi_matese.id', '=', 'artikujt.id_njesi_matese_shitje')
            ->where([
                ['faturat_dalese_artikuj.id_admin', '=', Helper::getIdAdmin()],
                ['faturat_dalese_artikuj.id_dyqani', '=', $idDyqani],
                ['faturat_dalese_artikuj.created_at', '>=', Carbon::parse($startdata)->addHour(0)],
                ['faturat_dalese_artikuj.created_at', '<=', Carbon::parse($enddata)->addHour(23)],
                ['faturat_dalese_artikuj.delete', '=', false],
                $tipi == 2 || $tipi == 0 ? ['faturat_dalese_artikuj.id', '!=', 0] : ['faturat_dalese_artikuj.id', '=', 0]
            ])
            ->select(
                'artikujt.id',
                'faturat_dalese_artikuj.sasia',
                'faturat_dalese_artikuj.cmimi',
                'faturat_dalese_artikuj.total_artikull',
                'artikujt.artikulli',
                'faturat_dalese_artikuj.created_at',
                'artikuj_njesi_matese.njesia',
                'para_monedhat.kodi'
            )
            ->selectRaw("2 AS tipi");

            return DataTables::of(
                $faturatHyreseArtikuj->unionAll($FaturatDaleseArtikuj)
                ->orderBy('created_at', 'desc')
            )
            ->filterColumn('artikullifilter', function($query, $keyword) {
                $query->where('artikulli', 'LIKE', ["%{$keyword}%"]);
            })
            ->addColumn('tipi', function($row){
                if($row->tipi == 1) {
                    return '<span class="artikull_dhenie">'.__('perkthime.blerje').'</span>';
                } else {
                    return '<span class="artikull_rikthim">'.__('perkthime.shitje').'</span>';
                }
            })
            ->addColumn('sasia', function($row){
                return $row->sasia. " " .$row->njesia;
            })
            ->addColumn('cmimi', function($row){
                return $row->cmimi. " " .$row->kodi;
            })
            ->addColumn('totali', function($row){
                return $row->total_artikull. " " .$row->kodi;
            })
            ->rawColumns(['tipi', 'sasia', 'cmimi', 'totali'])
            ->toJson();
        } catch(Exception $e) {
            return [];
        }
    }

    // konfirmion sasine per heqjen.
    function confirmoSasine($sasia, $idarikulli, $iddyqani) {

        try {

            $sasiakalkuluar = DB::table('artikujt')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['id', '=', $idarikulli],
                    ['delete', '=', 0]
                ])
                ->leftJoinSub(
                    DB::table('artikuj_hyrje_dalje')
                    ->where('id_dyqani', '=', $iddyqani)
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
                    ->where('id_dyqani', '=', $iddyqani)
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
                    ->where('id_dyqani', '=', $iddyqani)
                    ->where('delete', false)
                    ->select('id_artikulli', DB::raw('sum(sasia) as sasiaShitje'))
                    ->groupBy('id_artikulli'),
                    'sasiaShitje', function ($join) {
                        $join->on('artikujt.id', '=', 'sasiaShitje.id_artikulli');
                    }
                )
                ->leftJoinSub(
                    DB::table('faturat_hyrse_artikuj')
                    ->where('id_dyqani', '=', $iddyqani)
                    ->where('delete', false)
                    ->select('id_artikulli', DB::raw('sum(sasia) as sasiaBlerje'))
                    ->groupBy('id_artikulli'),
                    'sasiaBlerje', function ($join) {
                        $join->on('artikujt.id', '=', 'sasiaBlerje.id_artikulli');
                    }
                )
                ->first();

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

            if ($sasiaHyrje + $sasiaBlerje - $sasiaDalje - $sasiaShitje - $sasia >= 0) {                
                return 1;
            } else {
                return 0;
            }

        } catch(Exception $e) {
            return [];
        }
    }

    // Merr gjendjen e nje artikulli per ta perdorur tek rishikimi ne grup.
    function merrGjendjenENjeArtikulli($idArtikulli, $idDyqani) {

        try {

            $sasiakalkuluar = DB::table('artikujt')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['id', '=', $idArtikulli],
                    ['delete', '=', 0]
                ])
                ->leftJoinSub(
                    DB::table('artikuj_hyrje_dalje')
                    ->where('id_tipi', 1)
                    ->where('id_dyqani', '=', $idDyqani)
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
                    ->where('id_dyqani', '=', $idDyqani)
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
                    ->where('id_dyqani', '=', $idDyqani)
                    ->select('id_artikulli', DB::raw('sum(sasia) as sasiaShitje'))
                    ->groupBy('id_artikulli'),
                    'sasiaShitje', function ($join) {
                        $join->on('artikujt.id', '=', 'sasiaShitje.id_artikulli');
                    }
                )
                ->leftJoinSub(
                    DB::table('faturat_hyrse_artikuj')
                    ->where('delete', false)
                    ->where('id_dyqani', '=', $idDyqani)
                    ->select('id_artikulli', DB::raw('sum(sasia) as sasiaBlerje'))
                    ->groupBy('id_artikulli'),
                    'sasiaBlerje', function ($join) {
                        $join->on('artikujt.id', '=', 'sasiaBlerje.id_artikulli');
                    }
                )
                ->first();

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

           return $sasiaHyrje + $sasiaBlerje - $sasiaDalje - $sasiaShitje;

        } catch(Exception $e) {
            return [];
        }
    }
}
