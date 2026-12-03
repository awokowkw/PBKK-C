<?php

namespace App\Models;

use CodeIgniter\Model;

class EventModel extends Model
{
    protected $table         = 'events';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useSoftDeletes = true;
    protected $useTimestamps = true;
    protected $allowedFields = [
        'organizer_id', 'category_id', 'event_name', 'slug', 'description', 'poster',
        'event_date', 'start_time', 'end_time', 'venue', 'address', 'status',
    ];

    /**
     * Acara terpublikasi + harga termurah + sisa tiket.
     * $sort: 'soon' (terdekat) | 'popular' (terlaris) | 'latest' (terbaru)
     */
    public function listPublished(int $limit = 6, string $sort = 'soon', ?string $q = null, ?int $categoryId = null): array
    {
        $this->select(
            'events.*, event_categories.category_name, event_categories.icon,
             MIN(tc.price) AS min_price,
             COALESCE(SUM(tc.quota - tc.reserved_qty - tc.sold_qty), 0) AS available,
             COALESCE(SUM(tc.sold_qty), 0) AS sold_total',
            false
        )
        ->join('event_categories', 'event_categories.id = events.category_id')
        ->join('ticket_categories tc', "tc.event_id = events.id AND tc.status = 'active'", 'left')
        ->where('events.status', 'published')
        ->where('events.event_date >=', date('Y-m-d'))
        ->groupBy('events.id, event_categories.id');

        if ($q) {
            $this->groupStart()
                ->like('events.event_name', $q)
                ->orLike('events.venue', $q)
                ->groupEnd();
        }
        if ($categoryId) {
            $this->where('events.category_id', $categoryId);
        }

        match ($sort) {
            'popular' => $this->orderBy('sold_total', 'DESC'),
            'latest'  => $this->orderBy('events.id', 'DESC'),
            default   => $this->orderBy('events.event_date', 'ASC'),
        };

        return $this->findAll($limit);
    }
}