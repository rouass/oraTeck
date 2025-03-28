<?php

namespace App\Interfaces;

use Illuminate\Pagination\LengthAwarePaginator;

interface DoctorDepartmentRepositoryInterface
{
    public function assignDepartment(string $doctorId, string $departmentId, bool $isActive): array;
    public function getDoctorDepartments(string $doctorId,?string $search,int $perPage,int $page,string $sortField,string $sortDirection,?bool $isActive): LengthAwarePaginator;
    public function getDepartmentDoctors(string $departmentId,?string $search,int $perPage,int $page,string $sortField,string $sortDirection,?bool $isActive): LengthAwarePaginator;    
    public function removeDoctorFromDepartment(string $doctorId, string $departmentId): bool;
    public function restoreDoctorToDepartment(string $doctorId, string $departmentId): bool;    
}