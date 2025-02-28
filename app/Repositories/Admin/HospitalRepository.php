<?php

namespace App\Repositories\Admin;

use App\Models\Hospital;
use Symfony\Component\HttpFoundation\Response;

class HospitalRepository
{
    public function createHospital(array $data): array
    {
        try {
            $hospital = Hospital::create($data);
    
            return [
                'success' => true,
                'statusCode' => Response::HTTP_CREATED,
                'message' => trans('messages.hospital_created'),
                'data' => $hospital,
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'statusCode' => Response::HTTP_INTERNAL_SERVER_ERROR,
                'message' => trans('messages.server_error'),
                'error' => $e->getMessage(),
            ];
        }
    }
    
    public function deleteHospital(Hospital $hospital): array
    {
        try {
            $hospital->delete();
    
            return [
                'success' => true,
                'statusCode' => Response::HTTP_OK,
                'message' => trans('messages.hospital_deleted'),
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'statusCode' => Response::HTTP_INTERNAL_SERVER_ERROR,
                'message' => trans('messages.server_error'),
                'error' => $e->getMessage(),
            ];
        }
    }
}