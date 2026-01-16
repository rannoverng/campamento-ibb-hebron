<?php

namespace App\Http\Controllers;

use App\Models\Camper;
use Illuminate\Http\Request;

class CamperSearchController extends Controller
{
    public function search(Request $request)
    {
        $term = trim((string)$request->get('q', ''));
        $page = max(1, (int)$request->get('page', 1));
        $perPage = 20;

        if (mb_strlen($term) < 2) {
            return response()->json([
                'results' => [],
                'pagination' => ['more' => false],
            ]);
        }

        $query = Camper::query()
            ->with('church')
            ->where(function ($w) use ($term) {
                $w->where('dni', 'like', "%{$term}%")
                  ->orWhere('first_name', 'like', "%{$term}%")
                  ->orWhere('last_name', 'like', "%{$term}%")
                  ->orWhereHas('church', fn($c) => $c->where('name', 'like', "%{$term}%"));
            })
            ->orderBy('last_name')
            ->orderBy('first_name');

        $total = (clone $query)->count();
        $items = $query->skip(($page - 1) * $perPage)->take($perPage)->get();

        $results = $items->map(function ($c) {
            $church = $c->church?->name ?? '—';
            $label = "{$c->last_name}, {$c->first_name} ({$c->sex}) · DNI: " . ($c->dni ?? '—') . " · {$church}";
            return ['id' => $c->id, 'text' => $label];
        });

        return response()->json([
            'results' => $results,
            'pagination' => ['more' => ($page * $perPage) < $total],
        ]);
    }
}
