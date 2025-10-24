<?php

namespace App\Models;

use CodeIgniter\Model;

class SiswaModel extends Model
{
    protected $table            = 'siswa';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['nama', 'nis', 'kelas_id'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [
        'nama' => 'required|min_length[3]|max_length[100]',
        'nis' => 'required|min_length[5]|max_length[20]|is_unique[siswa.nis,id,{id}]',
        'kelas_id' => 'required|integer'
    ];
    protected $validationMessages   = [
        'nama' => [
            'required' => 'Nama siswa harus diisi',
            'min_length' => 'Nama siswa minimal 3 karakter',
            'max_length' => 'Nama siswa maksimal 100 karakter'
        ],
        'nis' => [
            'required' => 'NIS harus diisi',
            'min_length' => 'NIS minimal 5 karakter',
            'max_length' => 'NIS maksimal 20 karakter',
            'is_unique' => 'NIS sudah digunakan'
        ],
        'kelas_id' => [
            'required' => 'Kelas harus dipilih',
            'integer' => 'Kelas tidak valid'
        ]
    ];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    // Relationships
    public function kelas()
    {
        return $this->belongsTo(KelasModel::class, 'kelas_id', 'id');
    }

    public function absensi()
    {
        return $this->hasMany(AbsensiModel::class, 'siswa_id', 'id');
    }

    // Get siswa with kelas info
    public function getSiswaWithKelas($id = null)
    {
        $builder = $this->db->table('siswa')
                           ->select('siswa.*, kelas.nama_kelas')
                           ->join('kelas', 'kelas.id = siswa.kelas_id');
        
        if ($id !== null) {
            $builder->where('siswa.id', $id);
            return $builder->get()->getRowArray();
        }
        
        return $builder->get()->getResultArray();
    }
}
