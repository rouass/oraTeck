<?php

namespace App\Services\Admin;

use App\Interfaces\Admin\AssistantRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\AssistantInvitationMail;

class AssistantService
{
    protected $repository;

    public function __construct(AssistantRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function create(array $data)
    {
        DB::beginTransaction();
        try {
            Log::info('AssistantService.create - Start creating assistant', ['data' => $data]);

            $assistant = $this->repository->create($data);
            Log::info('AssistantService.create - Assistant created successfully', [
                'assistant_id' => $assistant->id,
                'user_email' => $assistant->user->email
            ]);

            $token = Str::random(60);
            Log::info('AssistantService.create - Token generated', ['token' => $token]);

            DB::table('password_resets')->updateOrInsert(
                ['email' => $assistant->user->email],
                [
                    'token'      => Hash::make($token),
                    'created_at' => now(),
                ]
            );
            Log::info('AssistantService.create - Token stored in password_resets table', ['email' => $assistant->user->email]);

            Mail::to($assistant->user->email)->send(new AssistantInvitationMail($token, $assistant->user));
            Log::info('AssistantService.create - Invitation email sent', ['email' => $assistant->user->email]);

            DB::commit();
            Log::info('AssistantService.create - Transaction committed successfully');

            return $assistant;
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('AssistantService.create - Exception occurred', [
                'message' => $e->getMessage(),
                'trace'   => $e->getTraceAsString()
            ]);
            throw new \Exception(trans('messages.error_occurred'));
        }
    }
}