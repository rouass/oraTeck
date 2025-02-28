<?php

namespace App\Http\Controllers\Admin\Hospital;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AddHospitalRequest;
use App\Repositories\Admin\HospitalRepository;
use Illuminate\Http\JsonResponse;

class AddHospitalController extends Controller
{
    public function __construct(private HospitalRepository $hospitalRepository) {}

    public function __invoke(AddHospitalRequest $request): JsonResponse
    {
        $data = $this->hospitalRepository->createHospital($request->validated());

        return response()->json($data, $data['statusCode']);
    }
}
