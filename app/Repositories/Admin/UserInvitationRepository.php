<?php

namespace App\Repositories\Admin;

use App\Models\UserInvitation;
use App\Interfaces\Admin\UserInvitationRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;

class UserInvitationRepository implements UserInvitationRepositoryInterface
{
    protected $model;

    public function __construct(UserInvitation $model)
    {
        $this->model = $model;
    }

    public function listPendingInvitationsPaginated(?string $search,int $perPage,?int $page,?string $sortField,?string $sortDirection): LengthAwarePaginator {
        return $this->model->query()
            ->where('status', 'pending')
            ->search($search)
            ->sort($sortField, $sortDirection)
            ->paginate($perPage, ['*'], 'page', $page);
    }
}