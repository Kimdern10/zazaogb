<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Admin → Activity log: who did what, newest first (Administrators only).
 */
class ActivityController extends Controller
{
    public function __invoke(Request $request): View
    {
        $filters = $request->validate([
            'user' => ['nullable', 'integer'],
            'action' => ['nullable', 'string', 'max:40'],
            'q' => ['nullable', 'string', 'max:100'],
        ]);

        $logs = ActivityLog::query()
            ->when($filters['user'] ?? null, fn ($q, $user) => $q->where('user_id', $user))
            ->when($filters['action'] ?? null, fn ($q, $action) => $q->where('action', $action))
            ->when($filters['q'] ?? null, fn ($q, $term) => $q->where(fn ($w) => $w
                ->where('description', 'like', '%'.$term.'%')
                ->orWhere('user_name', 'like', '%'.$term.'%')))
            ->latest('created_at')->latest('id')
            ->paginate(in_array($request->integer('per_page'), [10, 20, 50, 100], true) ? $request->integer('per_page') : 20)
            ->withQueryString();

        return view('admin.activity.index', [
            'logs' => $logs,
            'filters' => $filters,
            'members' => User::query()->where('is_admin', true)->orderBy('name')->get(['id', 'name']),
            'enabled' => ActivityLog::enabled(),
        ]);
    }
}
