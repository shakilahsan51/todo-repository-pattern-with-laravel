<?php

namespace App\Services;

use App\Repositories\TodoRepositoryInterface;

class TodoService
{
    protected $todoRepo;

    public function __construct(TodoRepositoryInterface $todoRepo)
    {
        $this->todoRepo = $todoRepo;
    }

    public function getAllTodos()
    {
        return $this->todoRepo->getAll();
    }

    public function createTodo(array $data)
    {

        if (isset($data['image'])) {
            $data['image_url'] = $data['image']->store('todos', 'public');
        }

        return $this->todoRepo->create($data);
    }

    public function updateTodo(int $id, array $data)
    {
        if (isset($data['image'])) {
            $data['image'] = $data['image']->store('todos', 'public');
        }

        return $this->todoRepo->update($id, $data);
    }

    public function deleteTodo(int $id)
    {
        return $this->todoRepo->delete($id);
    }
}
