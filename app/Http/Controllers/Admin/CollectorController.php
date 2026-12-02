<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Collector;
use Illuminate\View\View;

class CollectorController extends Controller
{
    public function index(): View
    {
        $collectors = Collector::query()
            ->with(['users', 'clients'])
            ->withCount('clients')
            ->orderBy('name')
            ->paginate(15);

        return view('admin.collectors.index', compact('collectors'));
    }
}