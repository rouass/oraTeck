<?php

namespace App\Http\Controllers\Authentication;

use App\Http\Controllers\Controller;
use App\Services\Authentication\AuthenticationService;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use OpenApi\Attributes as OA;

#[OA\Post(
    path: '/api/auth/logout',
    summary: 'User logout',
    description: 'Logs out the authenticated user.',
    tags: ['Authentication'],
    security: [['BearerAuth' => []]] 
)]
#[OA\Response(
    response: Response::HTTP_OK,
    description: 'Logout successful',
    content: new OA\JsonContent(ref: '#/components/schemas/ApiResponse')
)]
#[OA\Response(
    response: Response::HTTP_UNAUTHORIZED,
    description: 'User not authenticated',
    content: new OA\JsonContent(ref: '#/components/schemas/ApiResponse')
)]
#[OA\Response(
    response: Response::HTTP_INTERNAL_SERVER_ERROR,
    description: 'Error occurred',
    content: new OA\JsonContent(ref: '#/components/schemas/ApiResponse')
)]
class LogoutController extends Controller
{
    public function __construct(private AuthenticationService $AuthenticationService) {}

    public function __invoke(): Response
    {
        try {
            $result = $this->AuthenticationService->logout();
            return ApiResponseClass::sendResponse(
                null,
                trans('messages.auth.logout_success'),
                Response::HTTP_OK,
                true
            );
        } catch (\Exception $ex) {
            return ApiResponseClass::throwError($ex);
        }
    }
}