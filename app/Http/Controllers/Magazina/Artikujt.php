<?php

namespace App\Http\Controllers\Magazina;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Helper\Helper;
use Maatwebsite\Excel\Facades\Excel;
use App\LaravelExcel\Magazina\ExportShembullImportiArtikujsh;
use App\LaravelExcel\MerrTeDhenatExcel;
// Modelet.
use App\Models\Magazina\Dyqani;
use App\Models\Parametrat\Monedha;
use App\Models\Parametrat\Tvsh;
use App\Models\Parametrat\NjesiaMatese;
use App\Models\Parametrat\KategoriArtikuj;
use App\Models\Magazina\Artikulli;

use Yajra\DataTables\Facades\DataTables;
use Exception;

class Artikujt extends Controller
{

    // Rikthen view per te krijuar artikuj.
    public function krijoArtikull(Request $request) {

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

            return view('magazina/artikujt', compact('dyqanet', 'njesite_matese', 'artikujt_kategori', 'monedhat', 'tvshte'));
            
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Shton nje artikull ne sitem.
    function shtoArtikull(Request $request) {

        $request->validate([
            'iddyqanet.*' => 'required|min:1',
            'id_njesi_matese_furnizim' => 'required|integer',
            'id_tvsh' => 'required|integer',
            'id_njesi_matese_shitje' => 'required|integer',
            'id_tipi' => 'required|integer',
            'cmimi_ref_dalje' => 'required',
            'cmimi_ref_hyrje' => 'required',
            'id_monedha' => 'required|integer',
            'maredhenja' => 'required|integer',
            'artikulli' => 'required'
        ]);
        
        try {

            DB::beginTransaction();
            $idArtikulli = DB::table('artikujt')->insertGetId([
                'id_admin' => Helper::getIdAdmin(),
                'id_tvsh' => $request->id_tvsh,
                'id_kategorie' => $request->id_kategorie,
                'id_njesi_matese_furnizim' => $request->id_njesi_matese_furnizim,
                'id_njesi_matese_shitje' => $request->id_njesi_matese_shitje,
                'cmimi_ref_dalje' => $request->cmimi_ref_dalje,
                'cmimi_ref_hyrje' => $request->cmimi_ref_hyrje,
                'id_monedha' => $request->id_monedha,
                'id_tipi' => $request->id_tipi,
                'maredhenja' => $request->maredhenja,
                'artikulli' => $request->artikulli,
                'barkodi' => $request->barkodi,
                'pershkrimi'=> $request->pershkrimi            
            ]);

            foreach ($request->iddyqanet as $idDyqani) {
                DB::table('artikuj_dyqane')->insert([
                    'id_admin' => Helper::getIdAdmin(),
                    'id_dyqani' => $idDyqani,
                    'id_artikulli' => $idArtikulli
                ]);
            }

            DB::commit();
            return back()->with('mesazh', __('perkthime.suksesmsgart'));

        } catch (Exception $err) {
            DB::rollBack();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Liston artikujt datatables.
    public function merrArtikujt($idDyqani) {

        try {

            $perdorues = Auth::user();
            return DataTables::of(
                Artikulli::
                join('artikuj_dyqane', 'artikuj_dyqane.id_artikulli', '=', 'artikujt.id')
                ->join('para_tvsh', 'para_tvsh.id', '=', 'artikujt.id_tvsh')
                ->leftJoin('artikujt_kategori', 'artikujt_kategori.id', '=', 'artikujt.id_kategorie')
                ->join('artikuj_njesi_matese as artikuj_njesi_matese_furnizim', 'artikuj_njesi_matese_furnizim.id', '=', 'artikujt.id_njesi_matese_furnizim')
                ->join('artikuj_njesi_matese as artikuj_njesi_matese_shitje', 'artikuj_njesi_matese_shitje.id', '=', 'artikujt.id_njesi_matese_shitje')
                ->join('para_monedhat', 'para_monedhat.id', '=', 'artikujt.id_monedha')
                ->select(
                    'artikujt.id',
                    'artikujt.id_njesi_matese_furnizim',
                    'artikujt.id_njesi_matese_shitje',
                    'artikujt.id_monedha',
                    'para_tvsh.kodi as koditvsh',
                    'para_tvsh.vlera as vleratvsh',
                    'artikujt.id_kategorie',
                    'artikujt.id_tipi',
                    'artikujt.artikulli',
                    'artikujt.cmimi_ref_dalje',
                    'artikujt.cmimi_ref_hyrje',
                    'artikujt.maredhenja',
                    'artikujt.barkodi',
                    'artikujt.pershkrimi',
                    'artikujt.created_at',
                    'para_monedhat.monedha',
                    'para_monedhat.kodi',
                    'artikujt_kategori.kategoria',
                    'artikuj_njesi_matese_furnizim.simboli as njesiamatesefurnizim',
                    'artikuj_njesi_matese_shitje.simboli as njesiamateseshitje'
                )
                ->where([
                    $idDyqani == 0 ? ['artikuj_dyqane.id_dyqani', '!=', $idDyqani] : ['artikuj_dyqane.id_dyqani', '=', $idDyqani],
                    ['artikujt.id_admin', '=', Helper::getIdAdmin()],
                    ['artikujt.delete', '=', false]
                ])
                ->groupBy(
                    'artikujt.id',
                    'artikujt.id_monedha',
                    'koditvsh',
                    'vleratvsh',
                    'artikujt.id_kategorie',
                    'artikujt.id_tipi',
                    'artikujt.id_njesi_matese_furnizim',
                    'artikujt.id_njesi_matese_shitje',
                    'artikujt.artikulli',
                    'artikujt.cmimi_ref_dalje',
                    'artikujt.cmimi_ref_hyrje',
                    'artikujt.maredhenja',
                    'artikujt.barkodi',
                    'artikujt.created_at',
                    'artikujt.pershkrimi',
                    'para_monedhat.monedha',
                    'para_monedhat.kodi',
                    'artikujt_kategori.kategoria',
                    'njesiamatesefurnizim',
                    'njesiamateseshitje'
                )
            )
            ->addColumn('dyqanet', function($row){
                $dyqanet = $row->dyqaneArtikuj()->with('dyqani')->get();
                $merrDyqanet = "";
                foreach ($dyqanet as $dyqani) {
                    $merrDyqanet.= '<span class="badge badge-primary">'.$dyqani->dyqani->dyqani.'</span>';
                }
                return $merrDyqanet;
            })
            ->addColumn('tvshja', function($row){
                return $row->vleratvsh ."% - ". $row->koditvsh;
            })
            ->addColumn('tipiartikullit', function($row){
                $tipiartikullit = "";
                if ($row->id_tipi == 1) {
                    $tipiartikullit = __('perkthime.tipiartikullitprodukt');
                } else if($row->id_tipi == 2) {
                    $tipiartikullit = __('perkthime.tipiartikullitrecete');
                } else if($row->id_tipi == 3) {
                    $tipiartikullit = __('perkthime.tipiartikullitsherbim');
                } else if($row->id_tipi == 4) {
                    $tipiartikullit = __('perkthime.tipiartikullitinvestim');
                }
                return $tipiartikullit;
            })
            ->addColumn('action', function($row) use($perdorues) {
                $dyqanet = $row->dyqaneArtikuj()->with('dyqani')->get();
                $merrDyqanetId = collect();
                foreach ($dyqanet as $dyqani) {
                    $merrDyqanetId->push($dyqani->dyqani->id);
                }

                $privilegje = '';
                if ($perdorues->can('perditesoartikull')) {
                    $privilegje .= '
                        <a href="javascript:;"
                            class="btn btn-sm btn-warning"
                            onclick="editoArtikullin(
                                '."'". $row->id ."'".',
                                '."'". $row->artikulli ."'".',
                                '."'". $row->id_kategorie ."'".',
                                '."'". $row->id_monedha ."'".',
                                '."'". $row->id_tipi ."'".',
                                '."'". $row->id_njesi_matese_furnizim ."'".',
                                '."'". $row->id_njesi_matese_shitje ."'".',
                                '."'". $row->cmimi_ref_dalje ."'".',
                                '."'". $row->cmimi_ref_hyrje ."'".',
                                '."'". $row->maredhenja ."'".',
                                '."'". $row->barkodi ."'".',
                                '."'". $row->pershkrimi ."'".',
                                '."'". $merrDyqanetId ."'".'
                            )"
                            data-toggle="tooltip"
                            data-original-title="'.__('perkthime.tltperditesoart').'">
                            <i class="far fa-edit"></i>                               
                        </a>
                    ';
                }
                if ($perdorues->can('fshijartikull')) {
                    $privilegje .= '
                        <a href="javascript:;" 
                            class="btn btn-sm btn-danger"
                            onclick="fshijArtikullin(
                                '."'". $row->id ."'".'
                                )"
                                data-toggle="tooltip" data-original-title="'.__('perkthime.tltfshijbtnart').'">
                            <i class="far fa-trash-alt"></i>   
                        </a>
                    ';
                }
                if ($perdorues->can('futjemagazine')) {
                    $privilegje .= '
                        <a href="javascript:;" 
                            class="btn btn-sm btn-success"
                            onclick="shtoSasi(
                                '."'". $row->id ."'".',
                                '."'". $merrDyqanetId ."'".'
                            )"
                            data-toggle="tooltip" data-original-title="'.__('perkthime.tltfshtosasiart').'">
                            <i class="fas fa-plus-circle"></i> 
                        </a>
                    ';
                }
                if ($perdorues->can('heqjemagazine')) {
                    $privilegje .= '
                        <a href="javascript:;" 
                            class="btn btn-sm btn-dark"
                            onclick="hiqSasi(
                                '."'". $row->id ."'".',
                                '."'". $merrDyqanetId ."'".'
                            )"
                            data-toggle="tooltip"
                            data-original-title="'.__('perkthime.tltfhiqsasiart').'">
                            <i class="fas fa-minus-circle"></i>
                        </a>
                    ';
                }
                if ($perdorues->can('lexogjendjemagazine')) {
                    $privilegje .= '
                        <a href="javascript:;" 
                            class="btn btn-sm btn-info"
                            onclick="historikuLevizjeve('."'". $row->id ."'".')"
                            data-toggle="tooltip" data-original-title="'.__('perkthime.tltshikohistorikun').'">
                            <i class="fa fa-bars"></i>
                        </a>';
                }
                return $privilegje;
            })
            ->rawColumns(['action', 'dyqanet', 'tipiartikullit'])
            ->toJson();
        } catch(Exception $e) {
            return [];
        }
    }

    // Perditeson nje artikull.
    function perditesoArtikull(Request $request) {

        $request->validate([
            'iddyqanet.*' => 'required|min:1',
            'idartikull' => 'required|integer',
            'id_tvsh' => 'required|integer',
            'id_njesi_matese_furnizim' => 'required|integer',
            'id_njesi_matese_shitje' => 'required|integer',
            'cmimi_ref_dalje' => 'required',
            'cmimi_ref_hyrje' => 'required',
            'id_monedha' => 'required|integer',
            'id_tipi' => 'required|integer',
            'maredhenja' => 'required|integer',
            'artikulli' => 'required'
        ]);

        try {

            DB::beginTransaction();
            DB::table('artikujt')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->where('id', $request->idartikull)
                ->update([
                    'id_tvsh' => $request->id_tvsh,
                    'id_kategorie' => $request->id_kategorie,
                    'id_njesi_matese_furnizim' => $request->id_njesi_matese_furnizim,
                    'id_njesi_matese_shitje' => $request->id_njesi_matese_shitje,
                    'cmimi_ref_dalje' => $request->cmimi_ref_dalje,
                    'cmimi_ref_hyrje' => $request->cmimi_ref_hyrje,
                    'id_monedha' => $request->id_monedha,
                    'id_tipi' => $request->id_tipi,
                    'maredhenja' => $request->maredhenja,
                    'artikulli' => $request->artikulli,
                    'barkodi' => $request->barkodi,
                    'pershkrimi'=> $request->pershkrimi
                ]
            );

            DB::table('artikuj_dyqane')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->where('id_artikulli', $request->idartikull)
                ->delete();

            foreach ($request->iddyqanet as $idDyqani) {
                DB::table('artikuj_dyqane')->insert([
                    'id_admin' => Helper::getIdAdmin(),
                    'id_dyqani' => $idDyqani,
                    'id_artikulli' => $request->idartikull
                ]);
            }

            DB::commit();
            return back()->with('mesazh', __('perkthime.updatemsgart'));
        } catch (Exception $err) {
            DB::rollBack();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Fshin arikullin.
    function fshijArtikull(Request $request) {

        $validated = $request->validate([
            'idartikullperfshirje' => 'required|integer'
        ]);

        try {

            DB::table('artikujt')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->where('id', $request->idartikullperfshirje)
                ->update([
                    'delete' => true
                ]);

            return back()->with('mesazh', __('perkthime.deletemsgart'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Merr artikujt duke i filtruar sipas emrit.
    public function filtroArtikujtMeEmer($emri, $idDyqani) {

        try {
            
            if ($emri != "null") {

                return DB::table('dyqanet')
                    ->join('artikuj_dyqane', 'artikuj_dyqane.id_dyqani', '=', 'dyqanet.id')
                    ->join('artikujt', 'artikujt.id', '=', 'artikuj_dyqane.id_artikulli')
                    ->join('para_tvsh', 'para_tvsh.id', '=', 'artikujt.id_tvsh')
                    ->join('artikuj_njesi_matese as artikuj_njesi_matese_furnizim', 'artikuj_njesi_matese_furnizim.id', '=', 'artikujt.id_njesi_matese_furnizim')
                    ->join('artikuj_njesi_matese as artikuj_njesi_matese_shitje', 'artikuj_njesi_matese_shitje.id', '=', 'artikujt.id_njesi_matese_shitje')
                    ->where([
                        ['dyqanet.id', '=', $idDyqani],
                        ['dyqanet.id_admin', '=', Helper::getIdAdmin()],
                        ['dyqanet.delete', '=', false],
                        ['artikujt.delete', '=', false]
                    ])
                    ->where('artikujt.artikulli', 'LIKE', '%' .$emri. '%')
                    ->orWhere('artikujt.barkodi', 'LIKE', '%' .$emri. '%')
                    ->select('artikujt.*', 'para_tvsh.vlera as vleratvsh', 'artikuj_njesi_matese_furnizim.simboli as njesiamatesefurnizim','artikuj_njesi_matese_shitje.simboli as njeamateseshitje')
                    ->orderBy('created_at', 'DESC')
                    ->limit(5)
                    ->get();
            } else {
                return DB::table('dyqanet')
                    ->join('artikuj_dyqane', 'artikuj_dyqane.id_dyqani', '=', 'dyqanet.id')
                    ->join('artikujt', 'artikujt.id', '=', 'artikuj_dyqane.id_artikulli')
                    ->join('para_tvsh', 'para_tvsh.id', '=', 'artikujt.id_tvsh')
                    ->join('artikuj_njesi_matese as artikuj_njesi_matese_furnizim', 'artikuj_njesi_matese_furnizim.id', '=', 'artikujt.id_njesi_matese_furnizim')
                    ->join('artikuj_njesi_matese as artikuj_njesi_matese_shitje', 'artikuj_njesi_matese_shitje.id', '=', 'artikujt.id_njesi_matese_shitje')
                    ->where([
                        ['dyqanet.id', '=', $idDyqani],
                        ['dyqanet.id_admin', '=', Helper::getIdAdmin()],
                        ['dyqanet.delete', '=', false],
                        ['artikujt.delete', '=', false]
                    ])
                    ->select('artikujt.*', 'para_tvsh.vlera as vleratvsh', 'artikuj_njesi_matese_furnizim.simboli as njesiamatesefurnizim','artikuj_njesi_matese_shitje.simboli as njeamateseshitje')
                    ->orderBy('created_at', 'DESC')
                    ->limit(5)
                    ->get();
            }

        } catch (Exception $err) {
            return [];
        } 

    }

    // Liston nje artikull.
    public function merrNjeArtikull($id) {
       
        try {

            return response()->json( DB::table('artikujt')
                ->join('artikuj_njesi_matese as artikuj_njesi_matese_furnizim', 'artikuj_njesi_matese_furnizim.id', '=', 'artikujt.id_njesi_matese_furnizim')
                ->join('artikuj_njesi_matese as artikuj_njesi_matese_shitje', 'artikuj_njesi_matese_shitje.id', '=', 'artikujt.id_njesi_matese_shitje')
                ->select('artikujt.*', 'artikuj_njesi_matese_furnizim.simboli as njesiamatesefurnizim','artikuj_njesi_matese_shitje.simboli as njeamateseshitje')
                ->where([
                    ['artikujt.id_admin', '=', Helper::getIdAdmin()],
                    ['artikujt.id', '=', $id]
                ])
                ->first()
            );

        } catch (Exception $err) {            
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Shkarkon skedarin shembull per te ngarkuar artikujt me excel.
    public function shkarkoSkedarinShembull() {

        try {
            return Excel::download(new ExportShembullImportiArtikujsh, __('perkthime.shembullimporti').'.xlsx');
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Marrim skedarin excel dhe shtojme artikujt me excel.
    public function shtoArtikujMeExcel(Request $request) {
       
        try {

            $artikujt = Excel::toCollection(new MerrTeDhenatExcel, $request->file('skedari_excel'));

            DB::beginTransaction();
            $artikujtArray = [];
            $artikujtEPaShtuar = "";
            $numriArtikujvePaShtuar = 0;
            $idAdmin = Helper::getIdAdmin();
            
            foreach ($artikujt[0] as $key => $value) {
                if ($key != 0) {
                    $idKategorie = KategoriArtikuj::where('kategoria', $value[9])->where('id_admin', $idAdmin)->value('id');
                    $idMonedha = Monedha::where('kodi', $value[8])->where('id_admin', $idAdmin)->value('id');
                    $idTvsh = Tvsh::where('kodi', $value[2])->where('id_admin', $idAdmin)->value('id');
                    $idNjesiaFurnizim = NjesiaMatese::where('simboli', $value[3])->where('id_admin', $idAdmin)->value('id');
                    $idNjesiaShitje = NjesiaMatese::where('simboli', $value[4])->where('id_admin', $idAdmin)->value('id');
                    $idDyqani = Dyqani::where('dyqani', $value[1])->where('id_admin', $idAdmin)->value('id');

                    if ($idDyqani && $idTvsh && $idNjesiaShitje && $idNjesiaFurnizim && $idMonedha && $value[0] && $value[5] && $value[6] && $value[4]) {

                        $idArtikulli = DB::table('artikujt')->insertGetId([
                            'id_admin' => Helper::getIdAdmin(),
                            'id_tvsh' => $idTvsh,
                            'id_kategorie' => $idKategorie,
                            'id_njesi_matese_furnizim' => $idNjesiaFurnizim,
                            'id_njesi_matese_shitje' => $idNjesiaShitje,
                            'id_monedha' => $idMonedha,
                            'artikulli'=> $value[0],
                            'cmimi_ref_dalje'=> $value[6],
                            'cmimi_ref_hyrje'=> $value[7],
                            'maredhenja'=> $value[5],
                            'barkodi'=> $value[10]
                        ]);

                        DB::table('artikuj_dyqane')->insert([
                            'id_admin' => Helper::getIdAdmin(),
                            'id_dyqani' => $idDyqani,
                            'id_artikulli' => $idArtikulli
                        ]);

                    } else {
                        $numriArtikujvePaShtuar ++;
                        $artikujtEPaShtuar .= $value[0].", ";
                        continue;
                    }
                }
            }

            DB::commit();

            if ($numriArtikujvePaShtuar == 0) {
                return back()->with('mesazh', __('perkthime.artikujshmesuks'));
            } else if(count($artikujt[0]) - 1 == $numriArtikujvePaShtuar) {
                return back()->with('info', __('perkthime.asjeartikullishtuarexcel'));
            } else {
                return back()->with('teShtuarPjeserisht', $numriArtikujvePaShtuar .__('perkthime.artinuksht'). $artikujtEPaShtuar);
            }

        } catch (Exception $err) {
            DB::rollBack();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Fshin artikujt ne grup.
    function fshijArtikujNeGrup(Request $request) {

        $validated = $request->validate([
            'idArtikulli.*' => 'required|min:1'
        ]);

        try {

            DB::beginTransaction();
            foreach ($request->idArtikulli as $key => $value) {
                DB::table('artikujt')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->where('id', $value)
                ->delete();
            }
            
            DB::commit();
            return back()->with('mesazh', __('perkthime.deletemsgartikujt'));

        } catch (Exception $err) {
            DB::rollBack();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Fshin te gjithe artikujt.
    function fshijTeGjitheArtikujt(Request $request) {

        try {

            DB::table('artikujt')
            ->where('id_admin', '=', Helper::getIdAdmin())
            ->delete();

            return back()->with('mesazh', __('perkthime.deletemsgartikujt'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Perditeson artikujt ne grup.
    function perditesoArtikujNeGrup(Request $request) {

        $validated = $request->validate([
            'iddyqanet.*' => 'required|min:1'
        ]);

        try {

            DB::beginTransaction();
            $artikujDyqane = [];
            if ($request->idArtikulli != null) {
                foreach ($request->idArtikulli as $key => $idArtikulli) {
                    DB::table('artikuj_dyqane')
                    ->where('id_admin', '=', Helper::getIdAdmin())
                    ->where('id_artikulli', $idArtikulli)
                    ->delete();

                    foreach ($request->iddyqanet as $key => $idDyqani) {
                        $container = array(
                            'id_admin' => Helper::getIdAdmin(),
                            'id_dyqani' => $idDyqani,
                            'id_artikulli' => $idArtikulli
                        );
                        array_push($artikujDyqane, $container);
                    }
                }
            } else {
                DB::table('artikuj_dyqane')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->delete();

                $artikujt = Artikulli::where('id_admin', '=', Helper::getIdAdmin())->get();
                foreach ($artikujt as $key => $artikulli) {
                    foreach ($request->iddyqanet as $key => $idDyqani) {
                        $container = array(
                            'id_admin' => Helper::getIdAdmin(),
                            'id_dyqani' => $idDyqani,
                            'id_artikulli' => $artikulli->id
                        );
                        array_push($artikujDyqane, $container);
                    }
                }
            }

            DB::table('artikuj_dyqane')->insert($artikujDyqane);

            DB::commit();
            return back()->with('mesazh', __('perkthime.editmsgnegruparti'));

        } catch (Exception $err) {
            DB::rollBack();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }
}
