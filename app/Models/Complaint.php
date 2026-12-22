<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Complaint extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_number',
        'reporter_name',
        'reporter_email',
        'reporter_phone',
        'type',
        'uppd_id',
        'subject',
        'message',
        'attachment',
        'status',
        'official_response',
        'responded_by',
        'responded_at',
    ];

    protected $casts = [
        'responded_at' => 'datetime',
    ];

    public function uppd(): BelongsTo
    {
        return $this->belongsTo(Uppd::class);
    }

    public function responder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responded_by');
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->type) {
            'pengaduan' => 'Pengaduan Layanan',
            'permohonan_informasi' => 'Permohonan Informasi Publik',
            'pertanyaan_pajak' => 'Pertanyaan Pajak Daerah',
            default => ucfirst($this->type),
        };
    }

    public function getResponseDurationAttribute(): string
    {
        if (! $this->responded_at) {
            return 'Belum ditanggapi';
        }
        return $this->created_at->diffForHumans($this->responded_at, true);
    }
}
