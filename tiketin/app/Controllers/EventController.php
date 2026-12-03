<?php

namespace App\Controllers;

use App\Models\EventCategoryModel;
use App\Models\EventModel;

class EventController extends BaseController
{
    public function index()
    {
        $q   = trim((string) $this->request->getGet('q'));
        $cat = (int) $this->request->getGet('category');

        return view('events/index', [
            'title'      => 'Semua Acara — TIKETIN',
            'q'          => $q,
            'activeCat'  => $cat,
            'categories' => (new EventCategoryModel())->findAll(),
            'events'     => (new EventModel())->listPublished(24, 'soon', $q ?: null, $cat ?: null),
        ]);
    }

    public function show(string $slug)
    {
        // Dikerjakan di tahap Event Detail (FR-026)
        return 'Detail acara: ' . esc($slug);
    }
}