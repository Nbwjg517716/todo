<?php

namespace App\Services;

use App\UserService\User;
use Illuminate\Support\Facades\Hash;

class UserService
{
    // Listar todos
    public function getAllUsers()
    {
        return User::all();
    }

    // Criar usuário
    public function createUser(array $data)
    {
        $data['password'] = Hash::make($data['password']);
        return User::create($data);
    }

    // Buscar por ID
    public function getUserById($id)
    {
        return User::findOrFail($id);
    }

    // Atualizar usuário
    public function updateUser($id, array $data)
    {
        $user = User::findOrFail($id);

        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        $user->update($data);
        return $user;
    }

    // Deletar usuário
    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
    }
}
