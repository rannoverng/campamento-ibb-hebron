<?php

namespace App\Http\Controllers;

use App\Models\Camp;
use App\Models\Camper;
use App\Models\Church;
use App\Models\Registration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuickRegistrationController extends Controller
{
    public function index(Request $request)
    {
        $camps = Camp::orderByDesc('start_date')->get();
        $churches = Church::orderBy('name')->get();
        $campId = $request->get('camp_id') ?? $camps->first()?->id;

        return view('quick.index', compact('camps','campId','churches'));
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'camp_id' => ['required','exists:camps,id'],
            'camper_id' => ['required','exists:campers,id'],
        ]);

        try {
            Registration::create([
                'camp_id' => $data['camp_id'],
                'camper_id' => $data['camper_id'],
                'registered_at' => now(),
                'status' => 'CONFIRMADO',
            ]);
        } catch (\Illuminate\Database\QueryException $e) {
            return redirect()
                ->route('quick.index', ['camp_id' => $data['camp_id']])
                ->with('warn', 'Ya estaba inscrito en este campamento.')
                ->with('quick_reset', true);
        }

        return redirect()
            ->route('quick.index', ['camp_id' => $data['camp_id']])
            ->with('ok', 'Inscripción confirmada.')
            ->with('quick_reset', true);
    }

    public function createAndRegister(Request $request)
    {
        $data = $request->validate([
            'camp_id' => ['required','exists:camps,id'],

            'dni' => ['nullable','string','max:20','unique:campers,dni'],
            'first_name' => ['required','string','max:100'],
            'last_name' => ['required','string','max:120'],
            'birth_date' => ['required','date'],
            'sex' => ['required','in:M,F'],
            'believer' => ['required','boolean'],
            'education_level' => ['required','in:PRIMARIA,SECUNDARIA,TECNICO,UNIVERSITARIO,POSGRADO,OTRO'],
            'church_id' => ['required','exists:churches,id'],
            'phone' => ['nullable','string','max:30'],
        ]);

        return DB::transaction(function () use ($data) {
            $camper = Camper::create([
                'church_id' => $data['church_id'],
                'dni' => $data['dni'] ?? null,
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'birth_date' => $data['birth_date'],
                'sex' => $data['sex'],
                'believer' => (bool)$data['believer'],
                'education_level' => $data['education_level'],
                'phone' => $data['phone'] ?? null,
                'notes' => null,
            ]);

            Registration::create([
                'camp_id' => $data['camp_id'],
                'camper_id' => $camper->id,
                'registered_at' => now(),
                'status' => 'CONFIRMADO',
            ]);

            return redirect()
                ->route('quick.index', ['camp_id' => $data['camp_id']])
                ->with('ok', 'Campero creado e inscrito.')
                ->with('quick_reset', true);
        });
    }
}
