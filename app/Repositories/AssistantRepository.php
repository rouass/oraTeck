<?php

namespace App\Repositories;

use App\Interfaces\AssistantRepositoryInterface;
use App\Models\Assistant;
use App\Traits\UserInvitationTrait;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class AssistantRepository implements AssistantRepositoryInterface
{
    use UserInvitationTrait;

    public function createInvitation(string $email, string $token, int $expirationHours): void
    {
        $this->createUserInvitation($email, $token, $expirationHours, config('constants.roles.assistant'));
    }

    public function createAssistant(
        string $firstName,
        string $lastName,
        string $email,
        string $dateOfBirth,
        string $phoneNumber,
        int $departmentId,
        UploadedFile $cinDocument,
        UploadedFile $contractDocument,
        int $contractType
    ): Assistant {
        return DB::transaction(function () use (
            $firstName, $lastName, $email, $dateOfBirth, $phoneNumber,
            $departmentId, $cinDocument, $contractDocument, $contractType
        ) {
            $user = $this->createUser(
                $firstName,
                $lastName,
                $email,
                $dateOfBirth,
                $phoneNumber,
                config('constants.roles.assistant'),
                $cinDocument,
                $contractDocument,
                $contractType
            );

            $assistant = new Assistant([
                'department_id' => $departmentId,
                'status' => 'pending'
            ]);

            $assistant->user()->associate($user);
            $assistant->save();
            $assistant->load('user', 'department');

            return $assistant;
        });
    }

    public function getPaginated(int $perPage = 15,?string $search = null,?int $departmentId = null,string $sortField = 'created_at',string $sortDirection = 'desc'): LengthAwarePaginator {
        return Assistant::with(['user', 'department'])
            ->search($search)
            ->orderBy($sortField, $sortDirection)
            ->paginate($perPage);
    }

    public function getAll(): Collection
    {
        return Assistant::with(['user', 'department'])->get();
    }

    public function findById(int $id): ?Assistant
    {
        return Assistant::with(['user', 'department'])->find($id);
    }

    public function findByUserId(int $userId): ?Assistant
    {
        return Assistant::with(['user', 'department'])
            ->byUser($userId)
            ->first();
    }

    public function create(array $data): Assistant
    {
        return Assistant::create($data);
    }

    public function update(int $id, array $data): bool
    {
        return Assistant::where('id', $id)->update($data);
    }

    public function updateWithUser(int $id, array $data): Assistant
    {
        return DB::transaction(function () use ($id, $data) {
            $assistant = $this->findById($id);

            if (!$assistant) {
                throw new ModelNotFoundException('Assistant not found');
            }

            if (!empty($data['user_data']) || !empty($data['files'])) {
                $this->updateUserData($assistant->user, $data['user_data'] ?? [], $data['files'] ?? []);
            }

            if (!empty($data['assistant_data'])) {
                $assistant->update($data['assistant_data']);
            }

            return $assistant->fresh(['user', 'department']);
        });
    }

    public function delete(int $id): bool
    {
        return Assistant::where('id', $id)->delete();
    }

    public function getCount(): int
    {
        return Assistant::count();
    }

    private function updateUserData($user, array $userData, array $files): void
    {
        if (!empty($files)) {
            foreach ($files as $fieldName => $file) {
                if ($file instanceof UploadedFile) {
                    $oldFileField = $fieldName;
                    if ($user->{$oldFileField} && Storage::disk('public')->exists($user->{$oldFileField})) {
                        Storage::disk('public')->delete($user->{$oldFileField});
                    }

                    $fileName = $this->k($file, $user->id);
                    $filePath = $file->storeAs('documents', $fileName, 'public');
                    $userData[$fieldName] = $filePath;
                }
            }
        }

        if (!empty($userData)) {
            $user->update($userData);
        }
    }

    private function generateFileName(UploadedFile $file, int $userId): string
    {
        $timestamp = now()->format('YmdHis');
        $extension = $file->getClientOriginalExtension();
        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        
        return "{$userId}_{$timestamp}_{$originalName}.{$extension}";
    }
}