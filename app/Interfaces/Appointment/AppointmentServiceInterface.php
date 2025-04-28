<?php

namespace App\Interfaces\Appointment;

interface AppointmentServiceInterface {
    public function getDepartmentAppointments(int $departmentId, array $filters = []);
    public function getAppointmentById(int $id, int $departmentId);
    public function createAppointment(int $patientId, int $doctorId, string $dateHour, string $reason, ?string $notes = null, ?string $status = 'scheduled', ?int $departmentId = null, ?int $assistantId = null);
    public function updateAppointment(int $id, int $departmentId, ?int $doctorId = null, ?string $dateHour = null, ?string $reason = null, ?string $notes = null, ?string $status = null);
    public function cancelAppointment(int $id, int $departmentId);
}