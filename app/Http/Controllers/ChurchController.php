<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreChurchRequest;
use App\Http\Requests\UpdateChurchRequest;
use App\Models\Church;
use Illuminate\Http\Request;

class ChurchController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->get('q');
        $churches = Church::query()
            ->when($q, fn($s) => $s->where('name','like',"%$q%")->orWhere('city','like',"%$q%"))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('churches.index', compact('churches','q'));
    }

    public function create()
    {
        return view('churches.create');
    }

    public function store(StoreChurchRequest $request)
    {
        Church::create($request->validated());
        return redirect()->route('churches.index')->with('ok','Iglesia registrada.');
    }

    public function edit(Church $church)
    {
        return view('churches.edit', compact('church'));
    }

    public function update(UpdateChurchRequest $request, Church $church)
    {
        $church->update($request->validated());
        return redirect()->route('churches.index')->with('ok','Iglesia actualizada.');
    }

    public function destroy(Church $church)
    {
        $church->delete();
        return redirect()->route('churches.index')->with('ok','Iglesia eliminada.');
    }

    public function show(Church $church)
    {
        return redirect()->route('churches.edit', $church);
    }
}
