<?php
namespace App\Repositories;
use App\Models\UserModel;

class UserRepository
{
    protected $model;

    public function __construct()
    {
        $this->model = new UserModel();
    }

    public function findAll()
    {
        return $this->model->select('users.*, roles.name as role_name')
                           ->join('roles', 'roles.id = users.role_id')
                           ->findAll();
    }

    public function findById($id)
    {
        return $this->model->find($id);
    }
    
    public function findByUsername($username)
    {
        return $this->model->where('username', $username)->first();
    }

    public function create($data)
    {
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        return $this->model->insert($data);
    }

    public function update($id, $data)
    {
        if (isset($data['password']) && !empty($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        } else {
            unset($data['password']);
        }
        return $this->model->update($id, $data);
    }

    public function delete($id)
    {
        return $this->model->delete($id);
    }
}
