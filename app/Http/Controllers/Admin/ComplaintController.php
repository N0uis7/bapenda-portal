<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ComplaintController extends Controller
{
    public function index(Request $request): View
    {
        $query = Complaint::with(['uppd', 'responder']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('q')) {
            $s = $request->q;
            $query->where(function ($q) use ($s) {
                $q->where('ticket_number', 'like', "%{$s}%")
                    ->orWhere('reporter_name', 'like', "%{$s}%")
                    ->orWhere('subject', 'like', "%{$s}%");
            });
        }

        $complaints = $query->latest()->paginate(12)->withQueryString();
        return view('admin.complaints.index', compact('complaints'));
    }

    public function show(Complaint $complaint): View
    {
        $complaint->load(['uppd', 'responder']);
        return view('admin.complaints.show', compact('complaint'));
    }

    public function downloadAttachment(Complaint $complaint): StreamedResponse
    {
        if (! $complaint->attachment) {
            abort(404);
        }

        if (Storage::disk('local')->exists($complaint->attachment)) {
            return Storage::disk('local')->response($complaint->attachment);
        }

        if (Storage::disk('public')->exists($complaint->attachment)) {
            return Storage::disk('public')->response($complaint->attachment);
        }

        abort(404);
    }

    public function update(Request $request, Complaint $complaint): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:Baru,Diproses,Selesai'],
            'official_response' => ['nullable', 'string'],
        ]);

        $responseText = trim((string) ($data['official_response'] ?? ''));

        if ($data['status'] === 'Selesai' && $responseText === '') {
            return back()
                ->withInput()
                ->withErrors(['official_response' => 'Tanggapan resmi wajib diisi sebelum mengubah status tiket menjadi Selesai.']);
        }

        $nextStatus = $data['status'];
        if ($complaint->status === 'Baru' && $nextStatus === 'Baru' && $responseText !== '') {
            $nextStatus = 'Diproses';
        }

        $updateData = [
            'status' => $nextStatus,
            'official_response' => $data['official_response'],
        ];

        if ($responseText !== '' || $nextStatus !== 'Baru') {
            $updateData['responded_by'] = auth()->id();
            $updateData['responded_at'] = $complaint->responded_at ?? now();
        }

        $complaint->update($updateData);
        ActivityLogger::log('response', 'Pengaduan', "Memperbarui status tiket {$complaint->ticket_number} menjadi {$complaint->status}.", $complaint->id);

        return redirect()->route('admin.complaints.show', $complaint)->with('success', 'Status dan tanggapan tiket berhasil disimpan.');
    }

    public function destroy(Complaint $complaint): RedirectResponse
    {
        $ticket = $complaint->ticket_number;
        $id = $complaint->id;

        if ($complaint->attachment) {
            Storage::disk('local')->delete($complaint->attachment);
            Storage::disk('public')->delete($complaint->attachment);
        }

        $complaint->delete();
        ActivityLogger::log('delete', 'Pengaduan', "Menghapus tiket pengaduan: {$ticket}", $id);

        return redirect()->route('admin.complaints.index')->with('success', 'Tiket pengaduan berhasil dihapus.');
    }
}
