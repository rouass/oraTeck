<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Block;
use App\Repositories\Admin\BlockRepository;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class DeleteBlockController extends Controller
{
    public function __construct(private BlockRepository $blockRepository) {}

    public function __invoke(Block $block): JsonResponse
    {
        $data = $this->blockRepository->deleteBlock($block);

        return response()->json($data, $data['statusCode']);
    }
}