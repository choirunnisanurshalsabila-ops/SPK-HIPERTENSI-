<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateDataKesehatanDesa extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true
            ],
            'desa_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'semester' => [
                'type'       => "ENUM('1','2')",
                'null'       => false,
            ],
            'tahun' => [
                'type'       => 'YEAR',
                'null'       => false,
            ],
            'bulan' => [
                'type'       => 'TINYINT',
                'constraint' => 2,
                'null'       => false,
                'comment'    => '1=Januari, 2=Februari, ..., 12=Desember'
            ],
            'obesitas' => [
                'type'       => 'INT',
                'constraint' => 11
            ],
            'merokok' => [
                'type'       => 'INT',
                'constraint' => 11
            ],
            'kurang_aktivitas_fisik' => [
                'type'       => 'INT',
                'constraint' => 11
            ],
            'konsumsi_garam_berlebih' => [
                'type'       => 'INT',
                'constraint' => 11
            ],
            'konsumsi_lemak_berlebih' => [
                'type'       => 'INT',
                'constraint' => 11
            ],
            'konsumsi_alkohol' => [
                'type'       => 'INT',
                'constraint' => 11
            ],
            'hipertensi' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
                'comment'    => 'Jumlah penderita hipertensi'
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true
            ]
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('desa_id', 'desa', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('data_kesehatan_desa');
    }

    public function down()
    {
        $this->forge->dropTable('data_kesehatan_desa');
    }
}
