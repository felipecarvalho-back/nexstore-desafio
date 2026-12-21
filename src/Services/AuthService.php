<?php

namespace Src\Services;

use Exception;
use Src\Repositories\UserRepository;

class AuthService
{
    public function autenticar(string $email, string $password): array
    {
        $userRepository = new UserRepository();
        $usuario = $userRepository->findByEmail($email);

        if (empty($usuario) || !password_verify($password, $usuario['password_hash'])) {
            throw new Exception('Senha ou e-mail incorretos.');
        }

        if (empty($usuario['active'])) {
            throw new Exception('Usuário inativo.');
        }

        unset($usuario['password_hash']); // evita guardar o hash na sessão
        return $usuario;
    }
}
