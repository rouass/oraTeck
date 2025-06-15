<?php

namespace App\Http\Controllers\Admin\UserInvitation;

use App\Http\Controllers\Controller;
use App\Services\Admin\UserInvitationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DeleteInvitationController extends Controller
{
    protected $service;

    public function __construct(UserInvitationService $service)
    {
        $this->service = $service;
    }

    public function __invoke(Request $request, $id): JsonResponse
    {
        try {
            $this->service->deleteInvitation($id);
            return response()->json(['success' => true],Response::HTTP_OK);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], Response::HTTP_BAD_REQUEST);
        }
    }
}