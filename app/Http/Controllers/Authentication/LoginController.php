<?php

namespace App\Http\Controllers\Authentication;

use App\Http\Controllers\Controller;
use App\Http\Requests\Authentication\LoginRequest;
use App\Services\Authentication\AuthenticationService;
use App\Classes\ApiResponseClass;
use App\Exceptions\InvalidCredentialsException;
use Symfony\Component\HttpFoundation\Response; 

/**
 * @OA\Post(
 *     path="/api/auth/login",
 *     summary="User login",
 *     description="Authenticate a user and return an access token.",
 *     tags={"Authentication"},
 *     @OA\RequestBody(
 *         required=true,
 *         @OA\JsonContent(
 *             required={"email", "password"},
 *             @OA\Property(property="email", type="string", example="user@example.com"),
 *             @OA\Property(property="password", type="string", example="password123")
 *         )
 *     ),
 *     @OA\Response(
 *         response=Response::HTTP_OK,
 *         description="login success",
 *         @OA\JsonContent(ref="/components/schemas/ApiResponse")
 *     ),
 *     @OA\Response(
 *         response=Response::HTTP_UNAUTHORIZED,
 *         description="invalid redentials",
 *         @OA\JsonContent(ref="/components/schemas/ApiResponse")
 *     ),
 *     @OA\Response(
 *         response=Response::HTTP_INTERNAL_SERVER_ERROR,
 *         description="error_occurred",
 *         @OA\JsonContent(ref="/components/schemas/ApiResponse")
 *     )
 * )
 * 
 * @OA\Schema(
 *     schema="ApiResponse",
 *     type="object",
 *     @OA\Property(property="success", type="boolean", example=true),
 *     @OA\Property(property="message", type="string", example="Login successful"),
 *     @OA\Property(
 *         property="data",
 *         type="object",
 *         @OA\Property(property="user_id", type="integer", example=1),
 *         @OA\Property(property="role", type="string", example="admin"),
 *         @OA\Property(property="token", type="string", example="ey.."),
 *         @OA\Property(property="refresh_token", type="string", example="e2..")
 *     )
 * )
 */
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
            return ApiResponseClass::rollback($ex, trans('messages.error_occurred'));
        }
    }
}
