<?php

namespace App\Repositories;

interface TodoRepositoryInterface
{
    public function getAll();
    public function create(array $data);
    public function findById(int $id);
    public function update(int $id, array $data);
    public function delete(int $id);

     // Custom methods
    public function getActiveTodos();
    public function getTodosByDateRange($startDate, $endDate);
}
