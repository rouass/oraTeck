<?php

namespace App\Repositories\Admin;

use App\Models\UserInvitation;
use App\Models\User;
use App\Interfaces\Admin\UserInvitationRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class UserInvitationRepository implements UserInvitationRepositoryInterface
{
    protected $model;

    public function __construct(UserInvitation $model)
    {
        $this->model = $model;
    }

    public function listPendingInvitationsPaginated(?string $search, int $perPage, ?int $page, ?string $sortField, ?string $sortDirection): LengthAwarePaginator 
    {
        return $this->model->query()
            ->search($search)
            ->sort($sortField ?? config('constants.sort.default_field'), $sortDirection ?? config('constants.sort.default_direction'))
            ->paginate($perPage, ['*'], 'page', $page);
    }

    public function checkInvitation(string $email, string $token): UserInvitation
    {
        $invitation = UserInvitation::where('email', $email)
                                    ->where('token', $token)
                                    ->first();
        return $invitation;
    }

    public function acceptInvitation(string $email, string $token, string $password): void
    {
        $invitation = UserInvitation::where('email', $email)
                                     ->where('token', $token)
                                     ->first(); 
    
        if (!$invitation) {
            throw new \Exception(trans('messages.invitation_not_found'));
        }
    
        $user = User::where('email', $invitation->email)->firstOrFail();
        if (checkPasswordHash('', $user->password)) {
            throw new \Exception(trans('messages.invalid_activation'));
        }

        $user->update(['password' => makePasswordHash($password)]);
    
        $invitation->delete(); 
    }

    public function getInvitationByEmail(string $email): ?UserInvitation
    {
        return UserInvitation::where('email', $email)
                        ->whereIn('status', [
                            config('constants.invitation_status.expired'),
                            config('constants.invitation_status.pending')
                        ])
                        ->first();
    }

    public function resendInvitation(string $email): string
    {
        $invitation = UserInvitation::where('email', $email)
            ->where('status',config('constants.invitation_status.expired'),)
            ->firstOrFail();

        $newToken = generateRandom(config('constants.token_length'));
        $invitation->token = $newToken;
        $invitation->expires_at = now()->addHours(config('constants.expiration_invitation'))->timestamp;
        $invitation->status = config('constants.invitation_status.pending'); 
        $invitation->save();

        return $newToken;
    }
    public function deleteInvitation(int $id): bool
    {
        $invitation = $this->model->find($id);
        
        if (!$invitation) {
            return false;
        }
        
        return $invitation->delete();
    }
}