<?php

namespace App\Controllers;

use App\Models\NotificationModel;

class NotificationController extends BaseController
{
    protected $notificationModel;

    public function __construct()
    {
        $this->notificationModel = new NotificationModel();
    }

    // Get unread count for navbar
    public function getUnreadCount()
    {
        $userId = session()->get('user_id');
        if (!$userId) return $this->response->setJSON(['count' => 0]);

        $count = $this->notificationModel->where('user_id', $userId)->where('is_read', false)->countAllResults();
        return $this->response->setJSON(['count' => $count]);
    }

    // Get list for dropdown
    public function getList()
    {
        $userId = session()->get('user_id');
        if (!$userId) return $this->response->setJSON([]);

        $notifications = $this->notificationModel
            ->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->limit(5)
            ->findAll();

        return $this->response->setJSON($notifications);
    }

    // Mark as read
    public function markAsRead($id)
    {
        $this->notificationModel->update($id, ['is_read' => true]);
        return $this->response->setJSON(['success' => true]);
    }

    // Mark all as read
    public function markAllAsRead()
    {
        $userId = session()->get('user_id');
        $this->notificationModel->where('user_id', $userId)->set(['is_read' => true])->update();
        return $this->response->setJSON(['success' => true]);
    }
}
