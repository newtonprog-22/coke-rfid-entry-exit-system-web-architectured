<?php

namespace App\Domains\Truck\RepositoriesImplementations;

use App\Domains\Truck\Models\Truck;
use App\Domains\Truck\Repositories\TruckRepository;

class EloquentTruckRepository implements TruckRepository {

    public function __construct(private Truck $model) {
        $this->model = $model;
    }

    public function all($req) {
        return $this->model
            ->where(function ($q) use($req){
                $user = auth()->user();
                if ($user->role != 'Admin'){
                    $q->where('location', $user->branch);
                }
                
                if (!$req['search']) return;

                $search = '%' . $req['search'] . '%';
                $q->where('vehicle_id', "LIKE", $search)
                    ->orWhere('vehicle_id', "LIKE", $search)
                    ->orWhere('location', "LIKE", $search);
            })
            ->paginate($req['page_size'] ?? 10);
    }

    public function find($id) {
        return $this->model->findOrFail($id);
    }

    public function findByVehicleId($vehicleId) {
        return $this->model->where('vehicle_id', $vehicleId)->first();
    }

    public function getWhereInRfid($rfids) {
        return $this->model->whereIn('rfid', $rfids)->get();
    }

    public function create(array $data) {
        $this->model->create($data);
    }

    public function insert(array $data) {
        $this->model->insert($data);
    }

    public function update($id, array $data) {
        $truck = $this->find($id);
        $truck->update($data);
        return $truck;
    }

    public function delete($id) {
        $truck = $this->find($id);
        return $truck->delete();
    }
}
