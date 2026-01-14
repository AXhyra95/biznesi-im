<?php

namespace App\Http\Controllers\Parametrat;

use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Exception;
use DataTables;
use App\Helper\Helper;

class Rolet extends Controller 
{

    // Rikthen view per te krijuar role.
    public function krijoRol() {
        return view('parametrat.rolet');
    }

    // Hapim view per te perditesuar privilegjet e nje roli.
    public function perditesoPrivilegjetRolitView($rolId) {

        try {

            $privilegjetERolit = DB::table('role_has_permissions')
            ->where('role_id', '=', $rolId)
            ->get();
            $roli = Role::find($rolId);
            // Kryesisht kur hapim view perditesimi te cilat jane parameter 'id', kryhen kontrolle per te shmangur vendosjen manuale te id-se nga perdoruesi, duke perfituar nje akses te pa autorizuar.
            if ($roli->id_admin != Helper::getIdAdmin()) {
                return back()->with('info', __('perkthime.nukkeniaksesperketerol'));
            }

            $privilegjet = DB::table('model_has_permissions')
            ->join('permissions', 'model_has_permissions.permission_id', '=', 'permissions.id')
            ->where('model_has_permissions.model_id', '=', Helper::getIdAdmin())
            ->select('permissions.*')
            ->get();
            $privilegjetKategori = $privilegjet->groupBy('category');

            return view('parametrat.edit_privilegjet_rolit', compact('roli', 'privilegjetERolit', 'privilegjetKategori'));

        } catch(Exception $e) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Hapim view per te perditesuar privilegjet e nje roli.
    public function perditesoPrivilegjetRolit(Request $request) {

        try {

            DB::beginTransaction();
            $roli = Role::find($request->idRole);
            // Kryesisht kur hapim view perditesimi te cilat jane parameter 'id', kryhen kontrolle per te shmangur vendosjen manuale te id-se nga perdoruesi, duke perfituar nje akses te pa autorizuar.
            if ($roli->id_admin != Helper::getIdAdmin()) {
                return back()->with('info', __('perkthime.nukkeniaksesperketerol'));
            }
            // Fshijm te gjithe privilegjet qe ka ky rol.
            DB::table('role_has_permissions')
            ->where('role_id', $request->idRole)
            ->delete();
            // Shtojme privilegjet e reja.
            foreach ($request->merrprivilegjet as $privilegji) {
                $permission = DB::table('permissions')->where('id', '=', $privilegji)->first();
                $roli->givePermissionTo($permission->name);
            };
            DB::commit();
            return redirect('/parametra/rolet')->with('mesazh', __('perkthime.suksesmseditprivilegj'));;

        } catch(Exception $e) {
            DB::rollBack();
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Liston rolet datatables.
    public function listoRolet() {

        try {

            $perdorues = Auth::user();
            return DataTables::of(DB::table('roles')
                    ->where('id_admin', '=', Helper::getIdAdmin())
                )
                ->addColumn('action', function($row) use($perdorues) {
                    $privilegje = '';
                    if ($perdorues->can('perditesorolet')) {
                        $privilegje .= '
                            <a href="javascript:;"
                                class="btn btn-sm btn-warning"
                                onclick="editoRolin(
                                    '."'". $row->id ."'".',
                                    '."'". $row->name ."'".',
                                    '."'". $row->desc ."'".',
                                )"
                                data-toggle="tooltip" data-original-title="'.__('perkthime.tltperditesorole').'">
                                <i class="far fa-edit"></i>                               
                            </a>
                        ';
                    }
                    if ($perdorues->can('fshijrolet')) {
                        $privilegje .= '
                            <a href="javascript:;" 
                                class="btn btn-sm btn-danger"
                                onclick="fshijRolin(
                                    '."'". $row->id ."'".'
                                )"
                                data-toggle="tooltip" data-original-title="'.__('perkthime.tltfshijbtnrole').'">
                                <i class="far fa-trash-alt"></i>   
                            </a>
                        ';
                    }
                    if ($perdorues->can('perditesoprivilegjetrolit')) {
                        $privilegje .= '
                            <a href="/parametra/perditesoprivilegjetrolit/'. $row->id .' "
                                class="btn btn-sm btn-info"
                                data-toggle="tooltip" data-original-title="'.__('perkthime.tltperditesoprivilegjet').'">
                                <i class="far fa-list-alt"></i>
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

    // Shton nje rol ne sitem.
    public function shtoRolin(Request $request) {

        $request->validate([
            'name' => 'required'
        ]);

        try {

            DB::table('roles')
                ->insert([
                    'id_admin' => Helper::getIdAdmin(),
                    'name' => $request->name,
                    'guard_name' => 'web',
                    'desc' => $request->desc
                ]);

            return back()->with('mesazh', __('perkthime.suksesmsgrole'));
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

    // Perditeson nje rol.
    public function perditesoRolin(Request $request) {

        $request->validate([
            'idroli' => 'required|integer',
            'name' => 'required'
        ]);

        try {

            DB::table('roles')
                ->where('id', $request->idroli)
                ->where('id_admin', Helper::getIdAdmin())
                ->update([
                    'name' => $request->name,
                    'desc' => $request->desc
                ]);

            return back()->with('mesazh', __('perkthime.updatemsgrole'));
   
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Fshin rolin.
    public function fshijRolin(Request $request) {

        $request->validate([
            'idroli' => 'required|integer',
        ]);

        try {

            DB::table('roles')
                ->where('id', $request->idroli)
                ->where('id_admin', Helper::getIdAdmin())
                ->delete();

            return back()->with('mesazh', __('perkthime.deletemsgrle'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

}