<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Item;
use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    public function index()
    {
        $applications = auth()->user()
            ->applications()
            ->with(['item.category'])
            ->latest()
            ->get();

        return view('applications.index', compact('applications'));
    }

    public function store(Item $item)
    {
        if ($item->status !== 'published') {
            return back()->with('error', 'Запис на цей воркшоп недоступний.');
        }

        $existing = Application::where('user_id', auth()->id())
            ->where('item_id', $item->id)
            ->first();

        if ($existing && $existing->status === 'active') {
            return back()->with('error', 'Ви вже записані на цей воркшоп.');
        }

        if ($item->availableSeats() <= 0) {
            return back()->with('error', 'На жаль, вільних місць вже немає.');
        }

        if ($existing) {
            $existing->update(['status' => 'active']);
        } else {
            Application::create([
                'user_id' => auth()->id(),
                'item_id' => $item->id,
                'status' => 'active',
            ]);
        }

        return back()->with('success', 'Ви успішно записалися на воркшоп!');
    }

    public function cancel(Application $application)
    {
        if ($application->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $application->update(['status' => 'cancelled']);

        return back()->with('success', 'Заявку скасовано.');
    }
}