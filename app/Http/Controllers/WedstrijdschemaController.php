<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class WedstrijdschemaController extends Controller
{
    public function index()
    {
        $wedstrijden = DB::table('wedstrijd')
            ->join('veld', 'veld.id', '=', 'wedstrijd.veld_id')
            ->join('team as thuisteam', 'thuisteam.id', '=', 'wedstrijd.thuisteam_id')
            ->join('team as uitteam', 'uitteam.id', '=', 'wedstrijd.uitteam_id')
            ->orderBy('wedstrijd.begintijd')
            ->orderBy('veld.veldnummer')
            ->get([
                'wedstrijd.begintijd',
                'veld.veldnummer',
                'thuisteam.naam as thuisteam',
                'uitteam.naam as uitteam',
            ]);

        return view('wedstrijdschema', compact('wedstrijden'));
    }
}
