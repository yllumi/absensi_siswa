<?php

namespace App\Models;

use CodeIgniter\Model;

class AbsensiModel extends Model
{
    protected $table            = 'absensi';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['siswa_id', 'tanggal', 'status', 'keterangan'];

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
        'siswa_id' => 'required|integer',
        'tanggal' => 'required|valid_date',
        'status' => 'required|in_list[hadir,tidak_hadir,izin,sakit]',
        'keterangan' => 'max_length[500]'
    ];
    protected $validationMessages   = [
        'siswa_id' => [
            'required' => 'Siswa harus dipilih',
            'integer' => 'Siswa tidak valid'
        ],
        'tanggal' => [
            'required' => 'Tanggal harus diisi',
            'valid_date' => 'Format tanggal tidak valid'
        ],
        'status' => [
            'required' => 'Status absensi harus dipilih',
            'in_list' => 'Status absensi tidak valid'
        ],
        'keterangan' => [
            'max_length' => 'Keterangan maksimal 500 karakter'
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
    public function siswa()
    {
        return $this->belongsTo(SiswaModel::class, 'siswa_id', 'id');
    }

    // Get absensi with siswa and kelas info
    public function getAbsensiWithDetails($tanggal = null, $kelasId = null)
    {
        $builder = $this->db->table('absensi')
                           ->select('absensi.*, siswa.nama, siswa.nis, kelas.nama_kelas')
                           ->join('siswa', 'siswa.id = absensi.siswa_id')
                           ->join('kelas', 'kelas.id = siswa.kelas_id');
        
        if ($tanggal !== null) {
            $builder->where('absensi.tanggal', $tanggal);
        }
        
        if ($kelasId !== null) {
            $builder->where('siswa.kelas_id', $kelasId);
        }
        
        return $builder->orderBy('kelas.nama_kelas')
                      ->orderBy('siswa.nama')
                      ->get()->getResultArray();
    }

    // Get absensi summary by date range
    public function getAbsensiSummary($startDate, $endDate, $kelasId = null)
    {
        $builder = $this->db->table('absensi')
                           ->select('siswa.nama, siswa.nis, kelas.nama_kelas, 
                                    COUNT(*) as total_absensi,
                                    SUM(CASE WHEN status = "hadir" THEN 1 ELSE 0 END) as hadir,
                                    SUM(CASE WHEN status = "tidak_hadir" THEN 1 ELSE 0 END) as tidak_hadir,
                                    SUM(CASE WHEN status = "izin" THEN 1 ELSE 0 END) as izin,
                                    SUM(CASE WHEN status = "sakit" THEN 1 ELSE 0 END) as sakit')
                           ->join('siswa', 'siswa.id = absensi.siswa_id')
                           ->join('kelas', 'kelas.id = siswa.kelas_id')
                           ->where('absensi.tanggal >=', $startDate)
                           ->where('absensi.tanggal <=', $endDate)
                           ->groupBy('siswa.id');
        
        if ($kelasId !== null) {
            $builder->where('siswa.kelas_id', $kelasId);
        }
        
        return $builder->orderBy('kelas.nama_kelas')
                      ->orderBy('siswa.nama')
                      ->get()->getResultArray();
    }

    // Check if siswa already has attendance for specific date
    public function hasAttendanceToday($siswaId, $tanggal)
    {
        return $this->where(['siswa_id' => $siswaId, 'tanggal' => $tanggal])->first() !== null;
    }
}
