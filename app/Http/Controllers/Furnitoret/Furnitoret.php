<?php

namespace App\Http\Controllers\Furnitoret;

use Spatie\Permission\Models\Permission;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Helper\Helper;
use Maatwebsite\Excel\Facades\Excel;
use App\LaravelExcel\MerrTeDhenatExcel;
use App\LaravelExcel\Furnitoret\ExportShembullImportiFurnitor;
use DataTables;
use Exception;
// Modelet.
use App\Models\User;
use App\Models\Furnitori\Furnitori;
use App\Models\Magazina\Dyqani;
use App\Models\Parametrat\Qyteti;

class Furnitoret extends Controller
{

    // Rikthen view per te listuar furnitoret.
    public function listoFurnitoret(Request $request) {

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

            $qytetet = DB::table('para_qytetet')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['delete', '=', false]
                ])
                ->get();

            return view('furnitoret.listo_furnitoret', compact('qytetet', 'dyqanet'));
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Shton nje furnitor ne sistem.
    public function shtoFurnitor(Request $request) {
        
        $request->validate([
            'iddyqanet.*' => 'required|min:1',
            'emer' => 'required',
            'mbiemer'=> 'required',
            'id_qyteti'=> 'required|integer'
        ]);
       
        try {

            DB::beginTransaction();
            $id = DB::table('furnitoret')->insertGetId([
                'id_admin' => Helper::getIdAdmin(),
                'email'=> $request->email,
                'emer' => $request->emer,
                'mbiemer'=> $request->mbiemer,
                'id_qyteti'=> $request->id_qyteti,
                'adresa'=> $request->adresa,
                'kompania'=>  $request->kompania,
                'nipti'=>  $request->nipti,
                'foto' => 'furnitor.jpeg',
                'telefon'=> $request->telefon,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            foreach ($request->iddyqanet as $idDyqani) {
                DB::table('klient_furnitor_dyqane')->insert([
                    'id_admin' => Helper::getIdAdmin(),
                    'id_dyqani' => $idDyqani,
                    'id_furnitori' => $id
                ]);
            }
            DB::commit();
            return back()->with('mesazh', __('perkthime.suksesmsgfu'));
        } catch (Exception $err) {
            DB::rollBack();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Merr furnitoret duke i filtruar sipas emrit.
    public function filtroFunitoret($iddyqani) {
       
        try {

            return DataTables::of(
                Furnitori::
                join('klient_furnitor_dyqane', 'klient_furnitor_dyqane.id_furnitori', '=', 'furnitoret.id')
                ->join('para_qytetet', 'para_qytetet.id', '=', 'furnitoret.id_qyteti')
                ->join('para_shtetet', 'para_shtetet.id', '=', 'para_qytetet.id_shteti')
                ->select(
                    'furnitoret.id',
                    'furnitoret.email',
                    'para_qytetet.qyteti',
                    'para_shtetet.shteti',
                    'furnitoret.kompania',
                    'furnitoret.emer',
                    'furnitoret.mbiemer',
                    'furnitoret.adresa',
                    'furnitoret.telefon',
                    'furnitoret.nipti'
                )
                ->where([
                    ['furnitoret.id_admin', '=', Helper::getIdAdmin()],
                    ['furnitoret.statusi', '=', true],
                    ['furnitoret.delete', '=', false],
                    ['klient_furnitor_dyqane.id_dyqani', '=', $iddyqani]
                ])
                ->orderBy('furnitoret.created_at', 'DESC')
            )
            ->toJson();

        } catch (Exception $err) {
            return [];
        } 

    }

    // Liston furnitoret datatables.
    public function merrFurnitoret($idDyqani) {
        
        try {

            $perdorues = Auth::user();
            return DataTables::of(
                Furnitori::
                join('klient_furnitor_dyqane', 'klient_furnitor_dyqane.id_furnitori', '=', 'furnitoret.id')
                ->join('para_qytetet', 'para_qytetet.id', '=', 'furnitoret.id_qyteti')
                ->select(
                    'furnitoret.id',
                    'furnitoret.id_admin',
                    'furnitoret.id_qyteti',
                    'furnitoret.email',
                    'para_qytetet.qyteti',
                    'furnitoret.statusi',
                    'furnitoret.emer',
                    'furnitoret.mbiemer',
                    'furnitoret.kompania',
                    'furnitoret.adresa',
                    'furnitoret.telefon',
                    'furnitoret.nipti',
                    'furnitoret.foto',
                    'furnitoret.delete',
                    'furnitoret.created_at',
                    'furnitoret.updated_at'
                )
                ->where([
                    $idDyqani == 0 ? ['klient_furnitor_dyqane.id_dyqani', '!=', $idDyqani] : ['klient_furnitor_dyqane.id_dyqani', '=', $idDyqani],
                    ['furnitoret.id_admin', '=', Helper::getIdAdmin()],
                    ['furnitoret.delete', '=', false]
                ])
                ->groupBy(
                    'furnitoret.id',
                    'furnitoret.id_admin',
                    'furnitoret.id_qyteti',
                    'furnitoret.email',
                    'para_qytetet.qyteti',
                    'furnitoret.statusi',
                    'furnitoret.emer',
                    'furnitoret.mbiemer',
                    'furnitoret.kompania',
                    'furnitoret.adresa',
                    'furnitoret.telefon',
                    'furnitoret.nipti',
                    'furnitoret.foto',
                    'furnitoret.delete',
                    'furnitoret.created_at',
                    'furnitoret.updated_at'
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
                $dyqanet = $row->dyqaneFurnitor()->with('dyqani')->get();
                $merrDyqanet = "";
                foreach ($dyqanet as $dyqani) {
                    $merrDyqanet.= '<span class="badge badge-primary">'.$dyqani->dyqani->dyqani.'</span>';
                }
                return $merrDyqanet;
            })
            ->addColumn('action', function($row) use($perdorues) {
                $dyqanet = $row->dyqaneFurnitor()->with('dyqani')->get();
                $merrDyqanetId = collect();
                foreach ($dyqanet as $dyqani) {
                    $merrDyqanetId->push($dyqani->dyqani->id);
                }

                $privilegje = '';
                if ($perdorues->can('profilifurnitor')) {
                    $privilegje .= '
                        <a href="/furnitoret/profilifurnitor/'. $row->id .' "
                            class="btn btn-sm btn-success"
                            data-toggle="tooltip"
                            data-original-title="'.__('perkthime.tltshikoprffurn').'">
                            <i class="far fa-eye"></i>
                        </a>
                    ';
                }
                if ($perdorues->can('shtofaturehyrese')) {
                    $privilegje .= '
                        <a href="/furnitoret/krijofature/'. $row->id .' "
                            class="btn btn-sm btn-primary"
                            data-toggle="tooltip" data-original-title="'.__('perkthime.tltkrijofaturafurn').'">
                            <i class="fas fa-file-invoice"></i>
                        </a>
                    ';                            
                }
                if ($perdorues->can('perditesofurnitor')) {
                    $privilegje .= '
                        <a href="javascript:;" 
                            class="btn btn-sm btn-warning"
                            onclick="perditesoFurnitorin(
                                '."'". $row->id ."'".',
                                '."'". $row->email ."'".',
                                '."'". $row->emer ."'".',
                                '."'". $row->mbiemer ."'".',
                                '."'". $row->id_qyteti ."'".',
                                '."'". $row->adresa ."'".',
                                '."'". $row->kompania ."'".',
                                '."'". $row->nipti ."'".',
                                '."'". $row->telefon ."'".',
                                '."'". $merrDyqanetId ."'".'
                            )"
                            data-toggle="tooltip"
                            
                            data-original-title="'.__('perkthime.tltperditesofurn').'">
                            <i class="far fa-edit"></i>
                        </a>
                    ';
                }
                if ($perdorues->can('perditesofurnitor') && $row->statusi) {
                    $privilegje .= '
                        <a href="javascript:;"
                            class="btn btn-sm btn-danger"
                            onclick="caktivizoFurnitorin('."'". $row->id ."'".')"
                            data-toggle="tooltip"
                            data-original-title="'.__('perkthime.tltcaktivizobtnfurnitorin').'">
                            <i class="fa fa-user-times"></i>
                        </a>
                    ';
                }
                if ($perdorues->can('perditesofurnitor') && !$row->statusi) {
                    $privilegje .= '
                        <a href="javascript:;"
                            class="btn btn-sm btn-success"
                            onclick="aktivizoFurnitorin('."'". $row->id ."'".')"
                            data-toggle="tooltip"
                            data-original-title="'.__('perkthime.tltaktivizobtnfurnitorin').'">
                            <i class="fa fa-check-square"></i>
                        </a>
                    ';
                }
                if ($perdorues->can('fshijfurnitor')) {
                    $privilegje .= '
                        <a href="javascript:;" 
                            class="btn btn-sm btn-danger"
                            onclick="fshijFurnitor('."'". $row->id ."'".')"
                            data-toggle="tooltip"
                            data-original-title="'.__('perkthime.tltfshijbtnfurn').'"
                        >
                            <i class="far fa-trash-alt"></i>   
                        </a>
                    ';
                }
                return $privilegje;
            })
            ->rawColumns(['action', 'dyqanet', 'statusi'])
            ->toJson();
        } catch(Exception $e) {
            return [];
        }
    }

    // Perditeson nje furnitor.
    public function perditesoFurnitor(Request $request) {

        $request->validate([
            'iddyqanet.*' => 'required|min:1',
            'emer' => 'required',
            'mbiemer'=> 'required',
            'id_qyteti'=> 'required|integer'
        ]);

        try {

            DB::beginTransaction();
            DB::table('furnitoret')
                ->where('id', $request->idfurnitori)
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->update([
                    'email'=>$request->email,
                    'emer' => $request->emer,
                    'mbiemer'=> $request->mbiemer,
                    'id_qyteti'=> $request->id_qyteti,
                    'adresa'=> $request->adresa,
                    'kompania'=>  $request->kompania,
                    'nipti'=>  $request->nipti,
                    'telefon'=> $request->telefon
                ]
            );

            DB::table('klient_furnitor_dyqane')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->where('id_furnitori', $request->idfurnitori)
                ->delete();

            foreach ($request->iddyqanet as $idDyqani) {
                DB::table('klient_furnitor_dyqane')->insert([
                    'id_admin' => Helper::getIdAdmin(),
                    'id_dyqani' => $idDyqani,
                    'id_furnitori' => $request->idfurnitori
                ]);
            }

            DB::commit();
            return back()->with('mesazh', __('perkthime.updatemsgfurn'));
        } catch (Exception $err) {  
            DB::rollBack();          
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Fshij nje furnitor (thjesht ndyshon gjendjen).
    public function fshijFurnitor(Request $request) {

        try {

            $request->validate([
                'idfurnitorperfshirje' => 'required|integer',
            ]);

            DB::table('furnitoret')
                ->where('id', $request->idfurnitorperfshirje)
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->update([
                    'delete'=> true
                ]);

                return back()->with('mesazh', __('perkthime.deletemsgfur'));
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Shkarkon skedarin shembull per te ngarkuar furnitoret me excel.
    public function shkarkoSkedarinShembullFurnitor() {

        try {
            return Excel::download(new ExportShembullImportiFurnitor, __('perkthime.shembullimportifurnitori').'.xlsx');
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Marrim skedarin excel dhe shtojme furnitoret me excel.
    public function shtoFurnitoreMeExcel(Request $request) {
       
        try {

            $furnitoret = Excel::toCollection(new MerrTeDhenatExcel, $request->file('skedari_excel'));

            DB::beginTransaction();
            $furnitoretArray = [];
            $furnitoretEPaShtuar = "";
            $numriFurnitorevePaShtuar = 0;
            
            foreach ($furnitoret[0] as $key => $value) {
                if ($key != 0) {
                    $qyteti = Qyteti::where('qyteti', $value[6])->value('id');
                    $idDyqani = Dyqani::where('dyqani', $value[8])->value('id');

                    if ($idDyqani && $qyteti && $value[0] && $value[1]) {

                        $idFurnitori = DB::table('furnitoret')->insertGetId([
                            'id_admin' => Helper::getIdAdmin(),
                            'email'=> $value[2],
                            'emer' => $value[0],
                            'mbiemer'=> $value[1],
                            'id_qyteti'=> $qyteti,
                            'adresa'=> $value[7],
                            'kompania'=> $value[3],
                            'nipti'=>  $value[4],
                            'foto' => 'furnitor.jpeg',
                            'telefon'=> $value[5],
                            'created_at' => date('Y-m-d H:i:s'),
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);

                        DB::table('klient_furnitor_dyqane')->insert([
                            'id_admin' => Helper::getIdAdmin(),
                            'id_dyqani' => $idDyqani,
                            'id_furnitori' => $idFurnitori
                        ]);

                    } else {
                        $numriFurnitorevePaShtuar ++;
                        $furnitoretEPaShtuar .= $value[0].", ";
                        continue;
                    }
                }
            }

            DB::commit();

            if ($numriFurnitorevePaShtuar == 0) {
                return back()->with('mesazh', __('perkthime.furnitoretshmesuks'));
            } else if(count($furnitoret[0]) - 1 == $numriFurnitorevePaShtuar) {
                return back()->with('info', __('perkthime.asjefurnitorishtuarexcel'));
            } else {
                return back()->with('teShtuarPjeserisht', $numriFurnitorevePaShtuar .__('perkthime.furnitornuksht'). $furnitoretEPaShtuar);
            }

        } catch (Exception $err) {
            DB::rollBack();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Perditeson furnitoret ne grup.
    function perditesoFurnitoreNeGrup(Request $request) {

        $validated = $request->validate([
            'iddyqanet.*' => 'required|min:1'
        ]);

        try {

            DB::beginTransaction();
            $furnitorDyqane = [];
            if ($request->idFurnitoreve != null) {
                foreach ($request->idFurnitoreve as $key => $idFurnitori) {
                    DB::table('klient_furnitor_dyqane')
                    ->where('id_admin', '=', Helper::getIdAdmin())
                    ->where('id_furnitori', $idFurnitori)
                    ->delete();

                    foreach ($request->iddyqanet as $key => $idDyqani) {
                        $container = array(
                            'id_admin' => Helper::getIdAdmin(),
                            'id_dyqani' => $idDyqani,
                            'id_furnitori' => $idFurnitori
                        );
                        array_push($furnitorDyqane, $container);
                    }
                }
            } else {
                DB::table('klient_furnitor_dyqane')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->delete();

                $furnitoret = Furnitori::where('id_admin', '=', Helper::getIdAdmin())->get();
                foreach ($furnitoret as $key => $furnitori) {
                    foreach ($request->iddyqanet as $key => $idDyqani) {
                        $container = array(
                            'id_admin' => Helper::getIdAdmin(),
                            'id_dyqani' => $idDyqani,
                            'id_furnitori' => $furnitori->id
                        );
                        array_push($furnitorDyqane, $container);
                    }
                }
            }

            DB::table('klient_furnitor_dyqane')->insert($furnitorDyqane);

            DB::commit();
            return back()->with('mesazh', __('perkthime.editmsgnegrupfurnitor'));

        } catch (Exception $err) {
            DB::rollBack();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Fshin furnitoret ne grup.
    function fshijGrupFurnitoresh(Request $request) {

        $validated = $request->validate([
            'idfurnitori.*' => 'required|min:1'
        ]);

        try {

            DB::beginTransaction();
            foreach ($request->idfurnitori as $key => $value) {
                DB::table('furnitoret')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->where('id', $value)
                ->delete();
            }
            
            DB::commit();
            return back()->with('mesazh', __('perkthime.deletemsgfurnitoret'));

        } catch (Exception $err) {
            DB::rollBack();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Fshin te gjithe furnitoret.
    function fshijTeGjitheFurnitoret() {

        try {

            DB::table('furnitoret')
            ->where('id_admin', '=', Helper::getIdAdmin())
            ->delete();

            return back()->with('mesazh', __('perkthime.deletemsgfurnitoret'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Caktivizon nje furnitor.
    public function caktivizoFurnitorin(Request $request) {

        try {

            $request->validate([
                'idFurnitor' => 'required|integer'
            ]);

            DB::table('furnitoret')
            ->where('id', $request->idFurnitor)
            ->update([
                'statusi'=> false
            ]);

            return back()->with('mesazh', __('perkthime.caktivizosiksesfurnitor'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Aktivizon nje furnitor.
    public function aktivizoaFurnitorin(Request $request) {

        try {

            $request->validate([
                'idFurnitor' => 'required|integer'
            ]);

            DB::table('furnitoret')
            ->where('id', $request->idFurnitor)
            ->update([
                'statusi'=> true
            ]);

            return back()->with('mesazh', __('perkthime.aktivizosiksesfurnitor'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Filtrojme furnitore me select 2.
    function filtroFurnitoretSelect2(Request $request) {
        
        try {

            $term = trim($request->q);

            $furnitoret = [];
            if (empty($term)) {
                $furnitoret = Furnitori::where('id_admin', '=', Helper::getIdAdmin())->limit(5)->get();
            } else {
                $furnitoret = Furnitori::where('id_admin', '=', Helper::getIdAdmin())
                    ->where('emer', 'like', '%' . $term . '%')
                    ->orWhere('mbiemer', 'like', '%' . $term . '%')
                    ->limit(5)->get();
            }

            $furnitoret_formatuar = [];

            foreach ($furnitoret as $furnitori) {
                $furnitoret_formatuar[] = ['id' => $furnitori->id, 'text' => $furnitori->emer.' '.$furnitori->mbiemer];
            }

            return \Response::json($furnitoret_formatuar);

        } catch (Exception $err) {
            return \Response::json([]);
        }
    }

}
