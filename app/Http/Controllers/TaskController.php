<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Services\Task\TaskService;

class TaskController extends Controller
{
    protected $taskService;

    public function __construct(TaskService $taskService)
    {
        $this->taskService = $taskService;
    }

    // Listar todas
    public function index()
    {
        return response()->json($this->taskService->getAllTasks());
    }

    // Criar
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nome'        => 'required|string|max:255',
            'description' => 'required|string',
            'status'      => 'boolean',
            'user_id'     => 'required|exists:users,id',
        ]);

        $task = $this->taskService->createTask($validated);

        return response()->json($task, 201);
    }

    // Mostrar por ID
    public function show($id)
    {
        return response()->json($this->taskService->getTaskById($id));
    }

    // Atualizar
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nome'        => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'status'      => 'sometimes|boolean',
            'user_id'     => 'sometimes|exists:users,id',
        ]);

        $task = $this->taskService->updateTask($id, $validated);

        return response()->json($task);
    }

    // Deletar
    public function destroy($id)
    {
        $this->taskService->deleteTask($id);

        return response()->json(['message' => 'Tarefa deletada com sucesso']);
    }
}
