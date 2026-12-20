<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Flash;
use App\Core\Session;
use App\Core\View;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

/**
 * Controller do Template de Login Administrativo (front-end pronto para integração).
 */
final class AuthController
{
    /**
     * GET /login
     */
    public function showLogin(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        return View::render($response, 'auth/login', [
            'pageTitle' => 'Acesso Administrativo — NexStore',
        ], 'auth');
    }

    /**
     * POST /login
     */
    public function login(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $data = (array) ($request->getParsedBody() ?? []);
        $email = trim((string) ($data['email'] ?? 'admin@nexstore.com.br'));

        // Front-end pronto: grava sessão demonstrativa e redireciona ao Painel Admin.
        // Opcional (bônus): validar credenciais em tabela users com password_verify().
        Session::set('auth_user', [
            'name' => 'Administrador NexStore',
            'email' => $email !== '' ? $email : 'admin@nexstore.com.br',
            'role' => 'Admin',
        ]);

        Flash::add('success', 'Sessão administrativa iniciada (modo template front-end).');
        return View::redirect($response, '/admin');
    }

    /**
     * POST /logout
     */
    public function logout(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        Session::remove('auth_user');
        Flash::add('info', 'Você saiu do painel administrativo.');
        return View::redirect($response, '/login');
    }
}
