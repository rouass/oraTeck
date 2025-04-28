<?php
 namespace App\Repositories;

use App\Interfaces\DoctorRepositoryInterface;
use App\Models\Doctor;
use App\Traits\UserInvitationTrait;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;

class DoctorRepository implements DoctorRepositoryInterface {
    use UserInvitationTrait;
    protected $model;
    
    public function __construct(Doctor $model)
    {
        $this->model = $model;
    }
    
    public function createDoctor(string $firstName,string $lastName,string $email,string $dateOfBirth,string $phoneNumber,string $speciality,UploadedFile $cinDocument,UploadedFile $contractDocument,int $contractType): Doctor
    {
        $user = $this->createUser($firstName,$lastName,$email,$dateOfBirth,$phoneNumber,config('constants.roles.doctor'),$cinDocument,$contractDocument,$contractType);
            
        $doctor = new Doctor(['speciality' => $speciality]);
        $doctor->user()->associate($user);
        $doctor->save();
            
        $doctor->load('user');
            
        return $doctor;
    }
    
    public function createInvitation(string $email, string $token, int $expirationHours): void
    {
        $this->createUserInvitation($email, $token, $expirationHours, config('constants.roles.doctor'));
    }
    
    public function getAllPaginatedDoctors(?string $search, int $per_page, int $page, string $sort_field, string $sort_direction): LengthAwarePaginator
    {
        return $this->model->query()
            ->with('user:id,first_name,last_name,email')
            ->search($search)
            ->sort($sort_field, $sort_direction)
            ->paginate($per_page, ['*'], 'page', $page);
    }
    
    public function findById(string $id): ?Doctor
    {
        $doctor = $this->model->find($id);
        return $doctor;
    }
}