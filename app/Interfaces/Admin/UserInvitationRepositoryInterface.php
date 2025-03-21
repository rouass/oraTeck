<?php

namespace App\Interfaces\Admin;

use Illuminate\Pagination\LengthAwarePaginator;

interface UserInvitationRepositoryInterface
{
    public function listPendingInvitationsPaginated(string $search,int $perPage,int $page,string $sortField,string $sortDirection): LengthAwarePaginator;
}