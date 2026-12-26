<?php

declare(strict_types=1);

namespace Paymenku\Resources;

use Paymenku\Client;

/**
 * QRIS Pay: membayar QRIS milik merchant lain memakai saldo tersedia.
 *
 * Hanya untuk kunci live (`sk_live_*`); mode sandbox belum mendukung.
 */
final class QrisPay
{
    public function __construct(private readonly Client $client)
    {
    }

    /**
     * Buat pembayaran QRIS. Kembalian berstatus `processing` — status final
     * dikirim lewat callback atau dibaca dengan get().
     *
     * @param array{
     *   qr_string: string,
     *   amount?: int|float,
     *   reference?: string,
     *   callback_url?: string
     * } $input
     * @param array{idempotencyKey?: string} $options
     * @return array<string, mixed>
     */
    public function pay(array $input, array $options = []): array
    {
        return $this->client->request('POST', '/qris/pay', [
            'body' => $input,
            'idempotencyKey' => $options['idempotencyKey'] ?? null,
        ])['data'];
    }

    /**
     * @return array<string, mixed>
     */
    public function get(string $id): array
    {
        return $this->client->request('GET', '/qris/pay/' . rawurlencode($id))['data'];
    }
}
