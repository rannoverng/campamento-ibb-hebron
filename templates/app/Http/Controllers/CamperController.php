<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCamperRequest;
use App\Http\Requests\UpdateCamperRequest;
use App\Models\Camper;
use App\Models\Church;
use Illuminate\Http\Request;

class CamperController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q');

        $campers = Camper::query()
            ->with('church')
            ->when($q, function($s) use ($q) {
                $s->where(function($w) use ($q) {
                    $w->where('first_name','like',"%$q%")
                      ->orWhere('last_name','like',"%$q%")
                      ->orWhere('dni','like',"%$q%");
                })
                ->orWhereHas('church', fn($c) => $c->where('name','like',"%$q%"));
            })
            ->orderBy('last_name')
            ->paginate(12)
            ->withQueryString();

        return view('campers.index', compact('campers','q'));
    }

    public function create()
    {
        $churches = Church::orderBy('name')->get();
        $levels = $this->educationLevels();
        return view('campers.create', compact('churches','levels'));
    }

    public function store(StoreCamperRequest $request)
    {
        Camper::create($request->validated());
        return redirect()->route('campers.index')->with('ok','Campero registrado.');
    }

    public function edit(Camper $camper)
    {
        $churches = Church::orderBy('name')->get();
        $levels = $this->educationLevels();
        return view('campers.edit', compact('camper','churches','levels'));
    }

    public function update(UpdateCamperRequest $request, Camper $camper)
    {
        $camper->update($request->validated());
        return redirect()->route('campers.index')->with('ok','Campero actualizado.');
    }

    public function destroy(Camper $camper)
    {
        $camper->delete();
        return redirect()->route('campers.index')->with('ok','Campero eliminado.');
    }

    public function show(Camper $camper)
    {
        return redirect()->route('campers.edit', $camper);
    }

    private function educationLevels(): array
    {
        return ['PRIMARIA','SECUNDARIA','TECNICO','UNIVERSITARIO','POSGRADO','OTRO'];
    }
}
