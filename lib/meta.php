<?php
// Meta Conversions API (server side). The browser Pixel uses the same event_id so Meta counts each event once.

function meta_hash(string $v): ?string
{
    $v = mb_strtolower(trim($v));
    return $v === '' ? null : hash('sha256', $v);
}

/** Visitor data of the current request, kept with a donation so a later webhook can still report it. */
function meta_context(string $pageUrl = ''): array
{
    $fbp = clean($_COOKIE['_fbp'] ?? '', 200);
    $fbc = clean($_COOKIE['_fbc'] ?? '', 500);
    if ($fbc === '' && $pageUrl !== '') {
        parse_str((string) parse_url($pageUrl, PHP_URL_QUERY), $q);
        if (!empty($q['fbclid']) && is_string($q['fbclid'])) {
            $fbc = 'fb.1.' . (time() * 1000) . '.' . clean($q['fbclid'], 300);
        }
    }
    return array_filter([
        'ip' => client_ip(),
        'ua' => clean($_SERVER['HTTP_USER_AGENT'] ?? '', 500),
        'fbp' => $fbp,
        'fbc' => $fbc,
        'url' => $pageUrl,
    ]);
}

/**
 * @param array $person name, phone, email (plain text, hashed here)
 * @return array{0:int,1:string} HTTP status and response text; status 0 when not configured
 */
function meta_send(string $event, string $eventId, array $context, array $person = [], array $custom = []): array
{
    $pixel = preg_replace('/\D/', '', s('pixel_id'));
    $token = trim(s('capi_token'));
    if ($pixel === '' || $token === '') {
        return [0, 'Pixel ID or access token is missing'];
    }

    $user = array_filter([
        'client_ip_address' => $context['ip'] ?? '',
        'client_user_agent' => $context['ua'] ?? '',
        'fbp' => $context['fbp'] ?? '',
        'fbc' => $context['fbc'] ?? '',
    ]);
    if (!empty($person['phone']) && ($p = phone10($person['phone'])) !== '') {
        $user['ph'] = [hash('sha256', '91' . $p)];
    }
    if ($h = meta_hash($person['email'] ?? '')) {
        $user['em'] = [$h];
    }
    $parts = preg_split('/\s+/', trim($person['name'] ?? ''), 2);
    if ($h = meta_hash($parts[0] ?? '')) {
        $user['fn'] = [$h];
    }
    if ($h = meta_hash($parts[1] ?? '')) {
        $user['ln'] = [$h];
    }

    $data = [
        'event_name' => $event,
        'event_time' => time(),
        'event_id' => $eventId,
        'action_source' => 'website',
        'event_source_url' => $context['url'] ?? site_url(),
        'user_data' => $user,
    ];
    if ($custom) {
        $data['custom_data'] = $custom;
    }

    $body = ['data' => [$data], 'access_token' => $token];
    if (trim(s('capi_test_code')) !== '') {
        $body['test_event_code'] = trim(s('capi_test_code'));
    }

    $version = preg_match('/^v\d+\.\d+$/', s('graph_version')) ? s('graph_version') : 'v24.0';
    [$code, , $raw] = http_json('POST', "https://graph.facebook.com/{$version}/{$pixel}/events", [], $body);

    db()->prepare('INSERT INTO capi_log (event, status, response, created_at) VALUES (?, ?, ?, ?)')
        ->execute([$event, $code, mb_substr(str_replace($token, '***', $raw), 0, 400), date('Y-m-d H:i:s')]);
    db()->exec('DELETE FROM capi_log WHERE id <= (SELECT MAX(id) FROM capi_log) - 100');

    return [$code, $raw];
}
