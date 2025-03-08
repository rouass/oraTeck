<?php

namespace App\Repositories\Admin;

use App\Models\Block;
use App\Repositories\BaseRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class BlockRepository extends BaseRepository
{
    public function __construct(Block $block)
    {
        parent::__construct($block);
    }
}