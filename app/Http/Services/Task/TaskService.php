<?php

namespace App\Services;

use App\Models\Task;

class TaskService
{
    // Listar todas
    public function getAllTasks()
    {
        return Task::with('user')->get();
    }

    // Criar
    public function createTask(array $data)
    {
        return Task::create($data);
    }

    // Buscar por ID
    public function getTaskById($id)
    {
    
        return Task::with('user')->findOrFail($id);
    }

    // Atualizar
    public function updateTask($id, array $data)
    {
        $task = Task::findOrFail($id);
        $task->update($data);
        return $task;
    }

    // Deletar
    public function deleteTask($id)
    {
        $task = Task::findOrFail($id);
        $task->delete();
    }
}
