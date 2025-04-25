<?php

namespace App\Interfaces;

use Illuminate\Database\Eloquent\Collection;

interface TransferRecordRepositoryInterface
{
    public function transferRecords(int $patientId, int $hospitalId, ?int $departmentId): bool;
    public function getTransferHistory(int $patientId): Collection;
    public function validateRecordTransfer(int $patientId, int $hospitalId): bool;
}