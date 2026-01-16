<?php

namespace App\Http\Controllers;

use App\Models\Camp;
use App\Models\Group;
use App\Models\Assignment;
use App\Services\DistributionService;

class DistributionController extends Controller
{
    public function page(int $campId)
    {
        $camp = Camp::findOrFail($campId);

        $order = ['Rojo','Azul','Verde','Amarillo','Naranja','Morado','Blanco','Negro'];

        $groups = Group::where('camp_id', $campId)->get()
            ->sortBy(fn($g) => ($g->sex === 'M' ? 0 : 1) * 100 + array_search($g->name, $order));

        $membersByGroup = Assignment::where('camp_id', $campId)
            ->with(['group','camper.church'])
            ->get()
            ->groupBy(fn($a) => $a->group->sex.'-'.$a->group->name);

        return view('distribution.page', compact('camp','groups','membersByGroup'));
    }

    public function runFixed(DistributionService $svc, int $campId)
    {
        $svc->distributeBalancedByAgeFixedGroups($campId, 8);
        return redirect()->route('distribution.page', $campId)->with('ok','Distribución realizada (8 varones / 8 mujeres).');
    }
}
