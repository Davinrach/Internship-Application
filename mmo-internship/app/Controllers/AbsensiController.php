<?php
namespace App\Controllers;

use App\Models\AttendanceModel;

class AbsensiController extends BaseController
{
    protected $attendanceModel;

    public function __construct()
    {
        $this->attendanceModel = new AttendanceModel();
    }

    public function index()
    {
        $roleId = session()->get('role_id') ?? 1;
        $userId = session()->get('user_id');

        if ($roleId == 3) {
            // Peserta Magang - Hanya lihat miliknya sendiri
            $attendances = $this->attendanceModel->where('user_id', $userId)->orderBy('date', 'DESC')->findAll();
            $view = 'modules/absensi/index';
        } else {
            // Admin / Pembimbing - Lihat semua absensi peserta
            $attendances = $this->attendanceModel->select('attendances.*, users.full_name as intern_name')
                                ->join('users', 'users.id = attendances.user_id')
                                ->orderBy('date', 'DESC')
                                ->findAll();
            $view = 'modules/absensi/admin';
        }

        $data = [
            'title'        => 'Manajemen Absensi',
            'sidebarMenus' => (new \App\Repositories\MenuRepository())->getSidebarMenuByRole($roleId),
            'attendances'  => $attendances,
            'today'        => date('Y-m-d'),
            'roleId'       => $roleId
        ];
        return view($view, $data);
    }

    private function generateUUID() {
        return sprintf( '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand( 0, 0xffff ), mt_rand( 0, 0xffff ), mt_rand( 0, 0xffff ),
            mt_rand( 0, 0x0fff ) | 0x4000, mt_rand( 0, 0x3fff ) | 0x8000,
            mt_rand( 0, 0xffff ), mt_rand( 0, 0xffff ), mt_rand( 0, 0xffff )
        );
    }

    public function checkIn()
    {
        $userId = session()->get('user_id');
        $date = date('Y-m-d');
        
        // Cek apakah sudah absen hari ini
        $existing = $this->attendanceModel->where('user_id', $userId)->where('date', $date)->first();
        if ($existing) {
            return redirect()->back()->with('error', 'Anda sudah melakukan absensi hari ini.');
        }

        $status = $this->request->getPost('status') ?? 'hadir';
        $notes = $this->request->getPost('notes');

        $data = [
            'id'          => $this->generateUUID(),
            'user_id'     => $userId,
            'date'        => $date,
            'check_in'    => date('H:i:s'),
            'status'      => $status,
            'notes'       => $notes,
            'is_approved' => false,
            'created_at'  => date('Y-m-d H:i:s')
        ];

        if ($status === 'hadir') {
            $data['latitude']  = $this->request->getPost('latitude');
            $data['longitude'] = $this->request->getPost('longitude');
        }

        // Handle Image Upload
        $image = $this->request->getFile('image_proof');
        if ($image && $image->isValid() && !$image->hasMoved()) {
            $newName = $image->getRandomName();
            $image->move(FCPATH . 'uploads/absensi', $newName);
            $data['image_proof'] = $newName;
        }

        $this->attendanceModel->insert($data);

        $msg = ($status === 'hadir') ? 'Absen masuk berhasil!' : 'Pengajuan '.ucfirst($status).' berhasil dikirim!';
        return redirect()->back()->with('success', $msg);
    }

    public function checkOut($id)
    {
        $this->attendanceModel->update($id, [
            'check_out'  => date('H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        return redirect()->to('/mmo-internship/absensi')->with('success', 'Berhasil melakukan Absen Keluar! Selamat beristirahat.');
    }

    public function approve($id)
    {
        $db = \Config\Database::connect();
        $id = trim($id);
        
        // Memaksa update menggunakan Query Builder dengan pengecekan affectedRows
        $db->table('attendances')
           ->where('id', $id)
           ->update([
               'is_approved' => 'true', // Menggunakan string 'true' untuk kompatibilitas ketat PostgreSQL
               'approved_by' => session()->get('user_id'),
               'approved_at' => date('Y-m-d H:i:s')
           ]);

        $affected = $db->affectedRows();

        if ($affected > 0) {
            return redirect()->to('/mmo-internship/absensi')->with('success', "Absensi berhasil disetujui (ACC). [ID: " . substr($id, 0, 8) . "]");
        } else {
            // Cek apakah data sebenarnya ada tapi tidak bisa di-update
            $cek = $db->table('attendances')->where('id', $id)->get()->getRow();
            if (!$cek) {
                return redirect()->to('/mmo-internship/absensi')->with('error', "Gagal: Data absensi tidak ditemukan di DB. [ID: " . substr($id, 0, 8) . "]");
            } else {
                return redirect()->to('/mmo-internship/absensi')->with('error', "Gagal: Data ada tapi gagal diperbarui. Mungkin sudah di-ACC sebelumnya.");
            }
        }
    }
}
