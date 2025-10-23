<?php

namespace App\Domains\User\RepositoriesImplementations;

use App\Domains\User\Repositories\UserRepository;
use App\Models\User;

class EloquentUserRepository implements UserRepository {

    public function __construct(private User $model) {
        $this->model = $model;
    }

    public function all($req) {
        return $this->model
            ->where(function ($q) use($req){
                if (!$req['search']) return;
                
                $search = "%" . $req['search'] . "%";
                $q
                    ->where('name', 'like', $search)
                    ->orWhere('role', 'like', $search)
                    ->orWhere('branch', 'like', $search)
                    ->orWhere('email', 'like', $search);
            })
            ->paginate($req['page_size'] ?? 10);
    }

    public function find($id) {
        return $this->model->findOrFail($id);
    }

    public function create(array $data) {
        return $this->model->create($data);
    }

    public function update($id, array $data) {
        $branch = $this->find($id);
        $branch->update($data);
        return $branch;
    }

    public function delete($id) {
        $branch = $this->find($id);
        return $branch->delete();
    }
}
