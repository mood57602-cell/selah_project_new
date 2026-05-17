<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'actor_id',
        'actor_role',
        'action',
        'description',
        'subject_type',
        'subject_id',
        'area_id',
        'ip',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    public static function log($actor = null, $action = null, $description = null, $subjectType = null, $subjectId = null, $meta = [])
    {
        try {
            $actorId = null;
            $actorRole = null;
            $areaId = null;
            if ($actor) {
                if (is_numeric($actor)) {
                    $actorId = $actor;
                } elseif (is_object($actor) && isset($actor->id)) {
                    $actorId = $actor->id;
                    $actorRole = $actor->role ?? null;
                    $areaId = $actor->area_id ?? null;
                }
            }

            return static::create([
                'actor_id' => $actorId,
                'actor_role' => $actorRole,
                'action' => $action,
                'description' => $description,
                'subject_type' => $subjectType,
                'subject_id' => $subjectId,
                'area_id' => $areaId,
                'ip' => request()->ip() ?? null,
                'meta' => $meta ?: null,
            ]);
        } catch (\Exception $e) {
            // fail silently to avoid breaking flows
            return null;
        }
    }
}
