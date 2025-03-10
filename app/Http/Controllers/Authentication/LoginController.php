<?php

namespace App\Http\Controllers\Authentication;

use App\Http\Controllers\Controller;
use App\Http\Requests\Authentication\LoginRequest;
use App\Services\Authentication\AuthenticationService;
use App\Classes\ApiResponseClass;
use App\Exceptions\InvalidCredentialsException;
use Symfony\Component\HttpFoundation\Response;
use OpenApi\Attributes as OA;

#[OA\Post(
    path: '/api/auth/login',
    summary: 'User login',
    description: 'Authenticate a user and return an access token.',
    tags: ['Authentication'],
)]
#[OA\RequestBody(
    required: true,
    content: new OA\JsonContent(
        required: ['email', 'password'],
        properties: [
            new OA\Property(property: 'email', type: 'string', example: 'user@example.com'),
            new OA\Property(property: 'password', type: 'string', example: 'password123'),
        ]
    )
)]
#[OA\Response(
    response: Response::HTTP_OK,
    description: 'Login success',
    content: new OA\JsonContent(ref: '#/components/schemas/ApiResponse')
)]
#[OA\Response(
    response: Response::HTTP_UNAUTHORIZED,
    description: 'Invalid credentials',
    content: new OA\JsonContent(ref: '#/components/schemas/ApiResponse')
)]
#[OA\Response(
    response: Response::HTTP_INTERNAL_SERVER_ERROR,
    description: 'Error occurred',
    content: new OA\JsonContent(ref: '#/components/schemas/ApiResponse')
)]
class LoginController extends Controller
{
    protected AuthenticationService $authService;

    public function __construct(AuthenticationService $authService)
    {
        $this->authService = $authService;
    }

    public function __invoke(LoginRequest $request)
    {
        try {
            $data = $this->authService->login($request->validated());
            return ApiResponseClass::sendResponse($data, trans('messages.auth.login_success'), Response::HTTP_OK, true);
        } catch (InvalidCredentialsException $ex) {
            return ApiResponseClass::sendResponse(null, trans('messages.invalid_credentials'), Response::HTTP_UNAUTHORIZED, false);
        } catch (\Exception $ex) {
            return ApiResponseClass::throwError($ex, trans('messages.error_occurred'));
        }
    }
}