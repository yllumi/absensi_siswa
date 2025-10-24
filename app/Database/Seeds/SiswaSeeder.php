<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SiswaSeeder extends Seeder
{
    public function run()
    {
        $data = [
            // Siswa X IPA 1 (kelas_id = 1)
            [
                'nama' => 'Ahmad Rizki',
                'nis' => '2024001',
                'kelas_id' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'nama' => 'Siti Nurhaliza',
                'nis' => '2024002',
                'kelas_id' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'nama' => 'Budi Santoso',
                'nis' => '2024003',
                'kelas_id' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            
            // Siswa X IPA 2 (kelas_id = 2)
            [
                'nama' => 'Dian Purnama',
                'nis' => '2024004',
                'kelas_id' => 2,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'nama' => 'Eko Prasetyo',
                'nis' => '2024005',
                'kelas_id' => 2,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            
            // Siswa X IPS 1 (kelas_id = 3)
            [
                'nama' => 'Fitri Handayani',
                'nis' => '2024006',
                'kelas_id' => 3,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'nama' => 'Galih Ramadhan',
                'nis' => '2024007',
                'kelas_id' => 3,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            
            // Siswa XI IPA 1 (kelas_id = 4)
            [
                'nama' => 'Hana Dewi',
                'nis' => '2023001',
                'kelas_id' => 4,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'nama' => 'Indra Wijaya',
                'nis' => '2023002',
                'kelas_id' => 4,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            
            // Siswa XI IPS 1 (kelas_id = 5)
            [
                'nama' => 'Jihan Putri',
                'nis' => '2023003',
                'kelas_id' => 5,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            
            // Siswa XII IPA 1 (kelas_id = 6)
            [
                'nama' => 'Kamal Hakim',
                'nis' => '2022001',
                'kelas_id' => 6,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'nama' => 'Lina Sari',
                'nis' => '2022002',
                'kelas_id' => 6,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            
            // Siswa XII IPS 1 (kelas_id = 7)
            [
                'nama' => 'Maulana Yusuf',
                'nis' => '2022003',
                'kelas_id' => 7,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'nama' => 'Nina Kartika',
                'nis' => '2022004',
                'kelas_id' => 7,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('siswa')->insertBatch($data);
    }
}
