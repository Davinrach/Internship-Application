<?php
namespace App\Controllers;

use App\Models\LogbookModel;

class LogbookController extends BaseController
{
    protected $logbookModel;

    public function __construct()
    {
        $this->logbookModel = new LogbookModel();
    }

    private function generateUUID()
    {
        return sprintf(
            '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff), mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
        );
    }

    public function index()
    {
        $roleId = session()->get('role_id') ?? 1;
        $userId = session()->get('user_id');

        // Peserta: hanya lihat logbook milik sendiri
        if ($roleId == 3) {
            $month  = $this->request->getGet('bulan') ?? date('Y-m');
            [$year, $mon] = explode('-', $month);

            $logbooks = $this->logbookModel
                ->where('user_id', $userId)
                ->where("DATE_TRUNC('month', tanggal) = '$year-$mon-01'::date")
                ->orderBy('tanggal', 'DESC')
                ->findAll();

            // Cek apakah hari ini sudah mengisi logbook
            $todayFilled = $this->logbookModel
                ->where('user_id', $userId)
                ->where('tanggal', date('Y-m-d'))
                ->first();

            $data = [
                'title'        => 'Logbook Harian',
                'sidebarMenus' => (new \App\Repositories\MenuRepository())->getSidebarMenuByRole($roleId),
                'logbooks'     => $logbooks,
                'currentMonth' => $month,
                'todayFilled'  => $todayFilled,
                'roleId'       => $roleId,
            ];
            return view('modules/logbook/index', $data);
        }

        // Admin / Pembimbing: lihat semua logbook peserta
        $month  = $this->request->getGet('bulan') ?? date('Y-m');
        [$year, $mon] = explode('-', $month);
        $filterStatus = $this->request->getGet('status') ?? '';

        $builder = $this->logbookModel
            ->select('logbooks.*, users.full_name')
            ->join('users', 'users.id = logbooks.user_id')
            ->where("DATE_TRUNC('month', tanggal) = '$year-$mon-01'::date")
            ->orderBy('logbooks.tanggal', 'DESC');

        if ($filterStatus) {
            $builder->where('logbooks.status', $filterStatus);
        }

        $logbooks = $builder->findAll();

        $data = [
            'title'         => 'Logbook Peserta',
            'sidebarMenus'  => (new \App\Repositories\MenuRepository())->getSidebarMenuByRole($roleId),
            'logbooks'      => $logbooks,
            'currentMonth'  => $month,
            'filterStatus'  => $filterStatus,
            'roleId'        => $roleId,
        ];
        return view('modules/logbook/admin', $data);
    }

    // POST: Peserta - simpan logbook baru / update
    public function store()
    {
        $userId = session()->get('user_id');
        $id     = $this->request->getPost('id');

        $data = [
            'user_id'          => $userId,
            'tanggal'          => $this->request->getPost('tanggal'),
            'detail_kegiatan'  => $this->request->getPost('detail_kegiatan'),
            'catatan_kendala'  => $this->request->getPost('catatan_kendala'),
            'status'           => 'pending',
        ];

        // Handle Upload Lampiran
        $file = $this->request->getFile('lampiran');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/logbooks', $newName);
            $data['lampiran'] = $newName;
        }

        if ($id) {
            $this->logbookModel->update($id, $data);
            $msg = 'Logbook berhasil diperbarui!';
        } else {
            $existing = $this->logbookModel
                ->where('user_id', $userId)
                ->where('tanggal', $data['tanggal'])
                ->first();

            if ($existing) {
                return redirect()->back()->with('error', 'Logbook untuk tanggal ' . $data['tanggal'] . ' sudah ada. Silakan edit logbook tersebut.');
            }

            $data['id'] = $this->generateUUID();
            $this->logbookModel->insert($data);
            $msg = 'Logbook berhasil disimpan!';
        }

        return redirect()->to('/mmo-internship/logbook')->with('success', $msg);
    }

    // POST: Admin/Pembimbing - approve atau reject
    public function review($id)
    {
        $action   = $this->request->getPost('action');
        $feedback = $this->request->getPost('feedback_pembimbing');

        $this->logbookModel->update($id, [
            'status'              => $action,
            'feedback_pembimbing' => $feedback,
            'reviewed_by'         => session()->get('user_id'),
            'reviewed_at'         => date('Y-m-d H:i:s'),
        ]);

        $msg = $action === 'approved' ? 'Logbook disetujui!' : 'Logbook ditolak, peserta diminta revisi.';
        return redirect()->back()->with('success', $msg);
    }

    // GET: Detail logbook
    public function detail($id)
    {
        $roleId  = session()->get('role_id') ?? 1;
        $logbook = $this->logbookModel
            ->select('logbooks.*, users.full_name')
            ->join('users', 'users.id = logbooks.user_id')
            ->where('logbooks.id', $id)
            ->first();

        if (!$logbook) {
            return redirect()->to('/mmo-internship/logbook')->with('error', 'Logbook tidak ditemukan.');
        }

        $data = [
            'title'        => 'Detail Logbook',
            'sidebarMenus' => (new \App\Repositories\MenuRepository())->getSidebarMenuByRole($roleId),
            'logbook'      => $logbook,
            'roleId'       => $roleId,
        ];
        return view('modules/logbook/detail', $data);
    }

    // POST: Peserta - hapus logbook (hanya yang masih pending)
    public function delete($id)
    {
        $userId  = session()->get('user_id');
        $logbook = $this->logbookModel->where('id', $id)->where('user_id', $userId)->first();

        if ($logbook && $logbook['status'] === 'pending') {
            $this->logbookModel->delete($id);
            return redirect()->to('/mmo-internship/logbook')->with('success', 'Logbook berhasil dihapus.');
        }

        return redirect()->to('/mmo-internship/logbook')->with('error', 'Logbook tidak dapat dihapus karena sudah direview.');
    }
}
