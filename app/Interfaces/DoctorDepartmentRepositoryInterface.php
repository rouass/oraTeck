<?php

namespace App\Interfaces;

use Illuminate\Pagination\LengthAwarePaginator;

interface DoctorDepartmentRepositoryInterface {
    public function assignDepartment(string $doctorId, string $departmentId, bool $isActive, array $workingDays = []): array;
    public function getDoctorDepartments(string $doctorId, ?string $search, int $perPage, int $page, string $sortField, string $sortDirection, ?bool $isActive): LengthAwarePaginator;
    public function getDepartmentDoctors(string $departmentId, ?string $search, int $perPage, int $page, string $sortField, string $sortDirection, ?bool $isActive): LengthAwarePaginator;
    public function removeDoctorFromDepartment(string $doctorId, string $departmentId): bool;
    public function restoreDoctorToDepartment(string $doctorId, string $departmentId): bool;
    public function updateDepartmentStatus(string $doctorId, string $departmentId, bool $isActive): bool;
    public function updateDoctorWorkingDays(string $doctorId, string $departmentId, array $workingDays): bool;
    public function findScheduleConflicts(string $doctorId, string $departmentId, array $workingDays): array;
    public function getDoctorSchedule(string $doctorId): array;
}