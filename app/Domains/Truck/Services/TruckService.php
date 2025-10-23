<?php

namespace App\Domains\Truck\Services;

use App\Domains\Truck\Repositories\TruckRepository;
use PhpOffice\PhpSpreadsheet\IOFactory;

class TruckService {
    function __construct(private TruckRepository $repo)
    {
        $this->repo = $repo;
    }

    function all($req){
        return $this->repo->all($req);
    }
    function create($data){
        $this->repo->create($data);
    }
    function upload($file){
        $spreadsheet = IOFactory::load($file->getRealPath());
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray();

        $datas = [];
        $firstRow = true;

        foreach ($rows as $row) {
            if ($firstRow){
                $firstRow = false;
                continue;
            }
            if (empty(array_filter($row)) || count($row) < 8) continue;
            
            $data = [
                'rfid' => $row[0],
                'vehicle_id' => $row[1],
                'plate_no' => $row[2],
                'capacity' => $row[3],
                'agent' => $row[4],
                'location_code' => $row[5],
                'location' => $row[6],
                'provider' => $row[7],
            ];
            
            $truck = $this->repo->findByVehicleId($row[1]);
            if ($truck){
                $truck->update($data);
                continue;
            }

            $datas[] = $data;
        }

        $this->repo->insert($datas);
    }

    function update($id, $data){
        return $this->repo->update($id, $data);
    }

    function delete($id){
        return $this->repo->delete($id);
    }

}