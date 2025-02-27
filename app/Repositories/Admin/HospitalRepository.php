<?php

namespace App\Repositories\Admin;

use App\Models\Hospital;
use Symfony\Component\HttpFoundation\Response;

class HospitalRepository
{
    public function createHospital(array $data): array
    {
        $hospital = Hospital::create($data);

        return [
            'success' => true,
            'statusCode' => Response::HTTP_CREATED,
            'message' => trans('messages.hospital_created'),
            'data' => $hospital,
        ];
    }

    public function deleteHospital(Hospital $hospital): array
    {
        $hospital->delete();

        return [
            'success' => true,
            'statusCode' => Response::HTTP_OK,
            'message' => trans('messages.hospital_deleted'),
        ];
    }
}