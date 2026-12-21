<?php

declare(strict_types=1);

namespace Src\Controllers\Api;

use Src\Core\JsonResponder;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;

/**
 * API JSON para simulação/validação de cupom em tempo real (sem recarregar a página).
 */
final class CouponApiController
{
    /**
     * POST /api/coupons/validate
     *
     * Payload JSON:
     * { "code": "BEMVINDO10", "subtotal": 350.00 }
     *
     * Resposta esperada (200):
     * {
     *   "valid": true,
     *   "coupon": { "id": 1, "code": "BEMVINDO10", "type": "percentage", "value": 10.0 },
     *   "discount": 35.0,
     *   "total": 315.0,
     *   "message": "Cupom válido! Desconto estimado de R$ 35,00."
     * }
     */
    public function validate(ServerRequestInterface $request, ResponseInterface $response): ResponseInterface
    {
        return JsonResponder::notImplemented(
            $response,
            'POST /api/coupons/validate',
            'Reaproveite seu CouponService para validar o código em tempo real e retornar o desconto estimado em JSON.'
        );
    }
}
