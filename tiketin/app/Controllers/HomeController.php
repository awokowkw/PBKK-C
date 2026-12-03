<?php

namespace App\Controllers;

use App\Models\EventCategoryModel;
use App\Models\EventModel;

class HomeController extends BaseController
{
    public function index()
    {
        $events = new EventModel();

        return view('home/index', [
            'title'      => 'TIKETIN — Temukan acara, pesan tiket dalam hitungan menit',
            'categories' => (new EventCategoryModel())->findAll(),
            'popular'    => $events->listPublished(6, 'popular'),
            'latest'     => $events->listPublished(6, 'latest'),
        ]);
    }
}