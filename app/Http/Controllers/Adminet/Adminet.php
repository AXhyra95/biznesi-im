<?php

namespace App\Http\Controllers\Adminet;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\User;
use DataTables;
use Exception;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Http;
use App\Http\Requests\Auth\LoginRequest;

class Adminet extends Controller
{

    // Rikthen view per te krijuar admin.
    public function krijoAdmin() {
        
        try {
           
            $qytetet = DB::table('para_qytetet')
                ->where([
                    ['para_qytetet.id_admin', Auth::id()],
                    ['para_qytetet.delete', '=', false]
                ])
                ->get();

            $privilegjet = DB::table('permissions')
                ->where('is_public', '=', true)
                ->orderBy('category', 'ASC')
                ->get();
    
            $privilegjetKategori = $privilegjet->groupBy('category');

            return view('adminet.shto_admin', compact('qytetet', 'privilegjetKategori'));
        } catch (Exception $err) {            
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Shton nje admin ne sitem.
    public function shtoAdmin(Request $request) {

        $request->validate([
            'username' => 'required|unique:users|max:255',
            'email' => 'required|unique:users|max:255',
            'password' => 'required|min:8',
            'emer' => 'required',
            'mbiemer' => 'required',
            'id_qyteti' => 'required',
            'nipti' => 'required',
            'vlefshmeria' => 'required',
            'dyqani' => 'required',
            'id_qytetit_dyqani' => 'required'
        ]);

        try {

            DB::beginTransaction();
            $id = DB::table('users')->insertGetId([
                'username' => $request->username,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'vlefshmeria' => $request->vlefshmeria,
                'emer' => $request->emer,
                'mbiemer' => $request->mbiemer,
                'kompania' => $request->kompania,
                'nipti' => $request->nipti,
                'telefon' => $request->telefon,
                'id_qyteti'=> $request->id_qyteti,
                'adresa' => $request->adresa,
                'lagja' =>  $request->lagja,
                'fiskal_url' => $request->fiskal_url,
                'foto' => 'avatar.png',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            $user = User::find($id);

            // Shtim fiktiv i konfigurimeve.
            DB::table('para_konfigurimet')->insert([
                [
                    'id_admin' => $id,
                    'tipi' => 'logo_fature',
                    'vlera' => '',
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ],
                [
                    'id_admin' => $id,
                    'tipi' => 'subjekti_tregtar',
                    'vlera' => $request->kompania ? $request->kompania : '',
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ],
                [
                    'id_admin' => $id,
                    'tipi' => 'nuis',
                    'vlera' => $request->nipti ? $request->nipti : '',
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ],
                [
                    'id_admin' => $id,
                    'tipi' => 'telefon',
                    'vlera' => $request->telefon ? $request->telefon : '',
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ],
                [
                    'id_admin' => $id,
                    'tipi' => 'email',
                    'vlera' => $request->email ? $request->email : '',
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ],
                [
                    'id_admin' => $id,
                    'tipi' => 'adresa',
                    'vlera' => $request->adresa ? $request->adresa : '',
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ],
                [
                    'id_admin' => $id,
                    'tipi' => 'sasia_konvertuese',
                    'vlera' => false,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ],
                [
                    'id_admin' => $id,
                    'tipi' => 'emri_printerit',
                    'vlera' => '',
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s')
                ]
            ]);

            // Percaktojme rolin.
            $user->assignRole('admin');

            // Shtojme privilegjet e reja.
            foreach ($request->merrprivilegjet as $privilegji) {
                $permission = DB::table('permissions')->where('id', '=', $privilegji)->first();
                $user->givePermissionTo($permission->name);
            };

            // Shtojme dyqanin.
            DB::table('dyqanet')->insert([
                'id_admin' => $id,
                'id_qytetit' => $request->id_qytetit_dyqani,
                'dyqani' => $request->dyqani,
                'njesia_biznesit' => $request->njesia_biznesit,
                'adresa' => $request->adresadyqanit,
                'telefon' => $request->telefondyqani,
                'pershkrimi' => $request->pershkrimi
            ]);

            // Shtome monedhen.
            DB::table('para_monedhat')->insert([
                'id_admin' => $id,
                'monedha' => 'Albanian lek',
                'kodi' => 'ALL',
                'kursi_kembimit' => 1
            ]);

            // Shtojme shtetin.
            $idshteti = DB::table('para_shtetet')->insertGetId([
                'id_admin' => $id,
                'shteti' => 'Albania',
                'kodi' => 'ALB'
            ]);

            // Shtojme qytetin.
            DB::table('para_qytetet')->insert([
                'id_admin' => $id,
                'id_shteti' => $idshteti,
                'qyteti' => 'Tirane'
            ]);

            // Shtojme tipin e pageses.
            DB::table('para_tip_pagese')->insert([
                'id_admin' => $id,
                'vlera' => 'BANKNOTE',
                'tipi_pageses' => 'CASH',
                'pershkrimi_pageses' => 'Para në dorë'
            ]);

            // Shtojme TVSH.
            DB::table('para_tvsh')->insert([
                'id_admin' => $id,
                'vlera' => '20',
                'kodi' => 'A'
            ]);

            // Shtojme njesine matese.
            DB::table('artikuj_njesi_matese')->insert([
                'id_admin' => $id,
                'njesia' => 'cope',
                'simboli' => 'cope',
                'kodi' => 'XPP'
            ]);

            DB::commit();
            return redirect('/adminet/adminet')->with('mesazh', __('perkthime.suksesmsgeshtoadmin'));
        } catch (Exception $err) {
            DB::rollBack();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Rikthen view per te listuar administratoret.
    public function listoAdminet() {
        return view('adminet.listo_adminet');
    }

    // Liston punonjesit datatables.
    public function merrAdminet() {
        
        try {

            $perdorues = Auth::user();
            return DataTables::of(
                DB::table('users')
                    ->join('para_qytetet', 'para_qytetet.id', '=', 'users.id_qyteti')
                    ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
                    ->where([
                        ['model_has_roles.role_id','=', 1],
                        ['users.delete','=', false]
                    ])
                    ->
                    select('users.*', 'para_qytetet.qyteti')
                )
                ->filterColumn('fullname', function($query, $keyword) {
                    $query->where('users.emer', 'LIKE', ["%{$keyword}%"])
                        ->orWhere('users.mbiemer', 'LIKE', ["%{$keyword}%"]);
                })
                ->addColumn('admini', function ($row) {
                    return $row->emer.' '.$row->mbiemer;
                })
                ->addColumn('statusi', function ($row) {
                    if ($row->statusi) {
                        return '<span class="statusfature2">'.__('perkthime.statusadminaktin').'</span>';
                    } else {
                        return '<span class="statusfature1">'.__('perkthime.statusadminjoaktin').'</span>';
                    }
                })
                ->addColumn('action', function($row) use($perdorues) {
                    $privilegje = '';
                    if ($perdorues->can('perditesoadmin')) {
                        $privilegje .= '
                            <a href="javascript:;"
                                class="btn btn-sm btn-success"
                                onclick="kycuNeLlogari('."'". $row->id ."'".')"
                            >
                                <i class="far fa-eye"></i>
                            </a>
                        ';
                    }
                    if ($perdorues->can('modifikoprivilegjeadminit')) {
                        $privilegje .= '
                            <a href="/adminet/modifikoprivilegjeadminit/'. $row->id .' "
                                class="btn btn-sm btn-info"
                                data-toggle="tooltip" data-original-title="'.__('perkthime.tltperditesoprivilegjetadmin').'">
                                <i class="far fa-list-alt"></i>
                            </a>
                        ';
                    }
                    if ($perdorues->can('ndryshovlefshmerine')) {
                        $privilegje .= '
                            <a href="javascript:;"
                                class="btn btn-sm btn-secondary"
                                onclick="ndryshoVlefshmerine('."'". $row->id ."'".')"
                                data-toggle="tooltip"
                                data-original-title="'.__('perkthime.tltndryshovlefshmerinebtnadmin').'">
                                <i class="fa fa-hourglass-start"></i>
                            </a>
                        ';
                    }
                    if ($perdorues->can('caktivizoadminin') && $row->statusi) {
                        $privilegje .= '
                            <a href="javascript:;"
                                class="btn btn-sm btn-danger"
                                onclick="caktivizoPerdorues('."'". $row->id ."'".')"
                                data-toggle="tooltip"
                                data-original-title="'.__('perkthime.tltcaktivizobiznesinbtnadmin').'">
                                <i class="fa fa-user-times"></i>
                            </a>
                        ';
                    }
                    if ($perdorues->can('aktivizoadminin') && !$row->statusi) {
                        $privilegje .= '
                            <a href="javascript:;"
                                class="btn btn-sm btn-success"
                                onclick="aktivizoPerdorues('."'". $row->id ."'".')"
                                data-toggle="tooltip"
                                data-original-title="'.__('perkthime.tltaktivizobiznesinbtnadmin').'">
                                <i class="fa fa-check-square"></i>
                            </a>
                        ';
                    }
                    if ($perdorues->can('perditesoadmin')) {
                        $privilegje .= '
                            <a href="/adminet/perditesoadmin/'. $row->id .' "
                                class="btn btn-sm btn-warning"
                                data-toggle="tooltip"
                                data-original-title="'.__('perkthime.tltperditesoadmin').'">
                                <i class="far fa-edit"></i>                               
                            </a>
                        ';
                    }
                    if ($perdorues->can('fshijadmin')) {
                        $privilegje .= '
                            <a href="javascript:;" 
                                class="btn btn-sm btn-danger"
                                onclick="fshijAdmin('."'". $row->id ."'".')"
                                data-toggle="tooltip"
                                data-original-title="'.__('perkthime.tltfshijbtnadmin').'">
                                <i class="far fa-trash-alt"></i>   
                            </a>
                        ';
                    }
                    if ($row->fiskal_url) {
                        $ngjyraButonit = $row->fiskal_token ? "#46daed" : "#0f93a4";
                        $privilegje .= '
                            <a href="javascript:;"
                                class="btn btn-sm btn-primary"
                                style="background-color: '.$ngjyraButonit.'"
                                onclick="gjeneroTokenModal('."'". $row->id ."'".')"
                                data-toggle="tooltip"
                                data-original-title="'.__('perkthime.tlttokenfiskal').'">
                                <i class="fa fa-key"></i>
                            </a>
                        ';
                    }
                    return $privilegje;
                })
                ->rawColumns(['action', 'admini', 'statusi'])
                ->toJson();
        } catch(Exception $e) {
            return [];
        }

    }

    // Rikthen view per te perditesuar administratorin.
    public function perditesoAdminView($idadmin) {

        try {

            $admin = DB::table('users')
                ->where('users.id', '=', $idadmin)
                ->first();

            $qytetet = DB::table('para_qytetet')
                ->where([
                    ['para_qytetet.id_admin', Auth::id()],
                    ['para_qytetet.delete', '=', false]
                ])
                ->get();

            return view('adminet.perditeso_admin', compact('admin', 'qytetet'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }
    
    // Perditeson nje administrator.
    public function perditesoAdmin(Request $request) {

        $request->validate([
            'username' => 'required',
            'email'=> 'required',
            'emer' => 'required',
            'mbiemer'=> 'required',
            'id_qyteti'=> 'required',
            'nipti' => 'required'
        ]);

        try {

            $hasExistUsername = User::where([
                ['username', '=', $request->username],
                ['id', '!=', $request->id]
            ])->count();
            
            if ($hasExistUsername > 0) {
                return back()->with('info', __('perkthime.existadminusername'));
            }

            $hasExistEmail = User::where([
                ['email', '=', $request->email],
                ['id', '!=', $request->id]
            ])->count();

            if ($hasExistEmail > 0) {
                return back()->with('info', __('perkthime.existadminsemail'));
            }

            DB::table('users')
            ->where('id', $request->id)
            ->update([
                'emer' => $request->emer,
                'mbiemer'=> $request->mbiemer,
                'username' => $request->username,
                'email' => $request->email,
                'kompania'=> $request->kompania,
                'nipti' => $request->nipti,
                'telefon'=> $request->telefon,
                'id_qyteti'=> $request->id_qyteti,
                'adresa'=> $request->adresa,
                'lagja'=> $request->lagja,
                'fiskal_url' => $request->fiskal_url
            ]);

            return redirect('/adminet/adminet')->with('mesazh', __('perkthime.updatemsadmin'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Perditeson privilegjet e administratorit.
    public function ndryshoFjalekaliminAdminit(Request $request) {

        $request->validate([
            'fjalekalimiiri' => 'required|min:8',
            'konfirmfjalekalim' => 'required|min:8'
        ]);

        try {

                if($request->fjalekalimiiri == $request->konfirmfjalekalim) {
                    DB::table('users')
                        ->where('id', '=', $request->id)
                        ->update([
                            'password' => Hash::make($request->fjalekalimiiri),
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);

                    return redirect('/adminet/adminet')->with('mesazh', __('perkthime.fjalekalimundryshua'));

                } else {
                    return back()->with('gabim', __('perkthime.fjalekalimetnukperputhen'));
                }

        } catch(Exception $e) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Fshij nje admin (thjesht ndyshon gjendjen)
    public function fshijAdmin(Request $request) {

        try {

            $request->validate([
                'idadmin' => 'required|integer',
            ]);

            DB::table('users')
            ->where('id', $request->idadmin)
            ->update([
                'delete'=> true
            ]);

            return back()->with('mesazh', __('perkthime.deletemsadm'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Rikthen view per te modifikuar privilegjet e administratorit.
    public function modifikoPrivilegjeAdminitView($idAdmin) {

        try {

            $privilegjet = DB::table('permissions')
            ->where('is_public', '=', true)
            ->orderBy('category', 'ASC')
            ->get();

            $privilegjetKategori = $privilegjet->groupBy('category');
            $admin = User::find($idAdmin);
            $privilegjetEAdminit = DB::table('model_has_permissions')
            ->where('model_id', '=', $idAdmin)
            ->get();

            return view('adminet.edit_privilegjet_adminit', compact('privilegjetKategori', 'privilegjetEAdminit', 'admin'));
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Perditeson privilegjet e administratorit.
    public function modifikoPrivilegjeAdminit(Request $request) {

        try {

            DB::beginTransaction();

            $admin = User::find($request->idAdmin);
            // Fshijm te gjithe privilegjet qe ka ky admin.
            DB::table('model_has_permissions')
            ->where('model_id', $request->idAdmin)
            ->delete();

            if ($request->merrprivilegjet) {
                // Shtojme privilegjet e reja.
                foreach ($request->merrprivilegjet as $privilegji) {
                    $permission = DB::table('permissions')->where('id', '=', $privilegji)->first();
                    $admin->givePermissionTo($permission->name);
                };

                // Marrim rolet qe ka ky admin per ti modifikuar privilegjet.
                $rolet = DB::table('roles')->where('id_admin', '=', $request->idAdmin)->get('id');
                foreach ($rolet as $roli) {
                    $roliObject = Role::find($roli->id);
                    $privilegjetERolit = DB::table('role_has_permissions')->where('role_id', '=', $roli->id)->get();
                    foreach ($privilegjetERolit as $privilegji) {
                        if (!collect($request->merrprivilegjet)->contains($privilegji->permission_id)) {
                            $roliObject->revokePermissionTo($privilegji->permission_id);
                        }
                    }
                };
            } else {
                $rolet = DB::table('roles')->where('id_admin', '=', $request->idAdmin)->get('id');
                foreach ($rolet as $roli) {
                    DB::table('role_has_permissions')
                    ->where('role_id', '=', $roli->id)
                    ->delete();
                };
            }
            DB::commit();
            return redirect('/adminet/adminet')->with('mesazh', __('perkthime.updateprivilegjeadmin'));

        } catch (Exception $err) {
            DB::rollBack();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Perditeson vlefshmerine e administratorit.
    public function ndryshoVlefshmerine(Request $request) {

        try {

            DB::beginTransaction();

            $request->validate([
                'id_user' => 'required|integer',
                'vlefshmeria' => 'required',
            ]);

            DB::table('users')
            ->where('id', $request->id_user)
            ->update([
                'vlefshmeria'=> $request->vlefshmeria
            ]);

            DB::table('users')
            ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
            ->where([
                ['id_admin', '=', $request->id_user],
                ['model_has_roles.role_id', '!=', 2],
                ['model_has_roles.role_id', '!=', 3]
            ])
            ->update([
                'vlefshmeria'=> $request->vlefshmeria
            ]);

            DB::table('historiku_vlefshmerise_admin')->insert([
                'id_admin' => $request->id_user,
                'vlefshmeria' => $request->vlefshmeria,
                'shenime' => $request->shenime
            ]);

            DB::commit();
            return back()->with('mesazh', __('perkthime.ndryshovlefshmerinesikses'));

        } catch (Exception $err) {
            DB::rollBack();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Caktivizon nje administrator.
    public function caktivizoAdministratorin(Request $request) {

        try {

            DB::beginTransaction();

            $request->validate([
                'idadmin' => 'required|integer'
            ]);

            DB::table('users')
            ->where('id', $request->idadmin)
            ->update([
                'statusi'=> false
            ]);

            DB::table('users')
            ->join('model_has_roles', 'model_has_roles.model_id', '=', 'users.id')
            ->where([
                ['id_admin', '=', $request->idadmin],
                ['model_has_roles.role_id', '!=', 2],
                ['model_has_roles.role_id', '!=', 3]
            ])
            ->update([
                'statusi'=> false
            ]);

            DB::commit();
            return back()->with('mesazh', __('perkthime.caktivizosikses'));

        } catch (Exception $err) {
            DB::rollBack();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Aktivizon nje administrator.
    public function aktivizoAdministratorin(Request $request) {

        try {

            $request->validate([
                'idadmin' => 'required|integer'
            ]);

            DB::table('users')
            ->where('id', $request->idadmin)
            ->update([
                'statusi'=> true
            ]);

            return back()->with('mesazh', __('perkthime.aktivizosikses'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Aktivizon nje administrator.
    public function gjeneroTokenFiskal(Request $request) {

        try {

            $request->validate([
                'id_user' => 'required|integer',
                'email' => 'required',
                'password' => 'required'
            ]);

            $fiskalUrl = User::find($request->id_user)->fiskal_url;
            $response = Http::post($fiskalUrl.'/login', [
                'email' => $request->email,
                'password' => $request->password,
            ]);

            if ($response->getStatusCode() == 200) {
                if ($response->header('Authorization')) {
                    $token = $response->header('Authorization');
                    DB::table('users')
                    ->where('id', $request->id_user)
                    ->update([
                        'fiskal_token' => $token
                    ]);
                } else {
                    return back()->with('info', __('perkthime.kreencialetegabuaratokenfiskal'));
                }
            } else {
                return back()->with('info', __('perkthime.kreencialetegabuaratokenfiskal'));
            }

            return back()->with('mesazh', __('perkthime.succtokengjener'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Kycu ne nje biznes tjter.
    public function kycuNeLlogariMeId(Request $request) {

        try {

            $request->validate([
                'id_user' => 'required|integer',
            ]);

            Auth::loginUsingId($request->id_user);

            return redirect('/');
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }
}
