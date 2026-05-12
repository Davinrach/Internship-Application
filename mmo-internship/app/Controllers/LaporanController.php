<?php
namespace App\Controllers;

class LaporanController extends BaseController
{
    protected $userModel;
    protected $absensiModel;
    protected $logbookModel;

    public function __construct()
    {
        $this->userModel = new \App\Models\UserModel();
        $this->absensiModel = new \App\Models\AttendanceModel();
        $this->logbookModel = new \App\Models\LogbookModel();
    }

    public function index()
    {
        $roleId = session()->get('role_id');
        $peserta = [];
        
        // Jika Admin/Pembimbing, ambil daftar peserta untuk dipilih
        if ($roleId == 1 || $roleId == 2) {
            $peserta = $this->userModel->where('role_id', 3)->findAll();
        }

        $data = [
            'title'        => 'Pusat Ekspor Laporan',
            'sidebarMenus' => (new \App\Repositories\MenuRepository())->getSidebarMenuByRole($roleId ?? 1),
            'peserta'      => $peserta,
            'roleId'       => $roleId
        ];
        return view('modules/laporan/index', $data);
    }

    public function exportCSV()
    {
        $roleId   = session()->get('role_id');
        $tipeData = $this->request->getPost('tipe_data');
        $tglMulai = $this->request->getPost('start_date');
        $tglAkhir = $this->request->getPost('end_date');
        
        // Tentukan User ID yang akan diekspor
        $targetUserId = session()->get('user_id'); 
        if ($roleId == 1 || $roleId == 2) {
            $selectedUser = $this->request->getPost('user_id');
            if (!empty($selectedUser)) {
                $targetUserId = $selectedUser;
            }
        }

        $user = $this->userModel->find($targetUserId);
        if (!$user) return redirect()->back()->with('error', 'User tidak ditemukan.');

        $filename = 'Laporan_' . ucfirst($tipeData) . '_' . preg_replace('/[^A-Za-z0-9\-]/', '', $user['full_name']) . '_' . date('Ymd_His') . '.csv';

        // Konfigurasi Header untuk file CSV
        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: application/csv; ");

        $file = fopen('php://output', 'w');
        // Tambahkan BOM agar Excel membaca karakter UTF-8 dengan benar
        fputs($file, $bom = (chr(0xEF) . chr(0xBB) . chr(0xBF)));

        if ($tipeData == 'absensi') {
            $header = ["Tanggal", "Jam Masuk", "Jam Keluar", "Status", "Keterangan/Izin"];
            fputcsv($file, $header);

            $builder = $this->absensiModel->where('user_id', $targetUserId);
            if (!empty($tglMulai)) $builder->where('date >=', $tglMulai);
            if (!empty($tglAkhir)) $builder->where('date <=', $tglAkhir);
            
            $dataAbsen = $builder->orderBy('date', 'ASC')->findAll();

            foreach ($dataAbsen as $absen) {
                fputcsv($file, [
                    date('d M Y', strtotime($absen['date'])),
                    $absen['check_in'] ?? '-',
                    $absen['check_out'] ?? '-',
                    ucfirst($absen['status']),
                    strip_tags($absen['notes'] ?? '-')
                ]);
            }
        } 
        else if ($tipeData == 'logbook') {
            $header = ["Tanggal", "Aktivitas / Pekerjaan", "Catatan / Kendala", "Status ACC"];
            fputcsv($file, $header);

            $builder = $this->logbookModel->where('user_id', $targetUserId);
            if (!empty($tglMulai)) $builder->where('tanggal >=', $tglMulai);
            if (!empty($tglAkhir)) $builder->where('tanggal <=', $tglAkhir);
            
            $dataLogbook = $builder->orderBy('tanggal', 'ASC')->findAll();

            foreach ($dataLogbook as $lb) {
                fputcsv($file, [
                    date('d M Y', strtotime($lb['tanggal'])),
                    strip_tags($lb['detail_kegiatan']),
                    strip_tags($lb['catatan_kendala'] ?? '-'),
                    ucfirst($lb['status'])
                ]);
            }
        }

        fclose($file);
        exit();
    }
}
