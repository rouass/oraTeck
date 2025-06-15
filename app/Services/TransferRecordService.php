<?php

// namespace App\Services;

// use App\Interfaces\TransferRecordRepositoryInterface;
// use App\Interfaces\PatientRepositoryInterface;
// use Illuminate\Database\Eloquent\Collection;
// use Illuminate\Support\Facades\DB;

// class TransferRecordService
// {
//     protected $transferRecordRepository;
//     protected $patientRepository;

//     public function __construct(TransferRecordRepositoryInterface $transferRecordRepository,PatientRepositoryInterface $patientRepository)
//     {
//         $this->transferRecordRepository = $transferRecordRepository;
//         $this->patientRepository = $patientRepository;
//     }

//     public function transferPatientRecords(int $patientId, int $hospitalId, string $accessKey,?int $departmentId): bool
//     {
//         try {
//             DB::beginTransaction();
            
//             $patient = $this->patientRepository->findById($patientId);
            
//             if (!$patient || $patient->access_key !== $accessKey) {
//                 throw new \Exception(trans('messages.Invalid_access_key'));
//             }
            
//             if (!$this->transferRecordRepository->validateRecordTransfer($patientId, $hospitalId)) {
//                 throw new \Exception(trans('messages.Invalid_hospital_ID'));
//             }
            
//             $result = $this->transferRecordRepository->transferRecords($patientId,$hospitalId,$departmentId);
            
//             DB::commit();
//             return $result;
//         } catch (\Exception $e) {
//             DB::rollBack();
//             throw $e;
//         }
//     }

//     public function getTransferHistory(int $patientId): Collection
//     {
//         return $this->transferRecordRepository->getTransferHistory($patientId);
//     }
// }