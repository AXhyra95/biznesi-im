<?php

namespace App\Http\Controllers\Parametrat;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Exception;
use DataTables;

class Privilegjet extends Controller 
{

    // Rikthen view per te shfaqur privilegjet.
    public function hapPrivilegjet() {
        return view('parametrat.privilegjet');
    }

    // Liston privilegjet datatables.
    public function listoPrivilegjet() {

        try {

            $perdorues = Auth::user();
            return DataTables::of(DB::table('permissions'))
                ->addColumn('action', function($row) use($perdorues) {
                    $privilegje = '';
                    if ($perdorues->can('perditesoprivilegjet')) {
                        $privilegje .= '
                            <a href="javascript:;"
                                class="btn btn-sm btn-warning"
                                onclick="perditesoPrivilegjin(
                                    '."'". $row->id ."'".',
                                    '."'". $row->name ."'".',
                                    '."'". $row->desc ."'".',
                                    '."'". $row->category ."'".'
                                )"
                                data-toggle="tooltip" data-original-title="'.__('perkthime.tltperditesoprivilegj').'">
                                <i class="far fa-edit"></i>                               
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

    // Perditeson nje privilegj.
    public function perditesoPrivilegjin(Request $request) {

        $request->validate([
            'idprivilegji' => 'required|integer',
            'name' => 'required',
            'category' => 'required'
        ]);

        try {

            DB::table('permissions')
                ->where('id', $request->idprivilegji)
                ->update([
                    'category' => $request->category,
                    'desc' => $request->desc
                ]);

            return back()->with('mesazh', __('perkthime.updatemsgprivilegj'));
   
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

}