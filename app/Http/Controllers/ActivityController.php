<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function __invoke(): View
    {
        return view('activities.index', ['activities' => ActivityLog::with('user')->latest()->paginate(30)]);
    }
}
