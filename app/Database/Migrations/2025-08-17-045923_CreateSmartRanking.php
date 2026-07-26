<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSmartRanking extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'desa_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'semester' => [
                'type' => "ENUM('1','2')",
                'null' => false,
            ],
            'tahun' => [
                'type' => 'YEAR',
                'null' => false,
            ],
            'utility' => [
                'type' => 'DOUBLE',
                'null' => false,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('desa_id', 'desa', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('rangking');
    }

    public function down()
    {
        $this->forge->dropTable('rangking');
    }
}
