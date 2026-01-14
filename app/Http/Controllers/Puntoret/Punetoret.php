<?php

namespace App\Http\Controllers\Puntoret;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\User;
use DataTables;
use Exception;
use App\Helper\Helper;

class Punetoret extends Controller
{

    // Rikthen view per te krijuar punonjes.
    public function krijoPunonjes() {

        try {

            $qytetet = DB::table('para_qytetet')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['delete', '=', false]
                ])
                ->get();

            $rolet = DB::table('roles')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->get();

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

            return view('punonjesit.shtopunonjes', compact('qytetet', 'rolet', 'dyqanet'));
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    } 

    // Shton nje punonjes ne sitem.
    public function shtoPunonjes(Request $request) {

        $request->validate([
            'iddyqanet.*' => 'required|min:1',
            'username' => 'required|unique:users|max:255',
            'email'=> 'required|unique:users|max:255',
            'password' => 'required|min:8',
            'emer' => 'required',
            'id_role' => 'required',
            'mbiemer'=> 'required',
            'id_qyteti'=> 'required|integer'
        ]);

        try {

            DB::beginTransaction();
            $id = DB::table('users')->insertGetId([
                'id_admin'=> Helper::getIdAdmin(),
                'username'=> $request->username,
                'email'=>$request->email,
                'password'=> Hash::make($request->password),
                'vlefshmeria' => Auth::user()->vlefshmeria,
                'emer' => $request->emer,
                'mbiemer'=> $request->mbiemer,
                'id_qyteti'=> $request->id_qyteti,
                'adresa'=> $request->adresa,
                'lagja'=>  $request->lagja,
                'rruga'=>  $request->rruga,
                'foto' => 'avatar.png',
                'telefon'=> $request->telefon,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);
            $user = User::find($id);
            $roli = DB::table('roles')
            ->where('id', '=', $request->id_role)
            ->first();
            $user->assignRole($roli->name);

            foreach ($request->iddyqanet as $idDyqani) {
                DB::table('punonjes_dyqane')->insert([
                    'id_admin' => Helper::getIdAdmin(),
                    'id_dyqani' => $idDyqani,
                    'id_punonjesi' => $id
                ]);
            }
            DB::commit();
            return redirect('/punonjesit/listopunonjesit')->with('mesazh', __('perkthime.suksesmsgop'));

        } catch (Exception $err) {
            DB::rollBack();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Rikthen view per te listuar punonjesit
    public function listoPunonjesit() {
        return view('punonjesit.listo_punonjesit');
    }

    // Liston punonjesit datatables
    public function merrPunonjesit() {
        
        try {

            $perdorues = Auth::user();
            return DataTables::of(
                User::join('para_qytetet', 'para_qytetet.id', '=', 'users.id_qyteti')
                    ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                    ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
                    ->select('users.*', 'para_qytetet.qyteti', 'roles.desc', 'model_has_roles.role_id')
                    ->where([
                        ['users.id_admin', '=', Helper::getIdAdmin()],
                        ['model_has_roles.role_id', '!=', 1],
                        ['model_has_roles.role_id', '!=', 2],
                        ['model_has_roles.role_id', '!=', 3],
                        ['model_has_roles.role_id', '!=', 4],
                        ['users.delete','=', false]
                    ])
                )
                ->addColumn('statusi', function ($row) {
                    if ($row->statusi) {
                        return '<span class="statusfature2">'.__('perkthime.statusadminaktin').'</span>';
                    } else {
                        return '<span class="statusfature1">'.__('perkthime.statusadminjoaktin').'</span>';
                    }
                })
                ->addColumn('action', function($row) use($perdorues) {
                    $privilegje = '';
                    if ($perdorues->can('shikoprofilinpunonjes')) {
                        $privilegje .= '
                            <a href="/punonjesit/shikoprofilin/'. $row->id .' "
                                class="btn btn-sm btn-success"
                                data-toggle="tooltip"
                                data-original-title="'.__('perkthime.tltshikoprfpnj').'">
                                <i class="far fa-eye"></i>                              
                            </a>
                        ';
                    }
                    if ($perdorues->can('perditesopuntoret')) {
                        $privilegje .= '
                            <a href="/punonjesit/perditesopunonjes/'. $row->id .' "
                                class="btn btn-sm btn-warning"
                                data-toggle="tooltip"
                                data-original-title="'.__('perkthime.tltperditesopnj').'">
                                <i class="far fa-edit"></i>                               
                            </a>
                        ';
                    }
                    if ($perdorues->can('caktivizopunonjes') && $row->statusi) {
                        $privilegje .= '
                            <a href="javascript:;"
                                class="btn btn-sm btn-danger"
                                onclick="caktivizoPerdorues('."'". $row->id ."'".')"
                                data-toggle="tooltip"
                                data-original-title="'.__('perkthime.tltcaktivizopunonjes').'">
                                <i class="fa fa-user-times"></i>
                            </a>
                        ';
                    }
                    if ($perdorues->can('aktivizopunonjes') && !$row->statusi) {
                        $privilegje .= '
                            <a href="javascript:;"
                                class="btn btn-sm btn-success"
                                onclick="aktivizoPerdorues('."'". $row->id ."'".')"
                                data-toggle="tooltip"
                                data-original-title="'.__('perkthime.tltaktivizopunonjesin').'">
                                <i class="fa fa-check-square"></i>
                            </a>
                        ';
                    }
                    if ($perdorues->can('fshijpunetor')) {
                        $privilegje .= '
                            <a href="javascript:;" 
                                class="btn btn-sm btn-danger"
                                onclick="fshijPunonjes('."'". $row->id ."'".')"
                                data-toggle="tooltip"
                                data-original-title="'.__('perkthime.tltfshijbtnpnj').'">
                                <i class="far fa-trash-alt"></i>   
                            </a>
                        ';
                    }
                    return $privilegje;
                })
                ->addColumn('dyqanet', function($row){
                    $dyqanet = $row->dyqanePunonjes()->with('dyqani')->get();
                    $merrDyqanet = "";
                    foreach ($dyqanet as $dyqani) {
                        $merrDyqanet.= '<span class="badge badge-primary">'.$dyqani->dyqani->dyqani.'</span>';
                    }
                    return $merrDyqanet;
                })
                ->rawColumns(['action', 'statusi', 'dyqanet'])
                ->toJson();
        } catch(Exception $e) {
            return [];
        }

    }

    // Rikthen view per te perditesuar punonjes
    public function riktheViewPerditesimPunonjesi($punonjes) {

        try {

            $punonjesi = User::join('para_qytetet', 'para_qytetet.id', '=', 'users.id_qyteti')
                ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                ->select('users.*', 'model_has_roles.role_id')
                ->where([
                    ['users.id_admin', '=', Helper::getIdAdmin()],
                    ['model_has_roles.role_id', '!=', 1],
                    ['model_has_roles.role_id', '!=', 2],
                    ['model_has_roles.role_id', '!=', 3],
                    ['model_has_roles.role_id', '!=', 4],
                    ['users.delete','=', false],
                    ['users.id', '=', $punonjes]
                ])
                ->first();

            if ($punonjesi == null) {
                return back()->with('info', __('perkthime.nukkeniaksesperketerol'));
            }

            $qytetet = DB::table('para_qytetet')
                ->where([
                    ['id_admin', '=', Helper::getIdAdmin()],
                    ['delete', '=', false]
                ])
                ->get();

            $rolet = DB::table('roles')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->get();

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

            return view('punonjesit.perditeso', compact('punonjesi', 'qytetet', 'rolet', 'dyqanet'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Perditeson nje punonjes.
    public function perditesoPunonjes(Request $request) {

        $request->validate([
            'iddyqanet.*' => 'required|min:1',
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

            DB::table('punonjes_dyqane')
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->where('id_punonjesi', $request->id)
                ->delete();

            foreach ($request->iddyqanet as $idDyqani) {
                DB::table('punonjes_dyqane')->insert([
                    'id_admin' => Helper::getIdAdmin(),
                    'id_dyqani' => $idDyqani,
                    'id_punonjesi' => $request->id
                ]);
            }

            DB::commit();
            return redirect('/punonjesit/listopunonjesit')->with('mesazh', __('perkthime.updatemsgop'));

        } catch (Exception $err) {
            DB::rollBack();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Fshij nje punonjes (thjesht ndyshon gjendjen)
    public function fshijPunonjes(Request $request) {

        try {

            $request->validate([
                'idpunonjesiperfshirje' => 'required|integer',
            ]);

            DB::table('users')
            ->where('id', $request->idpunonjesiperfshirje)
            ->where('id_admin', '=', Helper::getIdAdmin())
            ->update([
                'delete'=> true
            ]);

            return back()->with('mesazh', __('perkthime.deletemsgop'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Caktivizon nje punonjes.
    public function caktivizoPunonjesin(Request $request) {

        try {

            $request->validate([
                'idPunonjes' => 'required|integer'
            ]);

            DB::table('users')
            ->where('id', $request->idPunonjes)
            ->update([
                'statusi'=> false
            ]);

            return back()->with('mesazh', __('perkthime.caktivizosiksespunonj'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Aktivizon nje punonjes.
    public function aktivizoPunonjesin(Request $request) {

        try {

            $request->validate([
                'idPunonjes' => 'required|integer'
            ]);

            DB::table('users')
            ->where('id', $request->idPunonjes)
            ->update([
                'statusi'=> true
            ]);

            return back()->with('mesazh', __('perkthime.aktivizosiksespuno'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }
}
