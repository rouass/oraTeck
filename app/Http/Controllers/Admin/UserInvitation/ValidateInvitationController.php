<?php

namespace App\Http\Controllers\Admin\UserInvitation;

use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Requests\Admin\UserInvitation\ValidateInvitationRequest;
use App\Interfaces\Admin\UserInvitationRepositoryInterface;

class ValidateInvitationController 
{
    public function __construct(private readonly UserInvitationRepositoryInterface $UserInvitation)
    {}

    public function __invoke(ValidateInvitationRequest $request)
    {
        $data = $this->extractRequestData($request);

        $result = $this->UserInvitation->checkInvitation($data['email'], $data['token']);

        $statusCode = getStatusCode($result['status'], 'constants.invitation_status');

        return ApiResponseClass::sendResponse($result['status'],$result['message'],$statusCode,$result['status'] === config('constants.invitation_status.valid'));
    }

    private function extractRequestData(ValidateInvitationRequest $request): array
    {
        return [
            'email' => $request->input('email'),
            'token' => $request->input('token'),
        ];
    }

}