<?php

namespace App\Services\Admin;

use App\Interfaces\Admin\UserInvitationRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\InvitationResendMail;

class UserInvitationService{
    protected $repository;

    public function __construct(UserInvitationRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function listPendingInvitations(?string $search,int $perPage,?int $page,?string $sortField,?string $sortDirection): LengthAwarePaginator {
        return $this->repository->listPendingInvitationsPaginated($search,$perPage,$page,$sortField,$sortDirection);
    }

    public function checkInvitation(string $email, string $token): array
    {
        $invitation = $this->repository->checkInvitation($email, $token);
    
        if (!$invitation) {
            return $this->invitationResponse(config('constants.invitation_status.invalid'));
        }

        if ($invitation->status !==config('constants.invitation_status.pending')) {
            return $this->invitationResponse(('constants.invitation_status.used'));
        }

        if ($invitation->expires_at <= now()->timestamp) {
            return $this->invitationResponse(config('constants.invitation_status.expired'));
        }

        return $this->invitationResponse(config('constants.invitation_status.valid'), $email);
    }
    
    private function invitationResponse(string $status, ?string $email = null): array
    {
        return [
            'status'  => config("constants.invitation_status.$status"),
            'message' => trans("messages.invitation.$status"),
            'email'   => $email
        ];
    }

    public function acceptInvitation(string $email, string $token, string $password): void
    {
        DB::beginTransaction();

        try {
            $this->repository->acceptInvitation($email, $token, $password);

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function resendInvitation(string $email): void
    {
        DB::beginTransaction();

        try {
            $invitation = $this->repository->getInvitationByEmail($email);
            
            if (!$invitation) {
                throw new ModelNotFoundException(trans('messages.invitation_not_found'));
            }

            if ($invitation->expires_at > now()->timestamp) {
                throw new \LogicException(trans('messages.invitation_still_valid'));
            }

            $newToken = $this->repository->resendInvitation($email);
            Mail::to($email)->send(new InvitationResendMail($newToken, $email));
            
            DB::commit();
            
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function deleteInvitation(int $id): void
    {
        DB::beginTransaction();
        
        try {
            $result = $this->repository->deleteInvitation($id);
            
            if (!$result) {
                throw new \Exception(trans('messages.invitation_not_found'));
            }
            
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}