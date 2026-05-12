<?php
namespace App\Controllers;

use App\Models\AssignmentModel;
use App\Models\AssignmentSubmissionModel;

class PenugasanController extends BaseController
{
    protected $assignmentModel;
    protected $submissionModel;

    public function __construct()
    {
        $this->assignmentModel = new AssignmentModel();
        $this->submissionModel = new AssignmentSubmissionModel();
    }

    public function index()
    {
        $roleId = session()->get('role_id') ?? 1;
        $userId = session()->get('user_id');

        if ($roleId == 3) {
            // Peserta Magang - Lihat tugas yang tersedia
            $assignments = $this->assignmentModel->orderBy('due_date', 'ASC')->findAll();
            
            // Ambil status pengumpulan tiap tugas
            foreach ($assignments as &$as) {
                $as['my_submission'] = $this->submissionModel
                    ->where('assignment_id', $as['id'])
                    ->where('user_id', $userId)
                    ->first();
            }
            $view = 'modules/penugasan/index';
        } else {
            // Admin / Pembimbing - Lihat semua tugas yang dibuat
            $assignments = $this->assignmentModel->orderBy('created_at', 'DESC')->findAll();
            $view = 'modules/penugasan/admin';
        }

        $data = [
            'title'        => 'Manajemen Penugasan',
            'sidebarMenus' => (new \App\Repositories\MenuRepository())->getSidebarMenuByRole($roleId),
            'assignments'  => $assignments,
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

    // Admin Action: Create Assignment
    public function store()
    {
        $title = $this->request->getPost('title');
        $this->assignmentModel->insert([
            'id'          => $this->generateUUID(),
            'title'       => $title,
            'description' => $this->request->getPost('description'),
            'due_date'    => $this->request->getPost('due_date'),
            'created_by'  => session()->get('user_id'),
        ]);

        $this->generateNotifications(
            'Tugas Baru',
            "Hai {name}, ada tugas baru nih: **{$title}**. Semangat mengerjakannya ya!",
            'mmo-internship/penugasan'
        );

        return redirect()->to('/mmo-internship/penugasan')->with('success', 'Tugas baru berhasil diterbitkan!');
    }

    // Intern Action: Submit Assignment
    public function submit()
    {
        $userId = session()->get('user_id');
        $assignmentId = $this->request->getPost('assignment_id');

        // Cek jika sudah pernah mengumpulkan (Update jika sudah ada)
        $existing = $this->submissionModel
            ->where('assignment_id', $assignmentId)
            ->where('user_id', $userId)
            ->first();

        $data = [
            'submission_link' => $this->request->getPost('submission_link'),
            'status'          => 'pending',
            'updated_at'      => date('Y-m-d H:i:s')
        ];

        if ($existing) {
            $this->submissionModel->update($existing['id'], $data);
        } else {
            $data['id'] = $this->generateUUID();
            $data['assignment_id'] = $assignmentId;
            $data['user_id'] = $userId;
            $data['created_at'] = date('Y-m-d H:i:s');
            $this->submissionModel->insert($data);
        }

        return redirect()->to('/mmo-internship/penugasan')->with('success', 'Tugas berhasil dikumpulkan!');
    }

    // Admin Action: Review Submission
    public function review($submissionId)
    {
        $this->submissionModel->update($submissionId, [
            'score'    => $this->request->getPost('score'),
            'feedback' => $this->request->getPost('feedback'),
            'status'   => 'reviewed',
        ]);

        return redirect()->back()->with('success', 'Penilaian berhasil disimpan!');
    }

    // Admin Action: View Submissions
    public function viewSubmissions($assignmentId)
    {
        $roleId = session()->get('role_id') ?? 1;
        $assignment = $this->assignmentModel->find($assignmentId);
        $submissions = $this->submissionModel->select('assignment_submissions.*, users.full_name')
            ->join('users', 'users.id = assignment_submissions.user_id')
            ->where('assignment_id', $assignmentId)
            ->findAll();

        $data = [
            'title'        => 'Detail Pengumpulan: ' . $assignment['title'],
            'sidebarMenus' => (new \App\Repositories\MenuRepository())->getSidebarMenuByRole($roleId),
            'assignment'   => $assignment,
            'submissions'  => $submissions
        ];

        return view('modules/penugasan/submissions', $data);
    }
}
