<?php

namespace App\Interfaces\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

interface BlockRepositoryInterface
{
    public function createBlock(string $name, int $hospitalId);
    public function deleteBlock($id): bool;
    public function getAllPaginatedBlocks(string $search,int $per_page,int $page ,string $sort_field,string $sort_direction): LengthAwarePaginator;
    public function getBlockById($id): Model;
    public function updateBlock(int $id, string $name, int $hospitalId);
    public function getBlocksByHospitalId(int $hospitalId, ?string $search, int $per_page, int $page, string $sort_field, string $sort_direction): LengthAwarePaginator;
}
