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

    public function __construct(Hospital $hospital)
    {
        $this->model = $hospital;
    }
    

    public function getAllPaginated(array $filters,int $perPage, ?int $page, ?string $sortField,?string $sortDirection): LengthAwarePaginator 
    {
        $query = $this->model->query();
    
        $this->applyGlobalSearch($query, $filters);
        $this->applyFieldFilters($query, $filters);
        $this->applySorting($query, $sortField, $sortDirection);
    
        return $query->paginate( $perPage, $page );
    }  

    public function findById($id): Model
    {
        return $this->model->findOrFail($id);
    }

    public function create(string $name, string $address, string $email)
    {
        $hospital = new Hospital();
        return $hospital
            ->setName($name)
            ->setAddress($address)
            ->setEmail($email)
            ->save();
    }

    public function update(int $id, ?string $name, ?string $address, ?string $email)
    {
        $hospital = $this->findById($id);
        
        if ($name) $hospital->setName($name);
        if ($address) $hospital->setAddress($address);
        if ($email) $hospital->setEmail($email);
        
        $hospital->save();
        return $hospital;
    }

    public function delete($id): bool
    {
        $record = $this->model->find($id);
        
        if (!$record) {
            throw new ModelNotFoundException(trans('messages.admin.hospital_not_found'));
        }
        
        return $record->delete();
    }
    
    protected function applyGlobalSearch($query, array $filters): void {
        if (!empty($filters['search'])) {
            $searchTerm = $filters['search'];
            $query->where(function ($q) use ($searchTerm) {
                $q->where('name', 'like', "%{$searchTerm}%")
                  ->orWhere('address', 'like', "%{$searchTerm}%")
                  ->orWhere('email', 'like', "%{$searchTerm}%");
            });
        }
    }

    protected function applyFieldFilters($query, array $filters): void {
        if (!empty($filters['name'])) {
            $query->where('name', 'like', "%" . $filters['name'] . "%");
        }
        if (!empty($filters['address'])) {
            $query->where('address', 'like', "%" . $filters['address'] . "%");
        }
        if (!empty($filters['email'])) {
            $query->where('email', 'like', "%" . $filters['email'] . "%");
        }
    }

    protected function applySorting($query, ?string $sortField, ?string $sortDirection): void {
        $allowedSortFields = ['name', 'address', 'email', 'created_at', 'updated_at'];
        if ($sortField && in_array($sortField, $allowedSortFields)) {
            $sortDirection = strtolower($sortDirection) === 'desc' ? 'desc' : 'asc';
            $query->orderBy($sortField, $sortDirection);
        }
    }
}