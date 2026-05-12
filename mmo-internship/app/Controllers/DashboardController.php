<?php
namespace App\Controllers;

use App\Repositories\MenuRepository;

class DashboardController extends BaseController
{
    public function index()
    {
        $menuRepo = new MenuRepository();
        $roleId = session()->get('role_id') ?? 1; 
        $userId = session()->get('user_id');
        
        $announcementModel = new \App\Models\AnnouncementModel();
        $userModel = new \App\Models\UserModel();
        $absensiModel = new \App\Models\AttendanceModel();
        $assignmentModel = new \App\Models\AssignmentModel();
        $submissionModel = new \App\Models\AssignmentSubmissionModel();
        
        $today = date('Y-m-d');
        $stats = [];
        
        if ($roleId == 3) {
            // Stats Peserta
            $stats['hadir'] = $absensiModel->where('user_id', $userId)->where('status', 'hadir')->countAllResults();
            $stats['izin_sakit'] = $absensiModel->where('user_id', $userId)->whereIn('status', ['izin', 'sakit'])->countAllResults();
            $stats['tugas_selesai'] = $submissionModel->where('user_id', $userId)->where('status', 'approved')->countAllResults();
            $stats['tugas_pending'] = $submissionModel->where('user_id', $userId)->whereIn('status', ['submitted', 'needs_revision'])->countAllResults();
            
            $recentAbsensi = $absensiModel->where('user_id', $userId)->orderBy('date', 'DESC')->limit(3)->findAll();
            $activeTasks = $assignmentModel->orderBy('due_date', 'ASC')->limit(3)->findAll();
        } else {
            // Stats Admin/Pembimbing
            $totalPeserta = $userModel->where('role_id', 3)->countAllResults();
            $hadirHariIni = $absensiModel->where('date', $today)->where('status', 'hadir')->countAllResults();
            $tugasAktif = $assignmentModel->where('due_date >=', $today)->countAllResults();
            
            $stats = [
                'total_peserta' => $totalPeserta,
                'hadir_hari_ini'=> $hadirHariIni,
                'tugas_aktif'   => $tugasAktif,
                'belum_absen'   => max(0, $totalPeserta - $hadirHariIni)
            ];
            
            $recentAbsensi = $absensiModel->select('attendances.*, users.full_name, users.avatar')
                ->join('users', 'users.id = attendances.user_id')
                ->where('date', $today)
                ->orderBy('check_in', 'DESC')
                ->limit(3)
                ->findAll();
                
            $activeTasks = $assignmentModel->orderBy('created_at', 'DESC')->limit(3)->findAll();
            foreach($activeTasks as &$task) {
                $task['submitted_count'] = $submissionModel->where('assignment_id', $task['id'])->countAllResults();
            }
        }
        
        $data = [
            'title'             => 'Dashboard - MagangKu',
            'sidebarMenus'      => $menuRepo->getSidebarMenuByRole($roleId),
            'latestAnnouncement'=> $announcementModel->orderBy('created_at', 'DESC')->first(),
            'roleId'            => $roleId,
            'stats'             => $stats,
            'recentAbsensi'     => $recentAbsensi,
            'activeTasks'       => $activeTasks,
            'totalPeserta'      => $roleId != 3 ? $totalPeserta : 0
        ];
        
        return view('dashboard/index', $data);
    }
}
