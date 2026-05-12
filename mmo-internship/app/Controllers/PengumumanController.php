<?php

namespace App\Controllers;

use App\Models\AnnouncementModel;
use App\Models\UserModel;

class PengumumanController extends BaseController
{
    protected $announcementModel;
    protected $userModel;

    public function __construct()
    {
        $this->announcementModel = new AnnouncementModel();
        $this->userModel = new UserModel();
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

        $data = [
            'title'         => 'Pengumuman',
            'sidebarMenus'  => (new \App\Repositories\MenuRepository())->getSidebarMenuByRole($roleId),
            'announcements' => $this->announcementModel->orderBy('created_at', 'DESC')->findAll(),
            'roleId'        => $roleId
        ];

        $view = ($roleId == 3) ? 'modules/pengumuman/index' : 'modules/pengumuman/admin';
        return view($view, $data);
    }

    public function store()
    {
        $id = $this->generateUUID();
        $title = $this->request->getPost('title');
        $content = $this->request->getPost('content');
        $type = $this->request->getPost('type');
        $eventDate = $this->request->getPost('event_date');

        $data = [
            'id'         => $id,
            'title'      => $title,
            'content'    => $content,
            'event_date' => !empty($eventDate) ? $eventDate : null,
            'type'       => $type,
            'created_by' => session()->get('user_id'),
        ];

        if ($this->announcementModel->insert($data)) {
            // Generate Notifikasi Bot untuk Dashboard
            $this->generateNotifications(
                'Pengumuman Baru', 
                "Hai {name}, kita mendapat pengumuman baru: **{$title}** pada tanggal " . date('d M Y') . ". Silakan dicek ya!",
                'mmo-internship/pengumuman'
            );

            // Kirim Email ke Semua Peserta (Role ID 3)
            $this->sendEmailToAllInterns($title, $content, $eventDate);
            return redirect()->back()->with('success', 'Pengumuman berhasil diterbitkan!');
        }

        return redirect()->back()->with('error', 'Gagal menerbitkan pengumuman.');
    }

    public function delete($id)
    {
        if ($this->announcementModel->delete($id)) {
            return redirect()->back()->with('success', 'Pengumuman berhasil dihapus!');
        }
        return redirect()->back()->with('error', 'Gagal menghapus pengumuman.');
    }

    private function sendEmailToAllInterns($title, $content, $eventDate = null)
    {
        $interns = $this->userModel->where('role_id', 3)->findAll();
        
        if (empty($interns)) return;

        $email = \Config\Services::email();

        $eventHtml = "";
        if (!empty($eventDate)) {
            $formattedDate = date('d F Y, H:i', strtotime($eventDate));
            $eventHtml = "<p style='color:#6366f1; font-weight:bold;'>📅 Jadwal Acara: {$formattedDate}</p>";
        }

        foreach ($interns as $intern) {
            if (empty($intern['email'])) continue;

            $email->setTo($intern['email']);
            $email->setFrom('no-reply@mmo-internship.com', 'MMO Internship System');
            $email->setSubject('[PENGUMUMAN BARU] ' . $title);
            
            $message = "
                <h2>Halo, {$intern['full_name']}!</h2>
                <p>Ada pengumuman baru di platform MMO Internship:</p>
                <hr>
                <h3>{$title}</h3>
                {$eventHtml}
                <div>{$content}</div>
                <hr>
                <p>Silakan login ke dashboard untuk detail selengkapnya.</p>
                <p>Terima kasih.</p>
            ";

            $email->setMessage($message);
            $email->send();
        }
    }
}
