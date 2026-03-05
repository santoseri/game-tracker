<?php
// includes/xbox_api.php — Xbox API wrapper via OpenXBL

function xblRequest(string $endpoint, string $apiKey): ?array {
    $url = "https://xbl.io/api/v2/$endpoint";

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER     => [
            "X-Authorization: $apiKey",
            'Accept: application/json',
            'Accept-Language: pt-BR,pt;q=0.9',
        ],
        CURLOPT_USERAGENT      => 'Mozilla/5.0',
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_TIMEOUT        => 20,
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode !== 200 || !$response) return null;
    return json_decode($response, true);
}

// Get own Xbox profile
function xblGetProfile(string $apiKey): ?array {
    $data = xblRequest('account', $apiKey);
    return $data['profileUsers'][0] ?? null;
}

// Get recent games/titles
function xblGetRecentGames(string $apiKey, int $limit = 20): array {
    $data = xblRequest('player/titleHistory', $apiKey);
    $titles = $data['titles'] ?? [];
    return array_slice($titles, 0, $limit);
}

// Get achievements for a specific title
function xblGetAchievements(string $apiKey, string $titleId): array {
    $data = xblRequest("achievements/title/$titleId", $apiKey);
    return $data['achievements'] ?? [];
}

// Get all achievement stats (summary per game)
function xblGetAchievementTitles(string $apiKey, int $limit = 20): array {
    $data = xblRequest('achievements', $apiKey);
    $titles = $data['titles'] ?? [];
    return array_slice($titles, 0, $limit);
}

// Get gamerscore summary from profile settings
function xblGetGamerscore(array $profile): int {
    foreach ($profile['settings'] ?? [] as $s) {
        if ($s['id'] === 'Gamerscore') return (int)($s['value'] ?? 0);
    }
    return 0;
}

function xblGetGamertag(array $profile): string {
    foreach ($profile['settings'] ?? [] as $s) {
        if ($s['id'] === 'Gamertag') return $s['value'] ?? 'Jogador';
    }
    return 'Jogador';
}

function xblGetAvatar(array $profile): ?string {
    foreach ($profile['settings'] ?? [] as $s) {
        if ($s['id'] === 'GameDisplayPicRaw') return $s['value'] ?? null;
    }
    return null;
}

function xblGetAccountTier(array $profile): string {
    foreach ($profile['settings'] ?? [] as $s) {
        if ($s['id'] === 'AccountTier') return $s['value'] ?? '';
    }
    return '';
}

// Format Xbox playtime (in minutes)
function xblFormatPlaytime(int $minutes): string {
    if ($minutes <= 0) return '—';
    if ($minutes < 60) return "{$minutes}min";
    $h = intdiv($minutes, 60);
    $m = $minutes % 60;
    return $m > 0 ? "{$h}h {$m}min" : "{$h}h";
}
