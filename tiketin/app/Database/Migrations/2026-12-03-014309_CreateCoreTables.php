<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCoreTables extends Migration
{
    public function up()
    {
        // 1. roles
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'role_name'   => ['type' => 'VARCHAR', 'constraint' => 50],
            'description' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('role_name');
        $this->forge->createTable('roles');

        // 2. users
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'role_id'    => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 120],
            'email'      => ['type' => 'VARCHAR', 'constraint' => 150],
            'password'   => ['type' => 'VARCHAR', 'constraint' => 255],
            'phone'      => ['type' => 'VARCHAR', 'constraint' => 25, 'null' => true],
            'status'     => ['type' => 'ENUM', 'constraint' => ['active', 'inactive'], 'default' => 'active'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
            'deleted_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('email');
        $this->forge->addForeignKey('role_id', 'roles', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('users');

        // 3. event_categories (kolom icon = tambahan kecil untuk UI)
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'category_name' => ['type' => 'VARCHAR', 'constraint' => 100],
            'description'   => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'icon'          => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('event_categories');

        // 4. events
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'organizer_id' => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'category_id'  => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'event_name'   => ['type' => 'VARCHAR', 'constraint' => 200],
            'slug'         => ['type' => 'VARCHAR', 'constraint' => 220],
            'description'  => ['type' => 'TEXT', 'null' => true],
            'poster'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'event_date'   => ['type' => 'DATE'],
            'start_time'   => ['type' => 'TIME'],
            'end_time'     => ['type' => 'TIME', 'null' => true],
            'venue'        => ['type' => 'VARCHAR', 'constraint' => 200],
            'address'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'status'       => ['type' => 'ENUM', 'constraint' => ['draft', 'published', 'archived'], 'default' => 'draft'],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug');
        $this->forge->addKey(['status', 'event_date']);
        $this->forge->addForeignKey('organizer_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('category_id', 'event_categories', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('events');

        // 5. ticket_categories
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'event_id'      => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'ticket_name'   => ['type' => 'VARCHAR', 'constraint' => 100],
            'price'         => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'quota'         => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'default' => 0],
            'reserved_qty'  => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'default' => 0],
            'sold_qty'      => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'default' => 0],
            'max_per_order' => ['type' => 'INT', 'constraint' => 5, 'unsigned' => true, 'default' => 5],
            'sale_start'    => ['type' => 'DATETIME', 'null' => true],
            'sale_end'      => ['type' => 'DATETIME', 'null' => true],
            'status'        => ['type' => 'ENUM', 'constraint' => ['active', 'inactive'], 'default' => 'active'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('event_id', 'events', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('ticket_categories');
    }

    public function down()
    {
        $this->forge->dropTable('ticket_categories', true);
        $this->forge->dropTable('events', true);
        $this->forge->dropTable('event_categories', true);
        $this->forge->dropTable('users', true);
        $this->forge->dropTable('roles', true);
    }
}