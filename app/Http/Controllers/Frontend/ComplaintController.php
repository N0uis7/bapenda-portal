<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreComplaintRequest;
use App\Models\Complaint;
use App\Models\Uppd;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    public function index(Request $request): View
    {
        $uppds = Uppd::aktif()->orderBy('name')->get();
        $ticketResult = null;
        $searchedTicket = trim((string) $request->query('ticket', ''));
        $searchedEmail = trim((string) $request->query('email', ''));

        if ($searchedTicket !== '' && $searchedEmail !== '') {
            $ticketResult = Complaint::with(['uppd', 'responder'])
                ->where('ticket_number', $searchedTicket)
                ->whereRaw('LOWER(reporter_email) = ?', [strtolower($searchedEmail)])
                ->first();
        }

        return view('frontend.complaints.index', compact(
            'uppds',
            'ticketResult',
            'searchedTicket',
            'searchedEmail'
        ));
    }

    public function store(StoreComplaintRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $data['attachment'] = $file->storeAs('complaints', $file->hashName(), 'local');
        }

        $prefix = 'BPD-' . now()->format('Ymd') . '-';
        do {
            $ticketNumber = $prefix . strtoupper(Str::random(6));
        } while (Complaint::where('ticket_number', $ticketNumber)->exists());

        $data['ticket_number'] = $ticketNumber;
        $data['status'] = 'Baru';

        Complaint::create($data);

        return redirect()
            ->route('complaints.index', [
                'ticket' => $ticketNumber,
                'email' => $data['reporter_email'],
                'tab' => 'cek-tiket',
            ])
            ->with('ticket_number', $ticketNumber)
            ->with('success', "Pengaduan/Permohonan Anda berhasil dikirim dengan Nomor Tiket: {$ticketNumber}. Simpan nomor tiket ini untuk memantau status penyelesaian.");
    }
}
