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
}