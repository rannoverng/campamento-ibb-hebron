<?php

namespace App\Services;

use App\Models\Assignment;
use App\Models\Camp;
use App\Models\Group;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DistributionService
{
    public function distributeBalancedByAgeFixedGroups(int $campId, int $groupsPerSex = 8): array
    {
        $camp = Camp::findOrFail($campId);

        return DB::transaction(function () use ($camp, $groupsPerSex) {

            Assignment::where('camp_id', $camp->id)->delete();
            Group::where('camp_id', $camp->id)->delete();

            $rows = DB::table('registrations')
                ->join('campers', 'campers.id', '=', 'registrations.camper_id')
                ->where('registrations.camp_id', $camp->id)
                ->where('registrations.status', 'CONFIRMADO')
                ->select(['campers.id as camper_id', 'campers.sex', 'campers.birth_date'])
                ->get();

            $males = $rows->where('sex', 'M')->values();
            $females = $rows->where('sex', 'F')->values();

            $groupsM = ($males->count() > 0) ? $this->createColorGroups($camp->id, 'M', $groupsPerSex) : collect();
            $groupsF = ($females->count() > 0) ? $this->createColorGroups($camp->id, 'F', $groupsPerSex) : collect();

            $assignedM = $this->assignZigzagRoundRobin($camp->id, $groupsM, $males);
            $assignedF = $this->assignZigzagRoundRobin($camp->id, $groupsF, $females);

            return [
                'camp_id' => $camp->id,
                'groups_created' => ['M' => $groupsM->count(), 'F' => $groupsF->count()],
                'assigned' => ['M' => $assignedM, 'F' => $assignedF],
            ];
        });
    }

    private function createColorGroups(int $campId, string $sex, int $qty)
    {
        $colors = collect([
            'Rojo', 'Azul', 'Verde', 'Amarillo',
            'Naranja', 'Morado', 'Blanco', 'Negro',
        ]);

        $groups = collect();
        for ($i = 0; $i < $qty; $i++) {
            $color = $colors[$i % $colors->count()];
            $groups->push(Group::create([
                'camp_id' => $campId,
                'sex' => $sex,
                'name' => $color,
                'capacity' => null,
            ]));
        }
        return $groups;
    }

    private function assignZigzagRoundRobin(int $campId, $groups, $campersRows): int
    {
        $gCount = $groups->count();
        if ($gCount === 0) return 0;

        $campers = $campersRows->map(function ($r) {
            $age = Carbon::parse($r->birth_date)->age;
            return ['camper_id' => $r->camper_id, 'age' => $age, 'birth_date' => $r->birth_date];
        })->sortBy('age')->values();

        $left = 0;
        $right = $campers->count() - 1;
        $zigzag = [];

        while ($left <= $right) {
            $zigzag[] = $campers[$left];
            $left++;
            if ($left <= $right) {
                $zigzag[] = $campers[$right];
                $right--;
            }
        }

        $assigned = 0;
        foreach ($zigzag as $i => $c) {
            $group = $groups[$i % $gCount];
            Assignment::create([
                'camp_id' => $campId,
                'group_id' => $group->id,
                'camper_id' => $c['camper_id'],
                'assigned_at' => now(),
            ]);
            $assigned++;
        }

        return $assigned;
    }
}
