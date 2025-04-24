<?php

namespace App\Interfaces;

interface DocumentRepositoryInterface
{
    public function store(array $data);
    public function getById(int $id);
    public function getByMedicalRecordId(int $medicalRecordId);
}