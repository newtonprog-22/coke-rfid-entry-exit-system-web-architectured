<?php

namespace App\Domains\User\Services;

use App\Domains\User\Repositories\UserRepository;

class UserService{
    function __construct(private UserRepository $repo)
    {
        $this->repo = $repo;
    }

    function all($req){
        return $this->repo->all($req);
    }
    function create($data){
        return $this->repo->create($data);
    }

    function update($id, $data){
        return $this->repo->update($id, $data);
    }

    function delete($id){
        return $this->repo->delete($id);
    }

}