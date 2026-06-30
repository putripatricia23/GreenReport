<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\WasteReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AdminWasteReportController extends Controller
{
    public function dashboard()
    {
        $totalReports = WasteReport::count();
        $waitingReports = WasteReport::where('status', 'menunggu')->count();
        $processedReports = WasteReport::where('status', 'diproses')->count();
        $completedReports = WasteReport::where('status', 'selesai')->count();

        $recentReports = WasteReport::with(['reporter', 'assignedStaff'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalReports',
            'waitingReports',
            'processedReports',
            'completedReports',
            'recentReports'
        ));
    }

    public function index()
    {
        $reports = WasteReport::with(['reporter', 'assignedStaff'])
            ->latest()
            ->get();

        return view('admin.reports.index', compact('reports'));
    }

    public function show(WasteReport $report)
    {
        $report->load(['reporter', 'assignedStaff']);

        $staffs = User::where('role', 'petugas')->get();

        return view('admin.reports.show', compact('report', 'staffs'));
    }

    public function assign(Request $request, WasteReport $report)
    {
        $request->validate([
            'assigned_staff_id' => 'required|exists:users,id',
        ]);

        $report->update([
            'assigned_staff_id' => $request->assigned_staff_id,
            'status' => 'diproses',
        ]);

        return redirect()
            ->route('admin.reports.show', $report)
            ->with('success', 'Laporan berhasil diteruskan kepada petugas.');
    }

    public function create()
    {
        return view('admin.reports.create');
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
            ->route('admin.reports.index')
            ->with('success', 'Laporan berhasil dibuat oleh admin.');
    }

    public function edit(WasteReport $report)
    {
        return view('admin.reports.edit', compact('report'));
    }

    public function update(Request $request, WasteReport $report)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'detail_location' => 'required|string|max:255',
            'status' => 'required|in:menunggu,diproses,selesai,ditolak',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $photoPath = $report->photo;

        if ($request->hasFile('photo')) {
            if ($report->photo) {
                Storage::disk('public')->delete($report->photo);
            }

            $photoPath = $request->file('photo')->store('reports', 'public');
        }

        $report->update([
            'title' => $request->title,
            'description' => $request->description,
            'location' => $request->location,
            'detail_location' => $request->detail_location,
            'photo' => $photoPath,
            'status' => $request->status,
        ]);

        return redirect()
            ->route('admin.reports.show', $report)
            ->with('success', 'Laporan berhasil diperbarui.');
    }

    public function destroy(WasteReport $report)
    {
        if ($report->photo) {
            Storage::disk('public')->delete($report->photo);
        }

        $report->delete();

        return redirect()
            ->route('admin.reports.index')
            ->with('success', 'Laporan berhasil dihapus.');
    }


    public function reject(WasteReport $report)
    {
        $report->update([
            'status' => 'ditolak',
            'assigned_staff_id' => null,
        ]);

        return redirect()
            ->route('admin.reports.show', $report)
            ->with('success', 'Laporan berhasil ditolak.');
    }
}