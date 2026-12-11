<?php
// Razorpay and Cashfree. A donation is marked "paid" only after the gateway itself confirms it.

function gateways(): array
{
    $g = [];
    if (s('razorpay_on') === '1' && s('razorpay_key') !== '' && s('razorpay_secret') !== '') {
        $g['razorpay'] = 'Razorpay';
    }
    if (s('cashfree_on') === '1' && s('cashfree_app_id') !== '' && s('cashfree_secret') !== '') {
        $g['cashfree'] = 'Cashfree';
    }
    return $g;
}

function razorpay_api(string $method, string $path, ?array $body = null): array
{
    $auth = base64_encode(s('razorpay_key') . ':' . s('razorpay_secret'));
    return http_json($method, 'https://api.razorpay.com/v1' . $path, ["Authorization: Basic {$auth}"], $body);
}

function cashfree_api(string $method, string $path, ?array $body = null): array
{
    $base = s('cashfree_mode') === 'production' ? 'https://api.cashfree.com/pg' : 'https://sandbox.cashfree.com/pg';
    return http_json($method, $base . $path, [
        'x-client-id: ' . s('cashfree_app_id'),
        'x-client-secret: ' . s('cashfree_secret'),
        'x-api-version: 2023-08-01',
    ], $body);
}

function donation_by(string $column, string $value): ?array
{
    if (!in_array($column, ['token', 'order_id'], true) || $value === '') {
        return null;
    }
    $st = db()->prepare("SELECT * FROM donations WHERE {$column} = ?");
    $st->execute([$value]);
    return $st->fetch() ?: null;
}

/** Asks the gateway for the real status of a donation and updates the record. */
function refresh_donation(array $d): array
{
    if ($d['status'] === 'paid' || $d['order_id'] === '') {
        return $d;
    }
    $expected = (int) $d['amount'];
    if ($d['gateway'] === 'razorpay') {
        [$code, $res] = razorpay_api('GET', '/orders/' . rawurlencode($d['order_id']) . '/payments');
        foreach (($code === 200 ? $res['items'] ?? [] : []) as $p) {
            if (($p['status'] ?? '') === 'captured' && (int) ($p['amount'] ?? 0) === $expected * 100) {
                return mark_paid($d, (string) $p['id']);
            }
        }
    } elseif ($d['gateway'] === 'cashfree') {
        [$code, $res] = cashfree_api('GET', '/orders/' . rawurlencode($d['order_id']));
        if ($code === 200 && ($res['order_status'] ?? '') === 'PAID' && (float) ($res['order_amount'] ?? 0) >= $expected) {
            return mark_paid($d, (string) ($res['cf_order_id'] ?? ''));
        }
    }
    return $d;
}

function mark_paid(array $d, string $paymentId): array
{
    db()->prepare('UPDATE donations SET status = "paid", payment_id = ?, paid_at = ? WHERE id = ? AND status <> "paid"')
        ->execute([$paymentId, date('Y-m-d H:i:s'), $d['id']]);

    // Only the request that flips capi_sent reports the Purchase, so it is sent once.
    $claim = db()->prepare('UPDATE donations SET capi_sent = 1 WHERE id = ? AND capi_sent = 0');
    $claim->execute([$d['id']]);
    if ($claim->rowCount() === 1) {
        meta_send(
            'Purchase',
            'don_' . $d['token'],
            json_decode($d['tracking'], true) ?: [],
            $d,
            ['currency' => 'INR', 'value' => (int) $d['amount'], 'content_name' => $d['purpose'] ?: 'Donation']
                + (($d['books'] ?? '') !== '' ? ['content_ids' => explode(',', $d['books']), 'content_type' => 'product'] : [])
        );
    }
    return donation_by('token', $d['token']);
}
