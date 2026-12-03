<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitialSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $this->db->table('roles')->insertBatch([
            ['role_name' => 'admin',     'description' => 'Super Admin'],
            ['role_name' => 'organizer', 'description' => 'Event Organizer'],
            ['role_name' => 'officer',   'description' => 'Ticket Officer'],
            ['role_name' => 'customer',  'description' => 'Customer'],
        ]);

        $this->db->table('users')->insert([
            'role_id'    => 2,
            'name'       => 'Demo Organizer',
            'email'      => 'organizer@tiketin.test',
            'password'   => password_hash('password123', PASSWORD_DEFAULT),
            'status'     => 'active',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $this->db->table('event_categories')->insertBatch([
            ['category_name' => 'Seminar & Workshop',    'icon' => 'bi-mic'],
            ['category_name' => 'Konser & Pertunjukan',  'icon' => 'bi-music-note-beamed'],
            ['category_name' => 'Pendidikan',            'icon' => 'bi-mortarboard'],
            ['category_name' => 'Festival & Pameran',    'icon' => 'bi-stars'],
            ['category_name' => 'Komunitas',             'icon' => 'bi-people'],
        ]);

        $events = [
            [1, 'Surabaya Tech Summit 2027',   'surabaya-tech-summit-2027',   'Grand City Convention Hall', 14, [['Early Bird', 150000, 100, 96], ['Regular', 250000, 300, 120], ['VIP', 500000, 50, 12]]],
            [2, 'Malam Jazz Taman Bungkul',    'malam-jazz-taman-bungkul',    'Taman Bungkul',              21, [['Regular', 175000, 500, 340], ['VIP', 400000, 80, 80]]],
            [3, 'Workshop Data Science Dasar', 'workshop-data-science-dasar', 'Gedung Robotika ITS',         7, [['Peserta', 100000, 60, 22]]],
            [4, 'Festival Kuliner Nusantara',  'festival-kuliner-nusantara',  'BG Junction',                30, [['Tiket Masuk', 35000, 2000, 410]]],
            [5, 'Kopdar Komunitas Catur',      'kopdar-komunitas-catur',      'Balai Pemuda',               10, [['Gratis', 0, 120, 45]]],
            [1, 'Bootcamp Product Management', 'bootcamp-product-management','Co-Working Space Surabaya',  18, [['Early Bird', 300000, 40, 38], ['Regular', 450000, 60, 5]]],
        ];

        foreach ($events as [$cat, $name, $slug, $venue, $days, $tickets]) {
            $this->db->table('events')->insert([
                'organizer_id' => 1,
                'category_id'  => $cat,
                'event_name'   => $name,
                'slug'         => $slug,
                'description'  => 'Deskripsi lengkap acara ' . $name . '.',
                'event_date'   => date('Y-m-d', strtotime("+{$days} days")),
                'start_time'   => '09:00:00',
                'end_time'     => '17:00:00',
                'venue'        => $venue,
                'address'      => 'Surabaya, Jawa Timur',
                'status'       => 'published',
                'created_at'   => $now,
                'updated_at'   => $now,
            ]);
            $eventId = $this->db->insertID();

            foreach ($tickets as [$tName, $price, $quota, $sold]) {
                $this->db->table('ticket_categories')->insert([
                    'event_id'    => $eventId,
                    'ticket_name' => $tName,
                    'price'       => $price,
                    'quota'       => $quota,
                    'sold_qty'    => $sold,
                    'status'      => 'active',
                ]);
            }
        }
    }
}