<?php

namespace App\Interfaces\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

interface DepartmentRepositoryInterface
{
  public function createDepartment(string $name, int $block_id, int $numberOfBeds = 0, int $numberOfRooms = 0);
  public function updateDepartment($id, string $name, int $block_id, int $numberOfBeds = 0, int $numberOfRooms = 0): Model;
  public function deleteDepartment($id): bool;
  public function getAllDepartments(?string $search, int $per_page, int $page, string $sort_field, string $sort_direction): LengthAwarePaginator;
  public function getDepartmentById($id): Model;
  public function getDepartmentDetails(int $id): Model;
  public function getDepartmentsByBlockId(int $blockId, ?string $search, int $perPage, int $page, string $sortField, string $sortDirection): LengthAwarePaginator;
}