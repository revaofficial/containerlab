<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;

class ApplicationController extends Controller
{
    public function index()
    {
        $applications = Application::with(['user', 'item.category'])
            ->latest()
            ->paginate(15);

        return view('admin.applications.index', compact('applications'));
    }

    public function destroy(Application $application)
    {
        $application->delete();

        return back()->with('success', 'Заявку видалено.');
    }
}