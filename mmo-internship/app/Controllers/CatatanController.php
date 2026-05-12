<?php
namespace App\Controllers;

use App\Models\NoteModel;

class CatatanController extends BaseController
{
    protected $noteModel;

    public function __construct()
    {
        $this->noteModel = new NoteModel();
    }

    public function index()
    {
        $roleId = session()->get('role_id') ?? 1;
        $userId = session()->get('user_id');

        if ($roleId != 3) {
            return redirect()->to('/mmo-internship/dashboard')->with('error', 'Halaman Catatan hanya tersedia untuk Peserta Magang.');
        }

        // Urutkan berdasarkan Pin dulu, baru Update terbaru
        $notes = $this->noteModel->where('user_id', $userId)
            ->orderBy('is_pinned', 'DESC')
            ->orderBy('updated_at', 'DESC')
            ->findAll();

        $data = [
            'title'        => 'Catatan Pribadi',
            'sidebarMenus' => (new \App\Repositories\MenuRepository())->getSidebarMenuByRole($roleId),
            'notes'        => $notes,
        ];
        return view('modules/catatan/index', $data);
    }

    private function generateUUID() {
        return sprintf( '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand( 0, 0xffff ), mt_rand( 0, 0xffff ), mt_rand( 0, 0xffff ),
            mt_rand( 0, 0x0fff ) | 0x4000, mt_rand( 0, 0x3fff ) | 0x8000,
            mt_rand( 0, 0xffff ), mt_rand( 0, 0xffff ), mt_rand( 0, 0xffff )
        );
    }

    public function store()
    {
        $id = $this->request->getPost('id');
        $data = [
            'user_id'   => session()->get('user_id'),
            'title'     => $this->request->getPost('title'),
            'content'   => $this->request->getPost('content'),
            'is_pinned' => $this->request->getPost('is_pinned') == '1' ? true : false,
        ];

        if ($id) {
            $this->noteModel->update($id, $data);
            $message = 'Catatan berhasil diperbarui!';
        } else {
            $data['id'] = $this->generateUUID();
            $this->noteModel->insert($data);
            $message = 'Catatan baru berhasil disimpan!';
        }

        return redirect()->to('/mmo-internship/catatan')->with('success', $message);
    }

    public function togglePin($id)
    {
        $note = $this->noteModel->find($id);
        if ($note) {
            $this->noteModel->update($id, ['is_pinned' => !$note['is_pinned']]);
        }
        return redirect()->to('/mmo-internship/catatan');
    }

    public function delete($id)
    {
        $this->noteModel->delete($id);
        return redirect()->to('/mmo-internship/catatan')->with('success', 'Catatan berhasil dihapus.');
    }
}
