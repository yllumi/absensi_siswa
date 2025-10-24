<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AbsensiModel;
use App\Models\SiswaModel;
use App\Models\KelasModel;
use CodeIgniter\HTTP\ResponseInterface;

class AbsensiController extends BaseController
{
    protected $absensiModel;
    protected $siswaModel;
    protected $kelasModel;

    public function __construct()
    {
        $this->absensiModel = new AbsensiModel();
        $this->siswaModel = new SiswaModel();
        $this->kelasModel = new KelasModel();
    }

    public function index()
    {
        $tanggal = $this->request->getGet('tanggal') ?? date('Y-m-d');
        $kelasId = $this->request->getGet('kelas_id');
        
        $data = [
            'title' => 'Data Absensi',
            'absensi' => $this->absensiModel->getAbsensiWithDetails($tanggal, $kelasId),
            'kelas' => $this->kelasModel->findAll(),
            'selectedTanggal' => $tanggal,
            'selectedKelas' => $kelasId
        ];
        
        return view('absensi/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Absensi',
            'siswa' => $this->siswaModel->getSiswaWithKelas(),
            'kelas' => $this->kelasModel->findAll(),
            'tanggal' => date('Y-m-d')
        ];
        
        return view('absensi/create', $data);
    }

    public function store()
    {
        $rules = [
            'siswa_id' => 'required|integer',
            'tanggal' => 'required|valid_date',
            'status' => 'required|in_list[hadir,tidak_hadir,izin,sakit]',
            'keterangan' => 'max_length[500]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'siswa_id' => $this->request->getPost('siswa_id'),
            'tanggal' => $this->request->getPost('tanggal'),
            'status' => $this->request->getPost('status'),
            'keterangan' => $this->request->getPost('keterangan')
        ];

        // Check if attendance already exists for this student on this date
        if ($this->absensiModel->hasAttendanceToday($data['siswa_id'], $data['tanggal'])) {
            return redirect()->back()->withInput()->with('error', 'Absensi untuk siswa ini pada tanggal tersebut sudah ada!');
        }

        if ($this->absensiModel->save($data)) {
            return redirect()->to('/absensi')->with('success', 'Data absensi berhasil ditambahkan!');
        } else {
            return redirect()->back()->withInput()->with('errors', $this->absensiModel->errors());
        }
    }

    public function show($id)
    {
        $absensi = $this->absensiModel->getAbsensiWithDetails();
        $absensi = array_filter($absensi, function($item) use ($id) {
            return $item['id'] == $id;
        });
        
        if (empty($absensi)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data absensi tidak ditemukan');
        }
        
        $data = [
            'title' => 'Detail Absensi',
            'absensi' => array_values($absensi)[0]
        ];
        
        return view('absensi/show', $data);
    }

    public function edit($id)
    {
        $absensi = $this->absensiModel->find($id);
        
        if (!$absensi) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data absensi tidak ditemukan');
        }
        
        $data = [
            'title' => 'Edit Absensi',
            'absensi' => $absensi,
            'siswa' => $this->siswaModel->getSiswaWithKelas(),
            'kelas' => $this->kelasModel->findAll()
        ];
        
        return view('absensi/edit', $data);
    }

    public function update($id)
    {
        $absensi = $this->absensiModel->find($id);
        
        if (!$absensi) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data absensi tidak ditemukan');
        }

        $rules = [
            'siswa_id' => 'required|integer',
            'tanggal' => 'required|valid_date',
            'status' => 'required|in_list[hadir,tidak_hadir,izin,sakit]',
            'keterangan' => 'max_length[500]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'siswa_id' => $this->request->getPost('siswa_id'),
            'tanggal' => $this->request->getPost('tanggal'),
            'status' => $this->request->getPost('status'),
            'keterangan' => $this->request->getPost('keterangan')
        ];

        // Check if attendance already exists for different record
        $existingAttendance = $this->absensiModel->where([
            'siswa_id' => $data['siswa_id'], 
            'tanggal' => $data['tanggal'],
            'id !=' => $id
        ])->first();

        if ($existingAttendance) {
            return redirect()->back()->withInput()->with('error', 'Absensi untuk siswa ini pada tanggal tersebut sudah ada!');
        }

        if ($this->absensiModel->update($id, $data)) {
            return redirect()->to('/absensi')->with('success', 'Data absensi berhasil diupdate!');
        } else {
            return redirect()->back()->withInput()->with('errors', $this->absensiModel->errors());
        }
    }

    public function delete($id)
    {
        $absensi = $this->absensiModel->find($id);
        
        if (!$absensi) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Data absensi tidak ditemukan');
        }

        if ($this->absensiModel->delete($id)) {
            return redirect()->to('/absensi')->with('success', 'Data absensi berhasil dihapus!');
        } else {
            return redirect()->back()->with('error', 'Gagal menghapus data absensi!');
        }
    }

    public function summary()
    {
        $startDate = $this->request->getGet('start_date') ?? date('Y-m-01');
        $endDate = $this->request->getGet('end_date') ?? date('Y-m-d');
        $kelasId = $this->request->getGet('kelas_id');
        
        $data = [
            'title' => 'Laporan Absensi',
            'summary' => $this->absensiModel->getAbsensiSummary($startDate, $endDate, $kelasId),
            'kelas' => $this->kelasModel->findAll(),
            'startDate' => $startDate,
            'endDate' => $endDate,
            'selectedKelas' => $kelasId
        ];
        
        return view('absensi/summary', $data);
    }

    public function bulkCreate()
    {
        $tanggal = $this->request->getGet('tanggal') ?? date('Y-m-d');
        $kelasId = $this->request->getGet('kelas_id');
        
        $data = [
            'title' => 'Absensi Massal',
            'siswa' => $kelasId ? $this->siswaModel->where('kelas_id', $kelasId)->findAll() : [],
            'kelas' => $this->kelasModel->findAll(),
            'tanggal' => $tanggal,
            'selectedKelas' => $kelasId
        ];
        
        return view('absensi/bulk_create', $data);
    }

    public function bulkStore()
    {
        $tanggal = $this->request->getPost('tanggal');
        $absensiData = $this->request->getPost('absensi');
        
        if (!$tanggal || !$absensiData) {
            return redirect()->back()->with('error', 'Data tidak lengkap!');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            foreach ($absensiData as $siswaId => $attendance) {
                if (!empty($attendance['status'])) {
                    // Check if attendance already exists
                    if (!$this->absensiModel->hasAttendanceToday($siswaId, $tanggal)) {
                        $data = [
                            'siswa_id' => $siswaId,
                            'tanggal' => $tanggal,
                            'status' => $attendance['status'],
                            'keterangan' => $attendance['keterangan'] ?? null
                        ];
                        $this->absensiModel->save($data);
                    }
                }
            }

            $db->transComplete();

            if ($db->transStatus() === false) {
                return redirect()->back()->with('error', 'Gagal menyimpan data absensi!');
            }

            return redirect()->to('/absensi')->with('success', 'Data absensi massal berhasil disimpan!');
        } catch (\Exception $e) {
            $db->transRollback();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
