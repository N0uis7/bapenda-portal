<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreComplaintRequest;
use App\Mail\TicketSubmittedMail;
use App\Models\Complaint;
use App\Models\Uppd;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class ComplaintController extends Controller
{
    public function index(Request $request): Response
    {
        $uppds = Uppd::aktif()->orderBy('name')->get()->map(fn (Uppd $u) => [
            'id' => $u->id,
            'name' => $u->name,
            'regency' => $u->regency,
        ])->values();

        $ticketResult = null;
        $searchedTicket = trim((string) $request->query('ticket', ''));
        $searchedEmail = trim((string) $request->query('email', ''));
        $activeTab = $request->query('tab') === 'cek-tiket' || $searchedTicket !== '' || $searchedEmail !== ''
            ? 'cek-tiket'
            : 'kirim';

        if ($searchedTicket !== '' && $searchedEmail !== '') {
            $found = Complaint::with(['uppd', 'responder'])
                ->where('ticket_number', $searchedTicket)
                ->whereRaw('LOWER(reporter_email) = ?', [strtolower($searchedEmail)])
                ->first();

            if ($found) {
                $ticketResult = [
                    'ticket_number' => $found->ticket_number,
                    'reporter_name' => $found->reporter_name,
                    'reporter_email' => $found->reporter_email,
                    'type_label' => $found->type_label,
                    'uppd_name' => $found->uppd?->name ?? 'Umum / Bapenda Provinsi Kalsel',
                    'subject' => $found->subject,
                    'message' => $found->message,
                    'status' => $found->status,
                    'official_response' => $found->official_response,
                    'responder_name' => $found->responder?->name,
                    'created_at_label' => $found->created_at?->translatedFormat('d M Y, H:i') ?? '-',
                    'responded_at_label' => $found->responded_at?->translatedFormat('d M Y, H:i'),
                    'response_duration' => $found->response_duration,
                ];
            }
        }

        return Inertia::render('Frontend/Complaints/Index', [
            'uppds' => $uppds,
            'ticketResult' => $ticketResult,
            'searchedTicket' => $searchedTicket,
            'searchedEmail' => $searchedEmail,
            'activeTab' => $activeTab,
            'lastTicketNumber' => fn () => $request->session()->get('ticket_number'),
        ]);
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

        $complaint = Complaint::create($data);
        $complaint->load('uppd');

        try {
            Mail::mailer('log')
                ->to($complaint->reporter_email)
                ->send(new TicketSubmittedMail($complaint));

            Log::info('Simulasi email konfirmasi tiket berhasil dicatat.', [
                'ticket_number' => $complaint->ticket_number,
                'reporter_email' => $complaint->reporter_email,
            ]);
        } catch (\Throwable $e) {
            Log::error('Gagal mencatat simulasi email konfirmasi tiket.', [
                'ticket_number' => $complaint->ticket_number,
                'error' => $e->getMessage(),
            ]);
        }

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
