<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public const ENTITIES = ['Payment', 'Bill', 'Room', 'Complaint', 'Rental', 'Tenant'];

    public function index(Request $request): View
    {
        $entity = $request->query('entity');
        $query = ActivityLog::with('user:id,name,role')->orderByDesc('created_at')->orderByDesc('id');
        if (in_array($entity, self::ENTITIES, true)) {
            $query->where('entity', $entity);
        }

        return view('pages.owner.activity-logs', [
            'logs' => $query->paginate(20)->withQueryString(),
            'entity' => $entity,
        ]);
    }
}
