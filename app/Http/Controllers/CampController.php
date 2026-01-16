<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCampRequest;
use App\Http\Requests\UpdateCampRequest;
use App\Models\Camp;
use Illuminate\Http\Request;

class CampController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q');
        $camps = Camp::query()
            ->when($q, fn($s) => $s->where('name','like',"%$q%")->orWhere('location','like',"%$q%"))
            ->orderByDesc('start_date')
            ->paginate(10)
            ->withQueryString();

        return view('camps.index', compact('camps','q'));
    }

    public function create()
    {
        return view('camps.create');
    }

    public function store(StoreCampRequest $request)
    {
        Camp::create($request->validated());
        return redirect()->route('camps.index')->with('ok','Campamento creado.');
    }

    public function edit(Camp $camp)
    {
        return view('camps.edit', compact('camp'));
    }

    public function update(UpdateCampRequest $request, Camp $camp)
    {
        $camp->update($request->validated());
        return redirect()->route('camps.index')->with('ok','Campamento actualizado.');
    }

    public function destroy(Camp $camp)
    {
        $camp->delete();
        return redirect()->route('camps.index')->with('ok','Campamento eliminado.');
    }

    public function show(Camp $camp)
    {
        return redirect()->route('camps.edit', $camp);
    }
}
