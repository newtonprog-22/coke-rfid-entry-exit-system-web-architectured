<?php

namespace App\Domains\Truck\Repositories;

interface TruckRepository {
    function all($req);
    function find($id);
    function findByVehicleId($vehicleId);
    function getWhereInRfid($rfids);
    function create(array $data);
    function insert(array $data);
    function update($id, array $data);
    function delete($id);
}
