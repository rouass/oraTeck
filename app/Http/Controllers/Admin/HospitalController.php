<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreHospitalRequest;
use App\Repositories\Admin\HospitalRepository;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class HospitalController extends Controller
{
    public function __construct(private HospitalRepository $hospitalRepository) {}

    public function store(StoreHospitalRequest $request): JsonResponse
    {
        $data = $this->hospitalRepository->createHospital($request->validated());

        return response()->json($data, $data['statusCode']);
    }

    public function destroy(Hospital $hospital): JsonResponse
    {
        $data = $this->hospitalRepository->deleteHospital($hospital);

        return response()->json($data, $data['statusCode']);
    }
}