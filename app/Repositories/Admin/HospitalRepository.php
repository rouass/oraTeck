<?php

namespace App\Repositories\Admin;

use App\Models\Hospital;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class HospitalRepository extends BaseRepository
{
    public function __construct(Hospital $hospital)
    {
        parent::__construct($hospital);
    }

    // public function getAllPaginated(array $filters, int $perPage)
    // {
    //     return $this->model
    //         ->when(isset($filters['name']), fn($query) => $query->where('name', 'like', '%' . $filters['name'] . '%'))
    //         ->when(isset($filters['address']), fn($query) => $query->where('address', 'like', '%' . $filters['address'] . '%'))
    //         ->when(isset($filters['email']), fn($query) => $query->where('email', $filters['email']))
    //         ->paginate($perPage);
    // }

    // public function find(int $id)
    // {
    //     return $this->model->findOrFail($id);
    // }

    // public function create(array $data)
    // {
    //     return $this->model->create($data);
    // }

    // public function update(int $id, array $data)
    // {
    //     $hospital = $this->find($id);
    //     $hospital->update($data);
    //     return $hospital;
    // }

    // public function delete(int $id)
    // {
    //     $hospital = $this->find($id);
    //     return $hospital->delete();
    // }
}