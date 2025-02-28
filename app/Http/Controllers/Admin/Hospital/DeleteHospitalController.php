<?php

namespace App\Http\Controllers\Admin\Hospital;

use App\Http\Controllers\Controller;
use App\Repositories\Admin\HospitalRepository;
use Illuminate\Http\JsonResponse;
use App\Models\Hospital as HospitalModel ;

class DeleteHospitalController extends Controller
{
    public function __construct(private HospitalRepository $hospitalRepository) {}

    public function __invoke(HospitalModel $hospital): JsonResponse
    {
        $data = $this->hospitalRepository->deleteHospital($hospital);

        return response()->json($data, $data['statusCode']);
    }
}
