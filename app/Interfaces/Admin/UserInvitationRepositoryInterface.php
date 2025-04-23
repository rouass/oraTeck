<?php

namespace App\Interfaces\Admin;

use Illuminate\Pagination\LengthAwarePaginator;
use App\Models\UserInvitation;

interface UserInvitationRepositoryInterface
{
    public function listPendingInvitationsPaginated(string $search,int $perPage,int $page,string $sortField,string $sortDirection): LengthAwarePaginator;
    public function checkInvitation(string $email, string $token): UserInvitation ;
    public function acceptInvitation(string $email, string $token, string $password): void;
    public function resendInvitation(string $email): string;
    public function deleteInvitation(int $id): bool;
}