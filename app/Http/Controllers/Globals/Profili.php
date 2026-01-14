<?php

namespace App\Http\Controllers\Globals;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use App\Models\User;
use Exception;
use File;

class Profili extends Controller
{

    // Rikthen view per te pare profilin
    public function shikoProfilin(Request $request) {
        
        try {

            // $qytetet = DB::table('para_qytetet')
            //     ->where('delete', false)
            //     ->get();

            $perdoruesi = DB::table('users')
                ->leftJoin('para_qytetet', 'para_qytetet.id', '=', 'users.id_qyteti')
                ->leftJoin('para_shtetet', 'para_shtetet.id', '=', 'para_qytetet.id_shteti')
                ->where('users.id', Auth::id())
                ->select('users.*', 'para_qytetet.qyteti', 'para_shtetet.shteti', 'para_qytetet.id_shteti')
                ->first();

            return view('globals.profili', compact('perdoruesi'));
            
        } catch (Exception $err) {            
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
        
    } 

    // Perditeson te dhenat e profilit 
    function perditesoProfilin(Request $request) {
    
        $validated = $request->validate([
            'username' => 'required',
            'email' => 'required',
            'emer' => 'required',
            'mbiemer' => 'required',
            // 'id_qyteti' => 'required|integer',
            'adresa' => 'required',
            'telefon' => 'required'
        ]);

        try {

            DB::table('users')
                ->where('id', Auth::id())
                ->update([
                    'username' => $request->username,
                    'email' => $request->email,
                    'emer' => $request->emer,
                    'mbiemer' => $request->mbiemer,
                    // 'id_qyteti' => $request->id_qyteti,
                    'adresa' => $request->adresa,
                    'lagja' => $request->lagja,
                    'telefon' => $request->telefon,
                    'rruga' => $request->rruga,
                ]
            );

            return back()->with('mesazh', __('perkthime.updatemsprfadm'));

        } catch (Exception $err) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Ndrysho fjalkalimin.
    public function ndryshoFjalekalimin(Request $request) {

        $request->validate([
            'fjalekalimivjeter' => 'required',
            'fjalekalimiri' => 'required|min:8',
            'konfirmofjalekalim' => 'required|min:8'
        ]);

        try {

            $perdoruesit = Auth::user();
            if(Hash::check($request->fjalekalimivjeter, $perdoruesit->password)) {
                if($request->fjalekalimiri == $request->konfirmofjalekalim) {
                    DB::table('users')
                        ->where('id', '=', $perdoruesit->id)
                        ->update([
                            'password' => Hash::make($request->fjalekalimiri),
                            'updated_at' => date('Y-m-d H:i:s')
                        ]);
                        
                    return back()->with('mesazh', __('perkthime.fjalekalimundryshua'));

                } else {
                    return back()->with('gabim', __('perkthime.fjalekalimetnukperputhen'));
                }               
            } else {
                return back()->with('gabim', __('perkthime.fjalekalimivjetergabuar'));
            }

        } catch(Exception $e) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }

    // Ndryshon foton e profilit.
    public function ndryshoFoton(Request $request) {
       
        $request->validate([
            'fotografia' => 'required'
        ]);

        try {

            $image = $request->fotografia;
            $image = str_replace('data:image/png;base64,', '', $image);
            $image = str_replace(' ', '+', $image);
            $imageName = 'profile-photo-' . time() .'.'.'png';

            File::put(public_path(). '/img/fotoprofili/' . $imageName, base64_decode($image));
            $user = User::find(Auth::id());
            File::delete(public_path(). '/img/fotoprofili/' . $user->foto);

            DB::table('users')
                ->where('id', '=', Auth::id())
                ->update([
                    'foto' => $imageName,
                    'updated_at' => date('Y-m-d H:i:s')
                ]);

            return back()->with('mesazh', __('perkthime.fotouperditesua'));

        } catch(Exception $e) {
            return back()->with('gabim', __('perkthime.dicshkoikeq'));
        }
    }
    
}
