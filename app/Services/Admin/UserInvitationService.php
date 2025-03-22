<?php

namespace App\Services\Admin;

use App\Interfaces\Admin\UserInvitationRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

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
        ];
    }
}