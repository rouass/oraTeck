<?php

namespace App\Interfaces\Appointment;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface AppointmentRepositoryInterface
{
    public function getDepartmentAppointments(int $departmentId, array $filters = []);
    
    public function getAppointmentById(int $id);
    
    public function createAppointment(array $appointmentData);
    
    public function updateAppointment(int $id, array $appointmentData);
    
    public function deleteAppointment(int $id);
    
    public function checkDoctorBelongsToDepartment(int $doctorId, int $departmentId): bool;
    
    public function checkPatientBelongsToDepartment(int $patientId, int $departmentId): bool;
    
    public function checkAppointmentBelongsToDepartment(int $appointmentId, int $departmentId): bool;
    
    public function getDoctorAppointments(
        int $doctorId,
        ?string $dateStart = null,
        ?string $dateEnd = null,
        ?string $status = null,
        ?string $search = null,
        int $perPage = 10,
        int $page = 1
    ): LengthAwarePaginator;
    
    public function getDoctorAvailableSlots(int $doctorId, string $date, int $departmentId): Collection;
    
    public function getPatientAppointments(
        int $patientId, 
        ?string $dateStart = null, 
        ?string $dateEnd = null, 
        ?string $status = null, 
        int $perPage = 10, 
        int $page = 1
    ): LengthAwarePaginator;
}