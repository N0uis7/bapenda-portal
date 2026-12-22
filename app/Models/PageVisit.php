<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class PageVisit extends Model
{
    use HasFactory;

    protected $fillable = [
        'ip_address',
        'session_id',
        'url_path',
        'page_title',
        'user_agent',
        'visit_date',
    ];

    protected $casts = [
        'visit_date' => 'date',
    ];

    /**
     * Get summary visitor stats for public footer widget.
     */
    public static function getSummaryStats(): array
    {
        $today = now()->toDateString();

        $todayVisitors = (int) static::whereDate('visit_date', $today)
            ->select(DB::raw("COUNT(DISTINCT COALESCE(NULLIF(session_id, ''), ip_address)) as total"))
            ->value('total');

        $totalVisitors = (int) static::query()
            ->select(DB::raw("COUNT(DISTINCT CONCAT(visit_date, '|', COALESCE(NULLIF(session_id, ''), ip_address))) as total"))
            ->value('total');

        $totalHits = (int) static::count();

        return [
            'today_visitors' => $todayVisitors,
            'total_visitors' => $totalVisitors,
            'total_hits' => $totalHits,
        ];
    }
}
