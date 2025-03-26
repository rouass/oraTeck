<?php

namespace App\Http\Controllers\Admin\UserInvitation;

use App\Http\Requests\Admin\UserInvitation\ListPendingInvitationsRequest;
use App\Interfaces\Admin\UserInvitationRepositoryInterface;
use Illuminate\Http\JsonResponse;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;

class ListPendingInvitationsController
{
    public function __construct(private readonly UserInvitationRepositoryInterface $service)
    {
    }

    public function __invoke(ListPendingInvitationsRequest $request): JsonResponse
    {
        try {
            $filters = $this->extractFilters($request);

            $invitations = $this->service->listPendingInvitationsPaginated($filters['search'],$filters['per_page'],$filters['page'],$filters['sort_field'],$filters['sort_direction']);

            return ApiResponseClass::sendResponse($invitations, trans('messages.admin.invitations_list'), Response::HTTP_OK, true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }

    protected function extractFilters(ListPendingInvitationsRequest $request): array
    {
        return [
            'search'         => $request->input('search'),
            'per_page'       => $request->input('per_page', config('constants.per_page_default')),
            'page'           => $request->input('page', config('constants.page_default')),
            'sort_field'     => $request->input('sort_field',config('constants.hospital_sort_fields.0')),
            'sort_direction' => $request->input('sort_direction', config('constants.sort_directions.0')),
        ];
    }
}