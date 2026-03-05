<?php
// includes/psn_api.php — PSN API wrapper

function psnRequest(string $url, string $accessToken, array $headers = []): ?array {
    $defaultHeaders = [
        "Authorization: Bearer $accessToken",
        'Accept: application/json',
        'Accept-Language: pt-BR,pt;q=0.9',
    ];

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER     => array_merge($defaultHeaders, $headers),
        CURLOPT_USERAGENT      => 'Mozilla/5.0 (Linux; Android 11) AppleWebKit/537.36',
        CURLOPT_SSL_VERIFYPEER => true,
        CURLOPT_TIMEOUT        => 20,
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode !== 200 || !$response) return null;

    return json_decode($response, true);
}

// Get own PSN profile
function getProfile(string $accessToken): ?array {
    $data = psnRequest(
        'https://m.np.playstation.com/api/userProfile/v1/internal/users/me/profiles',
        $accessToken
    );
    return $data['profile'] ?? $data ?? null;
}

// Get account ID from profile
function getAccountId(string $accessToken): ?string {
    $profile = getProfile($accessToken);
    return $profile['accountId'] ?? $profile['onlineId'] ?? null;
}

// Get recently played titles
function getRecentGames(string $accessToken, int $limit = 20): array {
    $data = psnRequest(
        "https://m.np.playstation.com/api/gamelist/v2/users/me/titles?limit=$limit&categories=ps4_game,ps5_native_game",
        $accessToken
    );
    return $data['titles'] ?? [];
}

// Get trophy summary for the account
function getTrophySummary(string $accessToken): ?array {
    $data = psnRequest(
        'https://m.np.playstation.com/api/trophy/v1/users/me/trophySummary',
        $accessToken
    );
    return $data ?? null;
}

// Get trophy titles (games with trophies)
function getTrophyTitles(string $accessToken, int $limit = 20): array {
    $data = psnRequest(
        "https://m.np.playstation.com/api/trophy/v1/users/me/trophyTitles?limit=$limit",
        $accessToken
    );
    return $data['trophyTitles'] ?? [];
}

// Get trophies for a specific title
function getTitleTrophies(string $accessToken, string $npCommunicationId, string $platform = 'PS5'): array {
    $serviceName = ($platform === 'PS5') ? 'trophy2' : 'trophy';
    $data = psnRequest(
        "https://m.np.playstation.com/api/trophy/v1/npCommunicationIds/$npCommunicationId/trophyGroups/all/trophies?npServiceName=$serviceName",
        $accessToken
    );
    return $data['trophies'] ?? [];
}

// Format play duration from minutes
function formatPlayTime(int $minutes): string {
    if ($minutes < 60) return "{$minutes}min";
    $h = intdiv($minutes, 60);
    $m = $minutes % 60;
    return $m > 0 ? "{$h}h {$m}min" : "{$h}h";
}

// Get trophy icon for type
function trophyIcon(string $type): string {
    return match(strtolower($type)) {
        'platinum' => '🏆',
        'gold'     => '🥇',
        'silver'   => '🥈',
        'bronze'   => '🥉',
        default    => '🎖',
    };
}

function trophyClass(string $type): string {
    return 'trophy-' . strtolower($type);
}
