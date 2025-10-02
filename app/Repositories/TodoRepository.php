<?php

namespace App\Repositories;

use App\Models\Todo;

class TodoRepository extends BaseRepository implements TodoRepositoryInterface
{
    public function __construct(Todo $model)
    {
        parent::__construct($model);
    }

    
    // Custom queries specific to Todo
    public function getActiveTodos()
    {
        return $this->model->where('status', 'active')->latest()->get();
    }

    public function getTodosByDateRange($startDate, $endDate)
    {
        return $this->model
            ->whereBetween('datetime', [$startDate, $endDate])
            ->get();
    }
}
