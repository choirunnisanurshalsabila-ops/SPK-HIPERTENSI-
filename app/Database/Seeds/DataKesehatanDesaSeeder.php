<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DataKesehatanDesaSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['desa' => 'Sumberpakem',   'obesitas' => 947,  'merokok' => 877,  'kurang_aktivitas_fisik' => 140, 'konsumsi_garam_berlebih' => 421,  'konsumsi_lemak_berlebih' => 581, 'konsumsi_alkohol' => 0],
            ['desa' => 'Cumedak',       'obesitas' => 684,  'merokok' => 1625, 'kurang_aktivitas_fisik' => 96,  'konsumsi_garam_berlebih' => 407,  'konsumsi_lemak_berlebih' => 314, 'konsumsi_alkohol' => 0],
            ['desa' => 'Gunungmalang',  'obesitas' => 724,  'merokok' => 977,  'kurang_aktivitas_fisik' => 295, 'konsumsi_garam_berlebih' => 453,  'konsumsi_lemak_berlebih' => 449, 'konsumsi_alkohol' => 0],
            ['desa' => 'Jambearum',     'obesitas' => 889,  'merokok' => 1492, 'kurang_aktivitas_fisik' => 210, 'konsumsi_garam_berlebih' => 1048, 'konsumsi_lemak_berlebih' => 442, 'konsumsi_alkohol' => 0],
            ['desa' => 'Randuagung',    'obesitas' => 1178, 'merokok' => 1343, 'kurang_aktivitas_fisik' => 193, 'konsumsi_garam_berlebih' => 424,  'konsumsi_lemak_berlebih' => 494, 'konsumsi_alkohol' => 1],
            ['desa' => 'Pringgondani',  'obesitas' => 1005, 'merokok' => 1223, 'kurang_aktivitas_fisik' => 176, 'konsumsi_garam_berlebih' => 432,  'konsumsi_lemak_berlebih' => 363, 'konsumsi_alkohol' => 2],
            ['desa' => 'Plerean',       'obesitas' => 801,  'merokok' => 1646, 'kurang_aktivitas_fisik' => 178, 'konsumsi_garam_berlebih' => 482,  'konsumsi_lemak_berlebih' => 370, 'konsumsi_alkohol' => 0],
            ['desa' => 'Rowosari',      'obesitas' => 854,  'merokok' => 516,  'kurang_aktivitas_fisik' => 151, 'konsumsi_garam_berlebih' => 414,  'konsumsi_lemak_berlebih' => 326, 'konsumsi_alkohol' => 6],
            ['desa' => 'Sumberjambe',   'obesitas' => 508,  'merokok' => 1638, 'kurang_aktivitas_fisik' => 83,  'konsumsi_garam_berlebih' => 455,  'konsumsi_lemak_berlebih' => 209, 'konsumsi_alkohol' => 4],
        ];

        $this->db->table('data_kesehatan_desa')->insertBatch($data);
    }
}
