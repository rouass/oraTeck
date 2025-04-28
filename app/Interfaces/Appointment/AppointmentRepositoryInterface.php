<?php

namespace App\Interfaces\Appointment;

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
}