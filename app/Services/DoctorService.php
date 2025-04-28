<?php

namespace App\Services;

use App\Interfaces\DoctorRepositoryInterface;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\UserInvitationMail;
use Illuminate\Pagination\LengthAwarePaginator;

class DoctorService
{
    public function __construct(private DoctorRepositoryInterface $repository) {}
    public function createDoctor(string $firstName, string $lastName, string $email, string $dateOfBirth, string $phoneNumber, string $speciality, UploadedFile $cinDocument, UploadedFile $contractDocument, int $contractType)
    {  
        DB::beginTransaction();
        try {
            $doctor = $this->repository->createDoctor($firstName,$lastName,$email,$dateOfBirth,$phoneNumber,$speciality,$cinDocument,$contractDocument,$contractType  );

            $token = generateRandom(config('constants.token_length'));
            $this->repository->createInvitation($doctor->user->email,$token,config('constants.expiration_invitation'));

            Mail::to($doctor->user->email)
                ->send(new UserInvitationMail(
                    user: $doctor->user,
                    token: $token,
                    role: config('constants.roles.doctor'),
                    acceptRouteName: 'doctor.invite.accept'
                ));

            DB::commit();
            return $doctor;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
    
    public function getAllDoctors(?string $search, int $per_page, int $page, string $sort_field, string $sort_direction): LengthAwarePaginator
    {
        return $this->repository->getAllPaginatedDoctors($search, $per_page, $page, $sort_field, $sort_direction);
    }
}