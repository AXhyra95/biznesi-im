<?php

namespace App\Http\Controllers\Parametrat;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Exception;
use DataTables;
use App\Helper\Helper;

class MenyraPageses extends Controller
{

    // Rikthen view per te krijuar menyre pagese
    public function krijoMenyrePagese() {

        try {

            $merrMenyratEPageses = Storage::get('data_json/menyrat_pageses.php');
            $menyratEPagesave = json_decode($merrMenyratEPageses);

            $menyratEShtuara = DB::table('para_tip_pagese')
                ->where([
                    ['delete', '=', false],
                    ['id_admin', '=', Helper::getIdAdmin()]
                ])
                ->get();

            $menyrateELira = [];

            foreach ($menyratEPagesave as $key => $menyrapageses) {
                $x = false;
                foreach ($menyratEShtuara as $key => $menyraShtuar) {
                    if ($menyrapageses->value == $menyraShtuar->vlera) {
                        $x = true;
                    }
                }
                if (!$x) {
                    array_push($menyrateELira, $menyrapageses);
                }
            }

            return view('parametrat.tippagese', compact('menyrateELira'));
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Liston menyrat e pageses datatables
    public function listoMenyratePagese() {

        try {

            $perdorues = Auth::user();

            return DataTables::of(DB::table('para_tip_pagese')
                    ->where([
                        ['delete', '=', false],
                        ['id_admin', '=', Helper::getIdAdmin()]
                    ])
                )
                ->addColumn('action', function($row) use($perdorues) {
                    $privilegje = '';
                    // if ($perdorues->can('perditesomenyrepagese')) {
                    //     $privilegje .= '
                    //         <a href="javascript:;"
                    //             class="btn btn-sm btn-warning"
                    //             onclick="editometodepagese(
                    //                 '."'". $row->id ."'".',
                    //                 '."'". $row->tipi_pageses ."'".'
                    //             )"
                    //             data-toggle="tooltip" data-original-title="'.__('perkthime.tltperditesomnpag').'">
                    //             <i class="far fa-edit"></i>                               
                    //         </a>'
                    //     ;
                    // }
                    if ($perdorues->can('fshijmenyrepagese')) {
                        $privilegje .= '
                            <a href="javascript:;" 
                                class="btn btn-sm btn-danger"
                                onclick="fshijmetodepagese(
                                    '."'". $row->id ."'".'
                                )"
                                data-toggle="tooltip" data-original-title="'.__('perkthime.tltfshijbtnmnpag').'">
                                <i class="far fa-trash-alt"></i>   
                            </a>'
                        ;
                    }
                    return $privilegje;
                })
                ->toJson();
        } catch(Exception $e) {
            return [];
        }

    }

    // Shton nje menyre pagese ne sistem
    public function shtoMenyrePagese(Request $request) {

        $request->validate([
            'tipi_pageses' => 'required'
        ]);
        $merrMenyratEPageses = Storage::get('data_json/menyrat_pageses.php');
        $menyratEPagesaveJson = json_decode($merrMenyratEPageses);
        $menyratEPagesave = collect($menyratEPagesaveJson);
        $menyraPageses = $menyratEPagesave->where('value', $request->tipi_pageses)->first();

        try {

            DB::table('para_tip_pagese')->insert([
                'id_admin' => Helper::getIdAdmin(),
                'vlera' => $menyraPageses->value,
                'tipi_pageses' => $menyraPageses->paymentType,
                'pershkrimi_pageses' => $menyraPageses->text
            ]);

            return back()->with('mesazh', __('perkthime.suksesmsgmpagese'));
        } catch (Exception $err) {
           return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Perditeson nje menyre pagese
    public function perditesoMetodenePageses(Request $request) {

        $request->validate([
            'idtipipageses' => 'required|integer',
            'tipi_pageses' => 'required'
        ]);

        try {

            DB::table('para_tip_pagese')
                ->where('id', $request->idtipipageses)
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->update([
                    'tipi_pageses' => $request->tipi_pageses
                ]);

            return back()->with('mesazh', __('perkthime.updatemsgmpagese'));
        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Fshin metoden e pageses
    public function fshijMetodenePageses(Request $request) {

        $request->validate([
            'idtippageseperfshirje' => 'required|integer',
        ]);

        try {

            DB::table('para_tip_pagese')
                ->where('id', $request->idtippageseperfshirje)
                ->where('id_admin', '=', Helper::getIdAdmin())
                ->update([
                    'delete' => true
                ]);

            return back()->with('mesazh', __('perkthime.deletemsgmpag'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }

    }

}