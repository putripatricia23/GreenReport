<?php

namespace App\Http\Controllers\Petugas;

use App\Http\Controllers\Controller;
use App\Models\WasteReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PetugasWasteReportController extends Controller
{
    public function dashboard()
    {
        $petugasId = Auth::id();

        $totalReports = WasteReport::where('assigned_staff_id', $petugasId)->count();

        $processedReports = WasteReport::where('assigned_staff_id', $petugasId)
            ->where('status', 'diproses')
            ->count();

        $completedReports = WasteReport::where('assigned_staff_id', $petugasId)
            ->where('status', 'selesai')
            ->count();

        $recentReports = WasteReport::with('reporter')
            ->where('assigned_staff_id', $petugasId)
            ->latest()
            ->take(5)
            ->get();

        return view('petugas.dashboard', compact(
            'totalReports',
            'processedReports',
            'completedReports',
            'recentReports'
        ));
    }

    public function index()
    {
        $reports = WasteReport::with('reporter') 
        ->where('assigned_staff_id', Auth::id()) 
        ->where('status', 'diproses') 
        ->latest() ->get();
        
        return view('petugas.reports.index', compact('reports'));
    }

    public function history(Request $request)
    {
        $reports = WasteReport::with('reporter')
            ->where('assigned_staff_id', Auth::id())
            ->where('status', 'selesai');

        if ($request->filter == 'today') {
            $reports->whereDate('updated_at', today());
        }

        if ($request->filter == 'week') {
            $reports->whereBetween('updated_at', [
                now()->startOfWeek(),
                now()->endOfWeek()
            ]);
        }

        if ($request->filter == 'month') {
            $reports->whereMonth('updated_at', now()->month)
                    ->whereYear('updated_at', now()->year);
        }

        $reports = $reports->latest()->get();

        return view('petugas.reports.history', compact('reports'));
    }
    // public function history()
    // {
    //     $reports = WasteReport::with('reporter')
    //         ->where('assigned_staff_id', Auth::id())
    //         ->where('status', 'selesai')
    //         ->latest()
    //         ->get();

    //     return view('petugas.reports.history', compact('reports'));
    // }


    public function show(WasteReport $report)
    {
        if ($report->assigned_staff_id !== Auth::id()) {
            abort(403);
        }

        $report->load('reporter');

        return view('petugas.reports.show', compact('report'));
    }

    // public function markAsCompleted(WasteReport $report)
    // {
    //     if ($report->assigned_staff_id !== Auth::id()) {
    //         abort(403);
    //     }

    //     $report->update([
    //         'status' => 'selesai',
    //     ]);

    //     return redirect()
    //         ->route('petugas.reports.show', $report)
    //         ->with('success', 'Laporan berhasil ditandai sebagai selesai.');
    // }

    public function markAsCompleted(Request $request, WasteReport $report)
    {
        if ($report->assigned_staff_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'after_photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $afterPhotoPath = null;

        if ($request->hasFile('after_photo')) {
            $afterPhotoPath = $request->file('after_photo')
                ->store('reports/after', 'public');
        }

        $report->update([
            'after_photo' => $afterPhotoPath,
            'status' => 'selesai',
        ]);

        return redirect()
            ->route('petugas.reports.show', $report)
            ->with('success', 'Laporan berhasil ditandai sebagai selesai.');
    }
}