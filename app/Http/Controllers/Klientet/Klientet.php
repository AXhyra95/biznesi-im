<?php

namespace App\Http\Controllers\Klientet;

use Spatie\Permission\Models\Permission;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\LaravelExcel\MerrTeDhenatExcel;
use App\LaravelExcel\Klientet\ExportShembullImportiKliente;
use Illuminate\Support\Facades\Storage;
use App\Helper\Helper;
use DataTables;
use Exception;
// Modelet.
use App\Models\Klienti\Klienti;
use App\Models\Magazina\Dyqani;

class Klientet extends Controller
{

    // Rikthen view per te listuar klientet
    public function listoKlientet(Request $request) {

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

            $merrShtetet = Storage::get('data_json/shtetet.php');
            $shtetet = json_decode($merrShtetet);

            $menyratEIdentifikimit = array('NUIS', 'ID', 'PASS', 'VAT', 'TAX', 'SOC');

            return view('klientet.listo_klientet', compact('shtetet', 'dyqanet', 'menyratEIdentifikimit'));
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Shton nje klient ne sistem.
    public function shtoKlient(Request $request) {

        $request->validate([
            'iddyqanet.*' => 'required|min:1',
            'emer' => 'required',
            'mbiemer'=> 'required',
            'menyra_identifikimit' => 'required'
        ]);

        try {

            DB::beginTransaction();

            $id = DB::table('klientet')->insertGetId([
                'id_admin' => Helper::getIdAdmin(),
                'email'=> $request->email,
                'emer' => $request->emer,
                'mbiemer'=> $request->mbiemer,
                'adresa'=> $request->adresa,
                'kompania'=>  $request->kompania,
                'nipti'=>  $request->nipti,
                'menyra_identifikimit' => $request->menyra_identifikimit,
                'qyteti' => $request->qyteti,
                'shteti' => $request->shteti,
                'foto' => 'klient.png',
                'telefon'=> $request->telefon,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            foreach ($request->iddyqanet as $idDyqani) {
                DB::table('klient_furnitor_dyqane')->insert([
                    'id_admin' => Helper::getIdAdmin(),
                    'id_dyqani' => $idDyqani,
                    'id_klienti' => $id
                ]);
            }

            DB::commit();
            return back()->with('mesazh', __('perkthime.suksesmsgkl'));

        } catch (Exception $err) {
            DB::rollBack();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Liston klientet datatables.
    public function merrKlientet($idDyqani) {
        
        try {

            $perdorues = Auth::user();

            return DataTables::of(
                    Klienti::join('klient_furnitor_dyqane', 'klient_furnitor_dyqane.id_klienti', '=', 'klientet.id')
                    ->select(
                        'klientet.id',
                        'klientet.id_admin',
                        'klientet.qyteti',
                        'klientet.shteti',
                        'klientet.email',
                        'klientet.statusi',
                        'klientet.emer',
                        'klientet.mbiemer',
                        'klientet.kompania',
                        'klientet.adresa',
                        'klientet.telefon',
                        'klientet.nipti',
                        'klientet.menyra_identifikimit',
                        'klientet.foto',
                        'klientet.delete',
                        'klientet.created_at',
                        'klientet.updated_at'
                    )
                    ->where([
                        $idDyqani == 0 ? ['klient_furnitor_dyqane.id_dyqani', '!=', $idDyqani] : ['klient_furnitor_dyqane.id_dyqani', '=', $idDyqani],
                        ['klientet.id_admin', '=', Helper::getIdAdmin()],
                        ['klientet.delete', '=', false]
                    ])
                    ->groupBy(
                        'klientet.id',
                        'klientet.id_admin',
                        'klientet.qyteti',
                        'klientet.shteti',
                        'klientet.email',
                        'klientet.statusi',
                        'klientet.emer',
                        'klientet.mbiemer',
                        'klientet.kompania',
                        'klientet.adresa',
                        'klientet.telefon',
                        'klientet.menyra_identifikimit',
                        'klientet.nipti',
                        'klientet.foto',
                        'klientet.delete',
                        'klientet.created_at',
                        'klientet.updated_at'
                    )
                )
                ->addColumn('statusi', function ($row) {
                    if ($row->statusi) {
                        return '<span class="statusfature2">'.__('perkthime.statusadminaktin').'</span>';
                    } else {
                        return '<span class="statusfature1">'.__('perkthime.statusadminjoaktin').'</span>';
                    }
                })
                ->addColumn('dyqanet', function($row){
                    $dyqanet = $row->dyqaneKlient()->with('dyqani')->get();
                    $merrDyqanet = "";
                    foreach ($dyqanet as $dyqani) {
                        $merrDyqanet.= '<span class="badge badge-primary">'.$dyqani->dyqani->dyqani.'</span>';
                    }
                    return $merrDyqanet;
                })
                ->addColumn('menyraIdentifikimit', function($row){
                    return Helper::merrMenyrenEIdentifikimit($row->menyra_identifikimit);
                })
                ->addColumn('action', function($row) use($perdorues) {

                    $dyqanet = $row->dyqaneKlient()->with('dyqani')->get();
                    $merrDyqanetId = collect();
                    foreach ($dyqanet as $dyqani) {
                        $merrDyqanetId->push($dyqani->dyqani->id);
                    }

                    $privilegje = '';
                    if ($perdorues->can('profiliklient')) {
                        $privilegje .= '
                            <a href="/klientet/profiliklient/'. $row->id .' "
                                class="btn btn-sm btn-success"
                                data-toggle="tooltip"
                                data-original-title="'.__('perkthime.tltshikoprfklient').'">
                                <i class="far fa-eye"></i>
                            </a>
                        ';
                    }
                    if ($perdorues->can('shtofaturedalese')) {
                        $privilegje .= '
                            <a href="/klientet/krijofature/'. $row->id .' "
                                class="btn btn-sm btn-primary"
                                data-toggle="tooltip"
                                data-original-title="'.__('perkthime.tltkrijofaturaklient').'">
                                <i class="fas fa-file-invoice"></i> 
                            </a>
                        ';
                    }
                    if ($perdorues->can('perditesoklient')) {
                        $privilegje .= '
                            <a href="javascript:;" 
                                class="btn btn-sm btn-warning"
                                onclick="perditesoKlientin(
                                    '."'". $row->id ."'".',
                                    '."'". $row->email ."'".',
                                    '."'". $row->emer ."'".',
                                    '."'". $row->mbiemer ."'".',
                                    '."'". $row->qyteti ."'".',
                                    '."'". $row->shteti ."'".',
                                    '."'". $row->adresa ."'".',
                                    '."'". $row->kompania ."'".',
                                    '."'". $row->nipti ."'".',
                                    '."'". $row->menyra_identifikimit ."'".',
                                    '."'". $row->telefon ."'".',
                                    '."'". $merrDyqanetId ."'".'
                                )"
                                data-toggle="tooltip"
                                data-original-title="'.__('perkthime.tltperditesokl').'">
                                <i class="far fa-edit"></i>   
                            </a>
                        ';
                    }
                    if ($perdorues->can('perditesoklient') && $row->statusi) {
                        $privilegje .= '
                            <a href="javascript:;"
                                class="btn btn-sm btn-danger"
                                onclick="caktivizoKlientin('."'". $row->id ."'".')"
                                data-toggle="tooltip"
                                data-original-title="'.__('perkthime.tltcaktivizonbtnklient').'">
                                <i class="fa fa-user-times"></i>
                            </a>
                        ';
                    }
                    if ($perdorues->can('perditesoklient') && !$row->statusi) {
                        $privilegje .= '
                            <a href="javascript:;"
                                class="btn btn-sm btn-success"
                                onclick="aktivizoKlient('."'". $row->id ."'".')"
                                data-toggle="tooltip"
                                data-original-title="'.__('perkthime.tltaktivizobtnklient').'">
                                <i class="fa fa-check-square"></i>
                            </a>
                        ';
                    }
                    if ($perdorues->can('fshijklient')) {
                        $privilegje .= '
                            <a href="javascript:;" 
                                class="btn btn-sm btn-danger"
                                onclick="fshijKlient('."'". $row->id ."'".')"
                                data-toggle="tooltip"
                                data-original-title="'.__('perkthime.tltfshijbtnpkl').'">
                                <i class="far fa-trash-alt"></i>   
                            </a>
                        ';
                    }
                    return $privilegje;
                })
                ->rawColumns(['action', 'dyqanet', 'statusi', 'menyraIdentifikimit'])
                ->toJson();
        } catch(Exception $e) {
            return [];
        }

    }

    // Perditeson nje klient.
    public function perditesoKlientin(Request $request) {

        $request->validate([
            'iddyqanet.*' => 'required|min:1',
            'emer' => 'required',
            'mbiemer'=> 'required',
            'menyra_identifikimit'=> 'required'
        ]);

        try {

            DB::beginTransaction();
            DB::table('klientet')
                ->where('id', $request->idklienti)
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->update([
                    'email'=>$request->email,
                    'emer' => $request->emer,
                    'mbiemer'=> $request->mbiemer,
                    'adresa'=> $request->adresa,
                    'kompania'=>  $request->kompania,
                    'menyra_identifikimit' => $request->menyra_identifikimit,
                    'nipti'=>  $request->nipti,
                    'telefon'=> $request->telefon,
                    'qyteti' => $request->qyteti,
                    'shteti' => $request->shteti
                ]
            );

            DB::table('klient_furnitor_dyqane')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->where('id_klienti', $request->idklienti)
                ->delete();

            foreach ($request->iddyqanet as $idDyqani) {
                DB::table('klient_furnitor_dyqane')->insert([
                    'id_admin' => Helper::getIdAdmin(),
                    'id_dyqani' => $idDyqani,
                    'id_klienti' => $request->idklienti
                ]);
            }

            DB::commit();
            return back()->with('mesazh', __('perkthime.updatemsgklj'));

        } catch (Exception $err) {
            DB::rollBack();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Merr klientet duke i filtruar sipas emrit.
    public function filtroKlient($iddyqani) {
       
        try {

            return DataTables::of(
                Klienti::
                join('klient_furnitor_dyqane', 'klient_furnitor_dyqane.id_klienti', '=', 'klientet.id')
                ->select(
                    'klientet.id',
                    'klientet.email',
                    'klientet.qyteti',
                    'klientet.shteti',
                    'klientet.kompania',
                    'klientet.emer',
                    'klientet.mbiemer',
                    'klientet.adresa',
                    'klientet.telefon',
                    'klientet.nipti',
                    'klientet.qyteti as qyteti_text',
                    'klientet.shteti as shteti_text'
                )
                ->where([
                    ['klientet.id_admin', '=', Helper::getIdAdmin()],
                    ['klientet.statusi', '=', true],
                    ['klientet.delete', '=', false],
                    ['klient_furnitor_dyqane.id_dyqani', '=', $iddyqani]
                ])
                ->orderBy('klientet.created_at', 'DESC')
            )
            ->toJson();

        } catch (Exception $err) {
            return [];
        } 

    }

    // Fshij nje klient (thjesht ndyshon gjendjen).
    public function fshijKlient(Request $request) {

        try {

            $request->validate([
                'idklientperfshirje' => 'required|integer',
            ]);

            DB::table('klientet')
                ->where('id', $request->idklientperfshirje)
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->update([
                    'delete'=> true
                ]);
                return back()->with('mesazh', __('perkthime.deletemsgklj'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Caktivizon nje klient.
    public function caktivizoKlientin(Request $request) {

        try {

            $request->validate([
                'idKlient' => 'required|integer'
            ]);

            DB::table('klientet')
            ->where('id', $request->idKlient)
            ->update([
                'statusi'=> false
            ]);

            return back()->with('mesazh', __('perkthime.caktivizosiksesklient'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Aktivizon nje klient.
    public function aktivizoaKlientin(Request $request) {

        try {

            $request->validate([
                'idKlient' => 'required|integer'
            ]);

            DB::table('klientet')
            ->where('id', $request->idKlient)
            ->update([
                'statusi'=> true
            ]);

            return back()->with('mesazh', __('perkthime.aktivizosiksesklient'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Shkarkon skedarin shembull per te ngarkuar klientet me excel.
    public function shkarkoSkedarinShembullKlient() {

        try {
            return Excel::download(new ExportShembullImportiKliente, __('perkthime.shembullimportiklienti').'.xlsx');
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Marrim skedarin excel dhe shtojme klientet me excel.
    public function shtoKlienteMeExcel(Request $request) {
       
        try {

            $klientet = Excel::toCollection(new MerrTeDhenatExcel, $request->file('skedari_excel'));

            DB::beginTransaction();
            $klientetArray = [];
            $klientetEPaShtuar = "";
            $numriKlientevePaShtuar = 0;
            
            foreach ($klientet[0] as $key => $value) {
                if ($key != 0) {
                    $idDyqani = Dyqani::where('dyqani', $value[9])->value('id');

                    if ($idDyqani && $value[0] && $value[1] && $value[6] && $value[7] && $value[10]) {

                        $idKlienti = DB::table('klientet')->insertGetId([
                            'id_admin' => Helper::getIdAdmin(),
                            'email'=> $value[2],
                            'emer' => $value[0],
                            'mbiemer'=> $value[1],
                            'adresa'=> $value[8],
                            'kompania'=> $value[3],
                            'menyra_identifikimit'=>  $value[10],
                            'nipti'=>  $value[4],
                            'foto' => 'klient.png',
                            'qyteti' => $value[6],
                            'shteti' => $value[7],
                            'telefon'=> $value[5],
                            'created_at' => date('Y-m-d H:i:s'),
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);

                        DB::table('klient_furnitor_dyqane')->insert([
                            'id_admin' => Helper::getIdAdmin(),
                            'id_dyqani' => $idDyqani,
                            'id_klienti' => $idKlienti
                        ]);

                    } else {
                        $numriKlientevePaShtuar ++;
                        $klientetEPaShtuar .= $value[0].", ";
                        continue;
                    }
                }
            }

            DB::commit();

            if ($numriKlientevePaShtuar == 0) {
                return back()->with('mesazh', __('perkthime.klientetshmesuks'));
            } else if(count($klientet[0]) - 1 == $numriKlientevePaShtuar) {
                return back()->with('info', __('perkthime.asjeklientishtuarexcel'));
            } else {
                return back()->with('teShtuarPjeserisht', $numriKlientevePaShtuar .__('perkthime.klientnuksht'). $klientetEPaShtuar);
            }

        } catch (Exception $err) {
            DB::rollBack();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Perditeson klientet ne grup.
    function perditesoKlienteNeGrup(Request $request) {

        $validated = $request->validate([
            'iddyqanet.*' => 'required|min:1'
        ]);

        try {

            DB::beginTransaction();
            $klienteDyqane = [];
            if ($request->idKlienteve != null) {
                foreach ($request->idKlienteve as $key => $idKlienti) {
                    DB::table('klient_furnitor_dyqane')
                    ->where('id_admin', '=', Helper::getIdAdmin())
                    ->where('id_klienti', $idKlienti)
                    ->delete();

                    foreach ($request->iddyqanet as $key => $idDyqani) {
                        $container = array(
                            'id_admin' => Helper::getIdAdmin(),
                            'id_dyqani' => $idDyqani,
                            'id_klienti' => $idKlienti
                        );
                        array_push($klienteDyqane, $container);
                    }
                }
            } else {
                DB::table('klient_furnitor_dyqane')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->delete();

                $klientet = Klienti::where('id_admin', '=', Helper::getIdAdmin())->get();
                foreach ($klientet as $key => $klienti) {
                    foreach ($request->iddyqanet as $key => $idDyqani) {
                        $container = array(
                            'id_admin' => Helper::getIdAdmin(),
                            'id_dyqani' => $idDyqani,
                            'id_klienti' => $klienti->id
                        );
                        array_push($klienteDyqane, $container);
                    }
                }
            }

            DB::table('klient_furnitor_dyqane')->insert($klienteDyqane);

            DB::commit();
            return back()->with('mesazh', __('perkthime.editmsgnegrupklient'));

        } catch (Exception $err) {
            DB::rollBack();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Fshin klientet ne grup.
    function fshijGrupKlientet(Request $request) {

        $validated = $request->validate([
            'idklienti.*' => 'required|min:1'
        ]);

        try {

            DB::beginTransaction();
            foreach ($request->idklienti as $key => $value) {
                DB::table('klientet')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->where('id', $value)
                ->delete();
            }
            
            DB::commit();
            return back()->with('mesazh', __('perkthime.deletemsgklientet'));

        } catch (Exception $err) {
            DB::rollBack();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Fshin te gjithe klientet.
    function fshijTeGjitheKlientet() {

        try {

            DB::table('klientet')
            ->where('id_admin', '=', Helper::getIdAdmin())
            ->delete();

            return back()->with('mesazh', __('perkthime.deletemsgklientet'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Filtrojme klienet me select 2.
    function filtroKlientetSelect2(Request $request) {
        
        try {

            $term = trim($request->q);

            $klietet = [];
            if (empty($term)) {
                $klietet = Klienti::where('id_admin', '=', Helper::getIdAdmin())->limit(5)->get();
            } else {
                $klietet = Klienti::where('id_admin', '=', Helper::getIdAdmin())
                    ->where('emer', 'like', '%' . $term . '%')
                    ->orWhere('mbiemer', 'like', '%' . $term . '%')
                    ->limit(5)->get();
            }

            $klietet_formatuar = [];

            foreach ($klietet as $klienti) {
                $klietet_formatuar[] = ['id' => $klienti->id, 'text' => $klienti->emer.' '.$klienti->mbiemer];
            }

            return \Response::json($klietet_formatuar);

        } catch (Exception $err) {
            return \Response::json([]);
        }
    }

}
