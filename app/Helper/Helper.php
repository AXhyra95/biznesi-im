<?php

namespace App\Helper;

use Illuminate\Support\Facades\Auth;

class Helper {
    
    public static function getIdAdmin() {
        $idAdmin = Auth::id();
        if (Auth::user()->roles()->pluck('name')[0] != 'admin' && Auth::user()->roles()->pluck('name')[0] != 'superadmin') {
            $idAdmin = Auth::user()->id_admin;
        }
        return $idAdmin;
    }

    public static function isAdmin() {
        if (Auth::user()->roles->pluck('name')[0] == 'admin') {
            return true;
        } else {
            return false;
        }
    }

    // Kthejme ne tekst te perkthuer menyren e identifikimit.
    public static function merrMenyrenEIdentifikimit($type) {
        $marrimTekstin = "";
        switch ($type) {
            case 'NUIS':
                $marrimTekstin = __('perkthime.nuismenyreidentifikimi');
                break;
            case 'ID':
                $marrimTekstin = __('perkthime.idmenyreidentifikimi');
                break;
            case 'PASS':
                $marrimTekstin = __('perkthime.passmenyreidentifikimi');
                break;
            case 'VAT':
                $marrimTekstin = __('perkthime.vatmenyreidentifikimi');
                break;
            case 'TAX':
                $marrimTekstin = __('perkthime.taxmenyreidentifikimi');
                break;
            case 'SOC':
                $marrimTekstin = __('perkthime.socmenyreidentifikimi');
                break;
        }
        return $marrimTekstin;
    }

    // Rikthen tekstin dhe ngjyren e statusit te rezervimit.
    public static function merrTekstinDheNgyrenEStatusitTeRezervimit($value) {
        $statusiDhomesText = '';
        $statusiDhomesNgjyre = '';
        if ($value->id_statusi == 1) {
            $statusiDhomesText = __('perkthime.konfirmuarstatusrezervim');
            $statusiDhomesNgjyre = '#4ca64c';
        } else if($value->id_statusi == 4) {
            $statusiDhomesText = __('perkthime.nedhomestatusrezervim');
            $statusiDhomesNgjyre = '#fba69c';
        } else if($value->id_statusi == 5) {
            $statusiDhomesText = __('perkthime.delngadhomastatusrezervim');
            $statusiDhomesNgjyre = '#79c8df';
        } else if($value->id_statusi == 6) {
            $statusiDhomesText = __('perkthime.nepritjestatusrezervim');
            $statusiDhomesNgjyre = '#f9e374';
        } else if($value->id_statusi == 2) {
            $statusiDhomesText = __('perkthime.larguarpapaguarstatusrezervim');
            $statusiDhomesNgjyre = '#df9a05';
        } else if($value->id_statusi == 3) {
            $statusiDhomesText = __('perkthime.anulluarstatusrezervim');
            $statusiDhomesNgjyre = 'red';
        }

        return collect([
            'statusiDhomesText' => $statusiDhomesText,
            'statusiDhomesNgjyre' => $statusiDhomesNgjyre
        ]);

    }
}
