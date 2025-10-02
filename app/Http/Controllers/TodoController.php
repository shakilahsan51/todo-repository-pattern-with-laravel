<?php

namespace App\Http\Controllers;

use App\Http\Requests\TodoRequest;
use App\Services\TodoService;

class TodoController extends Controller
{
    protected $todoService;

    public function __construct(TodoService $todoService)
    {
        $this->todoService = $todoService;
    }

    public function index()
    {
        $todos = $this->todoService->getAllTodos();
        return view('welcome', compact('todos'));
    }

    public function store(TodoRequest $request)
    {
        // dd($request->all());
        $this->todoService->createTodo($request->validated());
        return redirect()->back()->with('success', 'Todo created successfully!');
    }

    public function update(TodoRequest $request, $id)
    {
        $this->todoService->updateTodo($id, $request->validated());
        return redirect()->back()->with('success', 'Todo updated successfully!');
    }

    public function destroy($id)
    {
        $this->todoService->deleteTodo($id);
        return redirect()->back()->with('success', 'Todo deleted successfully!');
    }
}
