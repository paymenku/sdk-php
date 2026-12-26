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
     * Baca QR tanpa membayar: nama/lokasi merchant, tipe QR, nominal, fee, total.
     *
     * @param array{qr_string: string, amount?: int|float} $input
     * @return array<string, mixed>
     */
    public function query(array $input): array
    {
        return $this->client->request('POST', '/qris/pay/query', ['body' => $input])['data'];
    }

    /**
     * @return array<string, mixed>
     */
    public function get(string $id): array
    {
        return $this->client->request('GET', '/qris/pay/' . rawurlencode($id))['data'];
    }
}
