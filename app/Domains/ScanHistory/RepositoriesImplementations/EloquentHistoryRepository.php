<?php

namespace App\Domains\ScanHistory\RepositoriesImplementations;

use App\Domains\ScanHistory\Models\History;
use App\Domains\ScanHistory\Repositories\HistoryRepository;

class EloquentHistoryRepository implements HistoryRepository {

    public function __construct(private History $model) {
        $this->model = $model;
    }

    public function all($req) {
        return $this->model
            ->with('truck:id,vehicle_id,plate_no')
            ->where(function ($q) use ($req){
                $user = auth()->user();
                if ($user->role != 'Admin'){
                    $q->where('location', $user->branch);
                }

                $search = $req['search'];
                if ($req['search']){
                    $search = "%$search%";
                    $q->whereHas('truck', function($q) use($search){
                        $q->where('vehicle_id', "LIKE", $search)
                            ->orWhere('vehicle_id', "LIKE", $search)
                            ->orWhere('location', "LIKE", $search);
                    });
                }
                if ($req['date_from']){
                    $q->where('date_scan', '>=', $req['date_from']);
                }
                if ($req['date_until']){
                    $q->where('date_scan', '<=', $req['date_until']);
                }
                if ($req['type']){
                    $q->where('type', $req['type']);
                }
            })
            ->paginate($req['page_size'] ?? 10);
    }

    public function allWithTruck($req) {
        return $this->model
            ->with('truck')
            ->where(function ($q) use ($req){
                $user = auth()->user();
                if ($user->role != 'Admin'){
                    $q->where('location', $user->branch);
                }

                $search = $req['search'];
                if ($req['search']){
                    $search = "%$search%";
                    $q->whereHas('truck', function($q) use($search){
                        $q->where('vehicle_id', "LIKE", $search)
                            ->orWhere('vehicle_id', "LIKE", $search)
                            ->orWhere('location', "LIKE", $search);
                    });
                }
                if ($req['date_from']){
                    info($req);
                    $q->where('date_scan', '>=', $req['date_from']);
                }
                if ($req['date_until']){
                    $q->where('date_scan', '<=', $req['date_until']);
                }
                if ($req['type']){
                    $q->where('type', $req['type']);
                }
            })
            ->get();
    }

    public function find($id) {
        return $this->model->findOrFail($id);
    }

    public function create(array $data) {
        $this->model->create($data);
    }

    public function insert(array $data) {
        $this->model->insert($data);
    }

}
