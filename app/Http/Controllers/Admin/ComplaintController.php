<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ComplaintController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Complaint::with(['uppd', 'responder']);

        $status = trim((string) $request->query('status', ''));
        $type = trim((string) $request->query('type', ''));
        $search = trim((string) $request->query('q', ''));

        if ($status !== '') {
            $query->where('status', $status);
        }
        if ($type !== '') {
            $query->where('type', $type);
        }
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('ticket_number', 'like', "%{$search}%")
                    ->orWhere('reporter_name', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%");
            });
        }

        $paginator = $query->latest()->paginate(12)->withQueryString();

        $complaintItems = $paginator->getCollection()->map(function (Complaint $item) {
            $isOverdue = in_array($item->status, ['Baru', 'Diproses'], true) && $item->created_at->lt(now()->subDays(7));

            return [
                'id' => $item->id,
                'ticket_number' => $item->ticket_number,
                'reporter_name' => $item->reporter_name,
                'reporter_phone' => $item->reporter_phone,
                'type_label' => $item->type_label,
                'uppd_name' => $item->uppd?->name ?? 'Umum / Pusat',
                'subject' => $item->subject,
                'status' => $item->status,
                'created_at_label' => $item->created_at->format('d/m/Y H:i'),
                'age_human' => $item->created_at->diffForHumans(),
                'is_overdue' => $isOverdue,
                'responded_at_label' => $item->responded_at?->format('d/m/Y H:i'),
            ];
        })->values()->all();

        return Inertia::render('Admin/Complaints/Index', [
            'complaintItems' => Inertia::merge(fn () => $complaintItems),
            'complaintMeta' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'total' => $paginator->total(),
                'next_page' => $paginator->hasMorePages() ? $paginator->currentPage() + 1 : null,
            ],
            'filters' => [
                'q' => $search,
                'status' => $status,
                'type' => $type,
            ],
        ]);
    }

    public function show(Complaint $complaint): Response
    {
        $complaint->load(['uppd', 'responder']);

        return Inertia::render('Admin/Complaints/Show', [
            'complaint' => [
                'id' => $complaint->id,
                'ticket_number' => $complaint->ticket_number,
                'reporter_name' => $complaint->reporter_name,
                'reporter_email' => $complaint->reporter_email,
                'reporter_phone' => $complaint->reporter_phone,
                'type_label' => $complaint->type_label,
                'uppd_name' => $complaint->uppd?->name ?? 'Umum / Pusat',
                'subject' => $complaint->subject,
                'message' => $complaint->message,
                'has_attachment' => (bool) $complaint->attachment,
                'attachment_url' => $complaint->attachment ? route('admin.complaints.attachment', $complaint) : null,
                'status' => $complaint->status,
                'official_response' => $complaint->official_response ?? '',
                'responder_name' => $complaint->responder?->name,
                'created_at_label' => $complaint->created_at->format('d/m/Y H:i'),
                'responded_at_label' => $complaint->responded_at?->format('d/m/Y H:i'),
                'response_duration' => $complaint->response_duration,
            ],
        ]);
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
