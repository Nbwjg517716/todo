<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    //list of users 
    public function index()
    {
        return response()->json($this->userService->getAllUsers());
    }

    // Criar usuário
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'telephone' => 'required|string|max:20|unique:users,telephone',
            'email'     => 'required|string|email|max:255|unique:users,email',
            'password'  => 'required|string|min:6',
        ]);

        $user = $this->userService->createUser($validated);

        return response()->json($user, 201);
    }

    // Mostrar usuário por id
    public function show($id)
    {
        return response()->json($this->userService->getUserById($id));
    }

    // Atualizar usuário
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name'      => 'sometimes|string|max:255',
            'telephone' => 'sometimes|string|max:20|unique:users,telephone,' . $id,
            'email'     => 'sometimes|string|email|max:255|unique:users,email,' . $id,
            'password'  => 'sometimes|string|min:6',
        ]);

        $user = $this->userService->updateUser($id, $validated);

        return response()->json($user);
    }

    // Deletar usuário
    public function destroy($id)
    {
        $this->userService->deleteUser($id);

        return response()->json(['message' => 'Usuário deletado com sucesso']);
    }
}