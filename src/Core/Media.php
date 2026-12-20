<?php

declare(strict_types=1);

namespace App\Core;

final class Media
{
    private const SKU_IMAGES = [
        'PER-001' => '/assets/images/prod_keyboard.jpg',
        'PER-002' => '/assets/images/prod_mouse.jpg',
        'MON-001' => '/assets/images/prod_monitor.jpg',
        'AUD-001' => '/assets/images/prod_headset.jpg',
        'HW-001'  => '/assets/images/prod_ssd.jpg',
        'MOB-001' => '/assets/images/prod_chair.jpg',
        'PER-003' => '/assets/images/prod_webcam.jpg',
        'HW-002'  => '/assets/images/prod_dock.jpg',
    ];

    private const SKU_SPECS = [
        'PER-001' => [['Layout', 'ABNT2'], ['Switches', 'Brown Tátil'], ['Keycaps', 'PBT Double'], ['Conexão', 'USB-C']],
        'PER-002' => [['Sensor', '16000 DPI'], ['Conexão', '2.4GHz + BT'], ['Bateria', '70 horas'], ['Ergonomia', 'Destro Pro']],
        'MON-001' => [['Painel', 'IPS 27"'], ['Resolução', 'QHD 1440p'], ['Taxa', '165 Hz'], ['Tempo', '1ms GtG']],
        'AUD-001' => [['Drivers', '50mm Studio'], ['Cancelamento', 'ANC Híbrido'], ['Microfone', 'Destacável'], ['Espuma', 'Memory Foam']],
        'HW-001'  => [['Interface', 'PCIe 4.0 x4'], ['Capacidade', '1 TB'], ['Leitura', '7000 MB/s'], ['Gravação', '5500 MB/s']],
        'MOB-001' => [['Encosto', 'Mesh 3D'], ['Braços', 'Ajuste 4D'], ['Pistão', 'Classe 4'], ['Suporte', 'Lombar Din.']],
        'PER-003' => [['Resolução', '1080p 60fps'], ['Foco', 'Autofoco'], ['Privacidade', 'Tampa física'], ['Áudio', 'Estéreo NR']],
        'HW-002'  => [['Entrada', 'HDMI 4K60'], ['Saída', 'USB-C HDR'], ['Latência', 'Ultra baixa'], ['Status', 'Descontinuado']],
    ];

    /**
     * @param array<string, mixed> $product
     */
    public static function productImage(array $product): string
    {
        if (!empty($product['image_url']) && is_string($product['image_url'])) {
            return $product['image_url'];
        }

        $sku = strtoupper(trim((string) ($product['sku'] ?? '')));
        if (isset(self::SKU_IMAGES[$sku])) {
            return self::SKU_IMAGES[$sku];
        }

        $cat = mb_strtolower((string) ($product['category'] ?? ''), 'UTF-8');
        return match (true) {
            str_contains($cat, 'monitor') => '/assets/images/prod_monitor.jpg',
            str_contains($cat, 'áudio'), str_contains($cat, 'audio') => '/assets/images/prod_headset.jpg',
            str_contains($cat, 'mobil') => '/assets/images/prod_chair.jpg',
            str_contains($cat, 'hard') => '/assets/images/prod_ssd.jpg',
            str_contains($cat, 'perif') => '/assets/images/prod_keyboard.jpg',
            default => '/assets/images/prod_dock.jpg',
        };
    }

    /**
     * @param array<string, mixed> $product
     * @return array<int, array{0: string, 1: string}>
     */
    public static function productSpecs(array $product): array
    {
        $sku = strtoupper(trim((string) ($product['sku'] ?? '')));
        if (isset(self::SKU_SPECS[$sku])) {
            return self::SKU_SPECS[$sku];
        }

        return [
            ['SKU', $sku !== '' ? $sku : '—'],
            ['Categoria', (string) ($product['category'] ?? 'Geral')],
            ['Garantia', '12 meses'],
            ['Envio', 'Pronta entrega'],
        ];
    }

    public static function money(float|int|string|null $value): string
    {
        return 'R$ ' . number_format((float) ($value ?? 0), 2, ',', '.');
    }
}
