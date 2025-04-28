<?php

namespace App\Interfaces;

interface DepartmentRepositoryInterface
{
    public function getDepartmentById(int $id);
    public function getDepartmentPatients(int $departmentId);
}