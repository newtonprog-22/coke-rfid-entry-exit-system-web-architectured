<?php

namespace App\Http\Controllers;

use App\Domains\ScanHistory\Services\HistoryService;
use App\Domains\Truck\Repositories\TruckRepository;
use App\Http\Requests\ScanHistory\HistoryRequest;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class HistoryController extends Controller
{
    function __construct(private HistoryService $historyService)
    {
        $this->historyService = $historyService;
    }

    function getStatus($location, $code, $station){
        // return response("0");
        if (Cache::get("saved:$location-$code-$station")) return response("2");
        if (Cache::get("read:$location-$code-$station")) return response("1");
        return response("0");
    }

    function storeFromReader($location, $code, $station, Request $req, TruckRepository $truckRepo)
    {
        // info($req->all());
        $validated = $req->validate([
            '*.data.idHex' => 'required',
            '*.data.antenna' => 'required|integer',
        ]);

        $this->historyService->storeFromReader($location, $code, $station, $validated, $truckRepo);
    }


    function index() {
        return inertia('History/Index');
    }

    function all(Request $req):Response {
        return response($this->historyService->all($req));
    }

    function create(HistoryRequest $req) {
        $this->historyService->create($req->validated());
        return response(null, 201);
    }

    public function export(Request $req)
    {
        return $this->historyService->export($req);
    }

}
