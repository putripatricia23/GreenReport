<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\WasteReport;
use Illuminate\Support\Facades\Auth;

class WasteReportController extends Controller
{
     public function index()
    {
        $reports = WasteReport::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('reports.index', compact('reports'));
    }

    public function create()
    {
        return view('reports.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'detail_location' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

    $photoPath = null;

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('reports', 'public');
        }

        WasteReport::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'location' => $request->location,
            'detail_location' => $request->detail_location,
            'photo' => $photoPath,
            'status' => 'menunggu',
        ]);

        return redirect()
            ->route('reports.index')
            ->with('success', 'Laporan sampah berhasil dikirim.');
    }

    public function show(WasteReport $report)
    {
        if ($report->user_id !== Auth::id()) {
            abort(403);
        }

        return view('reports.show', compact('report'));
    }
}

