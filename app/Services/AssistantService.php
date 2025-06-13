<?php

namespace App\Services;

use App\Interfaces\AssistantRepositoryInterface;
use App\Models\Assistant;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\UserInvitationMail;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AssistantService
{
    public function __construct(
        private readonly AssistantRepositoryInterface $assistantRepository
    ) {}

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
        DB::beginTransaction();
        try {
            $assistant = $this->assistantRepository->createAssistant(
                $firstName,
                $lastName,
                $email,
                $dateOfBirth,
                $phoneNumber,
                $departmentId,
                $cinDocument,
                $contractDocument,
                $contractType
            );

            $token = generateRandom(config('constants.token_length'));

            $this->assistantRepository->createInvitation(
                $assistant->user->email, 
                $token, 
                config('constants.expiration_invitation')
            );
            Mail::to($assistant->user->email)
                ->send(new UserInvitationMail(
                    user: $assistant->user,
                    token: $token,
                    role: config('constants.roles.assistant'),
                    acceptRouteName: 'assistant.invite.accept'
                ));

            DB::commit();
            return $assistant;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function createInvitation(string $email, string $token, int $expirationHours): void
    {
        $this->assistantRepository->createInvitation($email, $token, $expirationHours);
    }

    public function updateAssistant(int $id, array $data): Assistant
    {
        return DB::transaction(function () use ($id, $data) {
            $assistant = $this->findAssistantById($id);
            
            if (!$assistant) {
                throw new ModelNotFoundException('Assistant not found');
            }

            return $this->assistantRepository->updateWithUser($id, $data);
        });
    }

    public function getPaginatedAssistants(array $filters): LengthAwarePaginator
    {
        $perPage = max(1, min(100, (int)($filters['per_page'] ?? config('constants.per_page_default'))));
        
        return $this->assistantRepository->getPaginated(
            $perPage,
            $filters['search'] ?? null,
            $filters['department_id'] ?? null,
            $filters['sort_field'] ?? 'created_at',
            $filters['sort_direction'] ?? 'desc'
        );
    }

    public function findAssistantById(int $id): ?Assistant
    {
        return $this->assistantRepository->findById($id);
    }

    public function deleteAssistant(int $id): bool
    {
        $assistant = $this->findAssistantById($id);
        
        if (!$assistant) {
            throw new ModelNotFoundException('Assistant not found');
        }

        return $this->assistantRepository->delete($id);
    }

    public function getAssistantDocuments(int $id): array
    {
        $assistant = $this->findAssistantById($id);
        
        if (!$assistant) {
            throw new ModelNotFoundException('Assistant not found');
        }

        return [
            'assistant_id' => $assistant->id,
            'user_name' => $assistant->user->getFullName(),
            'documents' => [
                'cin_document' => [
                    'original_name' => $assistant->user->cin_document,
                    'url' => $assistant->user->cin_document_url,
                    'exists' => !empty($assistant->user->cin_document)
                ],
                'contract_document' => [
                    'original_name' => $assistant->user->contract_document,
                    'url' => $assistant->user->contract_document_url,
                    'contract_type' => $assistant->user->contract_type,
                    'exists' => !empty($assistant->user->contract_document)
                ]
            ]
        ];
    }

    public function generateDocumentDownload(int $assistantId, string $documentType): array
    {
        $this->validateDocumentType($documentType);
        
        $assistant = $this->findAssistantById($assistantId);
        
        if (!$assistant) {
            throw new ModelNotFoundException('Assistant not found');
        }

        return $this->getDocumentDownloadData($assistant, $documentType);
    }

    public function formatAssistantForResponse(Assistant $assistant): array
    {
        return [
            'id' => $assistant->id,
            'user' => [
                'id' => $assistant->user->id,
                'first_name' => $assistant->user->first_name,
                'last_name' => $assistant->user->last_name,
                'full_name' => $assistant->user->getFullName(),
                'email' => $assistant->user->email,
                'phone_number' => $assistant->user->phone_number,
                'date_of_birth' => $assistant->user->date_of_birth,
                'documents' => [
                    'cin_document' => $assistant->user->cin_document,
                    'cin_document_url' => $assistant->user->cin_document_url,
                    'contract_document' => $assistant->user->contract_document,
                    'contract_document_url' => $assistant->user->contract_document_url,
                    'contract_type' => $assistant->user->contract_type,
                ]
            ],
            'department' => [
                'id' => $assistant->department->id,
                'name' => $assistant->department->name,
            ],
            'status' => $assistant->status,
            'created_at' => $assistant->created_at,
            'updated_at' => $assistant->updated_at,
        ];
    }

    private function sendInvitationEmail(Assistant $assistant): void
    {
        $token = generateRandom(config('constants.token_length'));
        
        $this->assistantRepository->createInvitation(
            $assistant->user->email, 
            $token, 
            config('constants.expiration_invitation')
        );

        Mail::to($assistant->user->email)->send(
            new UserInvitationMail(
                user: $assistant->user,
                token: $token,
                role: config('constants.roles.assistant'),
                acceptRouteName: 'assistant.invite.accept'
            )
        );
    }

    private function validateDocumentType(string $documentType): void
    {
        if (!in_array($documentType, ['cin', 'contract'])) {
            throw new \InvalidArgumentException('Invalid document type');
        }
    }

    private function getDocumentDownloadData(Assistant $assistant, string $documentType): array
    {
        $storedPath = $documentType === 'cin' 
            ? $assistant->user->cin_document 
            : $assistant->user->contract_document;

        if (!$storedPath || !Storage::disk('public')->exists($storedPath)) {
            throw new \InvalidArgumentException('Document not found');
        }

        $publicUrl = Storage::disk('public')->url($storedPath);
        $downloadName = $this->extractOriginalFilename(basename($storedPath));

        return [
            'url' => $publicUrl,
            'filename' => $downloadName,
            'document_type' => $documentType
        ];
    }

    private function extractOriginalFilename(string $filename): string
    {
        if (Str::contains($filename, '_')) {
            $parts = explode('_', $filename, 3);
            if (count($parts) === 3) {
                return $parts[2];
            }
        }
        return $filename;
    }
}