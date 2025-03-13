<?php

namespace App\Repositories\Admin;

use App\Interfaces\Admin\AssistantRepositoryInterface;
use App\Models\User;
use App\Models\Assistant;

class AssistantRepository implements AssistantRepositoryInterface
{
    public function create(array $data)
    {
        $userData = [
            'first_name'    => $data['first_name'],
            'last_name'     => $data['last_name'],
            'email'         => $data['email'],
            'date_of_birth' => $data['date_of_birth'],
            'phone_number'  => $data['phone_number'],
            'role'          => 'assistant',
            'status'        => 'inactive',
            'password'      => '',
        ];

        $user = User::create($userData);

        $assistant = $user->assistant()->create([
            'department_id' => $data['department_id'],
        ]);

        $assistant->load('user');

        return $assistant;
    }
}