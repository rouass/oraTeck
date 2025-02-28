<?php

namespace App\Http\Controllers\Admin\Block;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AddBlockRequest;
use App\Repositories\Admin\BlockRepository;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class AddBlockController extends Controller
{
    public function __construct(private BlockRepository $blockRepository) {}

    public function __invoke(AddBlockRequest $request): JsonResponse
    {
        $data = $this->blockRepository->createBlock($request->validated());

        return response()->json($data, $data['statusCode']);
    }
}