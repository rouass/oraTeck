<?php

namespace App\Interfaces\Admin;

use App\Models\Hospital;

interface HospitalRepositoryInterface 
{
    public function getAll();
    public function findById($id);
    public function create(array $data);
    public function update($id, array $data);
    public function delete($id);
}