<?php

namespace App\Interfaces\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

interface BlockRepositoryInterface
{
    public function createBlock(string $name, int $hospitalId): Model;
    public function deleteBlock($id): bool;
    public function getAllBlocks(array $filters, int $perPage): LengthAwarePaginator;
    public function getBlockById($id): Model;
    public function updateBlock(int $id, string $name, int $hospitalId): Model;
}
