<?php

namespace App\Repositories\Admin;

use App\Models\Hospital;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Interfaces\Admin\HospitalRepositoryInterface;
use Carbon\Carbon;

class HospitalRepository implements HospitalRepositoryInterface
{
    protected $model;
    protected $timestamp;

    public function __construct(Hospital $hospital)
    {
        $this->model = $hospital;
        $this->timestamp = Carbon::now()->timestamp;
    }

    public function getAll()
    {
        return $this->model->all();
    }

    public function getAllPaginated(int $perPage)
    {
        return Hospital::query()->paginate($perPage); 
    }

    public function findById($id): Model
    {
        return $this->model->findOrFail($id);
    }

    public function create(string $name, string $address, string $email): Model 
    {
        return $this->model->create([
            'name'       => $name,
            'address'    => $address,
            'email'      => $email,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
    }

    public function update(int $id, ?string $name, ?string $address, ?string $email)
    {
        $record = $this->findById($id);
    
        $updateData = array_filter([
            'name'    => $name,
            'address' => $address,
            'email'   => $email,
            'updated_at' => $this->timestamp,
        ], fn($value) => !is_null($value));
    
        if ($record) {
            $record->update($updateData);
        }
    
        return $record;
    }

    public function delete($id): bool
    {
        $record = $this->model->find($id);
        
        if (!$record) {
            throw new ModelNotFoundException(trans('messages.admin.hospital_not_found'));
        }
        
        return $record->delete();
    }
}
