<?php

declare(strict_types=1);

namespace Src\Controllers;

use Exception;
use Src\Core\Flash;
use Src\Core\Session;
use Src\Core\View;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Src\Repositories\UserRepository;
use Src\Services\AuthService;

/**
 * Controller de Autenticação (Login e Cadastro unificados).
 * O backend identifica o perfil do usuário (admin ou customer) e redireciona para /admin ou /.
 */
final class AuthController
{
    /**
     * GET /login
     */
    public function showLogin(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $query = $request->getQueryParams();
        $tab = ($query['aba'] ?? '') === 'cadastro' ? 'register' : 'login';

        return View::render($response, 'auth/login', [
            'pageTitle' => 'Entrar ou Criar Conta — NexStore',
            'initialTab' => $tab,
        ], 'auth');
    }

    /**
     * GET /cadastro
     */
    public function showRegister(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        return View::render($response, 'auth/login', [
            'pageTitle' => 'Criar Conta — NexStore',
            'initialTab' => 'register',
        ], 'auth');
    }

    /**
     * POST /login
     *
     * @todo Validar email e password no banco (password_verify), verificar a coluna role ('admin' | 'customer')
     *       e redirecionar admin -> /admin e customer -> /.
     */
    public function login(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $data = (array) ($request->getParsedBody() ?? []);
        $email = trim((string) ($data['email'] ?? ''));
        $password = (string) ($data['password'] ?? '');

        try {
            $authService = new AuthService();
            $user = $authService->autenticar($email, $password);

            Session::set('auth_user', $user);
            Flash::add('success', "Bem-vindo(a), {$user['name']}!");

            $destino = ($user['role'] ?? 'customer') === 'admin' ? '/admin' : '/';
            return View::redirect($response, $destino);
        } catch (Exception $erro) {
            Flash::add('error', $erro->getMessage());
            return View::redirect($response, '/login');
        }
    }

    /**
     * POST /cadastro
     *
     * @todo Validar campos (name, email único, password === password_confirmation),
     *       salvar novo cliente com password_hash() e iniciar sessão.
     */
    public function register(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        $data = (array) ($request->getParsedBody() ?? []);
        $name = trim((string) ($data['name'] ?? ''));

        Flash::add('warning', "TODO AuthController::register(): cadastrar usuário '{$name}' no banco e redirecionar para a loja.");
        return View::redirect($response, '/cadastro');
    }

    /**
     * POST /logout
     */
    public function logout(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        Session::remove('auth_user');
        Flash::add('info', 'Sessão encerrada com sucesso.');
        return View::redirect($response, '/login');
    }
}
