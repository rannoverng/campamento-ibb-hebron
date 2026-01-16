<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRegistrationRequest;
use App\Http\Requests\UpdateRegistrationRequest;
use App\Models\Camp;
use App\Models\Camper;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;

class RegistrationController extends Controller
{
    public function index(Request $request)
    {
        $campId = $request->get('camp_id');
        $status = $request->get('status');
        $q = $request->get('q');

        $camps = Camp::orderByDesc('start_date')->get();

        $registrations = Registration::query()
            ->with(['camp','camper.church'])
            ->when($campId, fn($s) => $s->where('camp_id', $campId))
            ->when($status, fn($s) => $s->where('status', $status))
            ->when($q, function($s) use ($q) {
                $s->whereHas('camper', function($c) use ($q) {
                    $c->where('first_name','like',"%$q%")
                      ->orWhere('last_name','like',"%$q%")
                      ->orWhere('dni','like',"%$q%");
                });
            })
            ->orderByDesc('registered_at')
            ->paginate(12)
            ->withQueryString();

        return view('registrations.index', compact('registrations','camps','campId','status','q'));
    }

    public function create(Request $request)
    {
        $camps = Camp::orderByDesc('start_date')->get();
        $defaultCampId = $request->get('camp_id');
        return view('registrations.create', compact('camps','defaultCampId'));
    }

    public function store(StoreRegistrationRequest $request)
    {
        $data = $request->validated();
        $data['registered_at'] = now();

        try {
            Registration::create($data);
        } catch (QueryException $e) {
            return back()->withInput()->withErrors(['camper_id' => 'Este campero ya está inscrito en este campamento.']);
        }

        return redirect()->route('registrations.index', ['camp_id' => $data['camp_id']])
            ->with('ok','Inscripción registrada.');
    }

    public function edit(Registration $registration)
    {
        $camps = Camp::orderByDesc('start_date')->get();
        return view('registrations.edit', compact('registration','camps'));
    }

    public function update(UpdateRegistrationRequest $request, Registration $registration)
    {
        $registration->update($request->validated());
        return redirect()->route('registrations.index', ['camp_id' => $registration->camp_id])
            ->with('ok','Inscripción actualizada.');
    }

    public function destroy(Registration $registration)
    {
        $campId = $registration->camp_id;
        $registration->delete();
        return redirect()->route('registrations.index', ['camp_id' => $campId])
            ->with('ok','Inscripción eliminada.');
    }

    public function show(Registration $registration)
    {
        return redirect()->route('registrations.edit', $registration);
    }
}
