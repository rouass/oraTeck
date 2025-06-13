<?php

namespace App\Interfaces\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

interface BlockRepositoryInterface
{
    public function createBlock(string $name, int $hospitalId, ?int $floor_number = null, ?int $capacity = null): Model;
    public function deleteBlock($id): bool;
    public function getAllPaginatedBlocks(?string $search, int $per_page, int $page, string $sort_field, string $sort_direction): LengthAwarePaginator;
    public function getBlockById($id): Model;
    public function updateBlock(int $id, string $name, ?int $floor_number = null, ?int $capacity = null): Model;
    public function getBlocksByHospitalId(int $hospitalId, ?string $search, int $per_page, int $page, string $sort_field, string $sort_direction): LengthAwarePaginator;
}