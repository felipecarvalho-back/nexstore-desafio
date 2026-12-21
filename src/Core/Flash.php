<?php

declare(strict_types=1);

namespace Src\Core;

final class Flash
{
    private const SESSION_KEY = '_flashes';

    /**
     * Adiciona uma mensagem flash para o próximo ciclo de renderização (Post/Redirect/Get).
     *
     * @param 'success'|'warning'|'error'|'info' $type
     */
    public static function add(string $type, string $message): void
    {
        $flashes = Session::get(self::SESSION_KEY, []);
        if (!is_array($flashes)) {
            $flashes = [];
        }

        $flashes[] = [
            'type' => $type,
            'message' => $message,
        ];

        Session::set(self::SESSION_KEY, $flashes);
    }

    /**
     * Consome e limpa todas as mensagens flash pendentes.
     *
     * @return array<int, array{type: string, message: string}>
     */
    public static function pull(): array
    {
        $flashes = Session::get(self::SESSION_KEY, []);
        Session::remove(self::SESSION_KEY);

        return is_array($flashes) ? $flashes : [];
    }
}
