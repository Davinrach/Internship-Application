<?php
namespace App\Controllers;

class PesertaController extends BaseController
{
    protected $userModel;
    protected $absensiModel;
    protected $submissionModel;
    protected $logbookModel;

    public function __construct()
    {
        $this->userModel = new \App\Models\UserModel();
        $this->absensiModel = new \App\Models\AttendanceModel();
        $this->submissionModel = new \App\Models\AssignmentSubmissionModel();
        $this->logbookModel = new \App\Models\LogbookModel();
    }

    public function index()
    {
        // Ambil semua user dengan role_id = 3 (Peserta Magang)
        $peserta = $this->userModel->where('role_id', 3)->findAll();

        $data = [
            'title'        => 'Direktori Peserta Magang',
            'sidebarMenus' => (new \App\Repositories\MenuRepository())->getSidebarMenuByRole(session()->get('role_id') ?? 1),
            'peserta'      => $peserta
        ];
        
        return view('modules/peserta/index', $data);
    }

    public function detail($id)
    {
        $peserta = $this->userModel->where('role_id', 3)->find($id);
        
        if (!$peserta) {
            return redirect()->to('/mmo-internship/peserta')->with('error', 'Peserta tidak ditemukan.');
        }

        // --- STATISTIK ABSENSI ---
        $absenHadir = $this->absensiModel->where('user_id', $id)->where('status', 'hadir')->countAllResults();
        $absenTelat = $this->absensiModel->where('user_id', $id)->where('status', 'terlambat')->countAllResults();
        $absenIzin  = $this->absensiModel->where('user_id', $id)->where('status', 'izin')->countAllResults();
        $absenSakit = $this->absensiModel->where('user_id', $id)->where('status', 'sakit')->countAllResults();

        // --- STATISTIK PENUGASAN ---
        $tugasSelesai = $this->submissionModel->where('user_id', $id)->where('status', 'approved')->countAllResults();
        $tugasPending = $this->submissionModel->where('user_id', $id)->where('status', 'submitted')->countAllResults();
        $tugasRevisi  = $this->submissionModel->where('user_id', $id)->where('status', 'needs_revision')->countAllResults();

        // --- STATISTIK LOGBOOK ---
        $logbookTotal = $this->logbookModel->where('user_id', $id)->countAllResults();
        $logbookTerbaru = $this->logbookModel->where('user_id', $id)->orderBy('tanggal', 'DESC')->limit(3)->findAll();

        $data = [
            'title'        => 'Rapor Magang: ' . $peserta['full_name'],
            'sidebarMenus' => (new \App\Repositories\MenuRepository())->getSidebarMenuByRole(session()->get('role_id') ?? 1),
            'peserta'      => $peserta,
            'stats'        => [
                'hadir'        => $absenHadir,
                'telat'        => $absenTelat,
                'izin'         => $absenIzin,
                'sakit'        => $absenSakit,
                'tugas_selesai'=> $tugasSelesai,
                'tugas_pending'=> $tugasPending,
                'tugas_revisi' => $tugasRevisi,
                'logbook_total'=> $logbookTotal
            ],
            'logbooks'     => $logbookTerbaru
        ];

        return view('modules/peserta/detail', $data);
    }
}
