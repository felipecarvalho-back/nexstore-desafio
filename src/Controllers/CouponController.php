<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Request;
use App\Core\Response;

/**
 * @todo Implementar consulta e validação de cupons de desconto.
 */
final class CouponController
{
    /**
     * GET /api/coupons
     *
     * Resposta esperada (200):
     * {
     *   "data": [
     *     {
     *       "id": 1,
     *       "code": "BEMVINDO10",
     *       "type": "percentage",
     *       "value": 10.0,
     *       "min_order_value": 100.0,
     *       "max_uses": null,
     *       "used_count": 0,
     *       "expires_at": null,
     *       "active": true
     *     }
     *   ]
     * }
     */
    public function index(Request $request): void
    {
        Response::notImplemented(
            'GET /api/coupons',
            'Liste todos os cupons ordenados por id ou code para exibir na aba Cupons de Teste.'
        );
    }

    /**
     * POST /api/coupons/validate
     *
     * Payload JSON:
     * { "code": "BEMVINDO10", "subtotal": 350.00 }
     *
     * Regras de validação (retornar 404/422 com mensagem clara se inválido):
     * 1. Cupom deve existir (busca case-insensitive / trim / uppercase).
     * 2. Deve estar ativo (active = 1).
     * 3. Não pode estar expirado (expires_at IS NULL ou expires_at > NOW()).
     * 4. Não pode ter atingido o limite de uso (max_uses IS NULL ou used_count < max_uses).
     * 5. Subtotal deve ser >= min_order_value.
     * 6. Calcular desconto: percentage => subtotal * (value / 100); fixed => value.
     *    Limitar o desconto ao subtotal (nunca gerar total negativo).
     *
     * Resposta esperada (200):
     * {
     *   "valid": true,
     *   "coupon": { "id": 1, "code": "BEMVINDO10", "type": "percentage", "value": 10.0 },
     *   "discount": 35.0,
     *   "total": 315.0,
     *   "message": "Cupom aplicado com sucesso!"
     * }
     */
    public function validate(Request $request): void
    {
        Response::notImplemented(
            'POST /api/coupons/validate',
            'Valide existência, status ativo, expiração, limite de usos e valor mínimo antes de calcular o desconto.'
        );
    }
}
