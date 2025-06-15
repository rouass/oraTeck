<?php

namespace App\Interfaces\Appointment;

use Illuminate\Support\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface AppointmentServiceInterface {
    public function getAppointmentById(int $id, int $departmentId);
    public function createAppointment(int $patientId, int $doctorId, string $dateHour, string $reason, ?string $notes = null, ?string $status = null, ?int $departmentId = null, ?int $assistantId = null);
    public function getDoctorAppointments(int $doctorId, ?string $dateStart , ?string $dateEnd , ?string $status, ?string $search, int $perPage = 10, int $page = 1): LengthAwarePaginator;
    public function getDoctorAvailableSlots(int $doctorId, string $date, int $departmentId): Collection;
    public function getPatientAppointments(int $patientId, ?string $dateStart, ?string $dateEnd, ?string $status = null, int $perPage = 10, int $page = 1): LengthAwarePaginator;
}
