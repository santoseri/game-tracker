<?php
// includes/token.php — gerencia e renova o access token automaticamente

define('PSN_CLIENT_ID',    '09515159-7237-4370-9b40-3806e67c0891');
define('PSN_REDIRECT_URI', 'com.scee.psxandroid.scecompcall://redirect');
define('PSN_SCOPE',        'psn:mobile.v2.core psn:clientapp');
define('PSN_AUTH_BASIC',   'Basic MDk1MTUxNTktNzIzNy00MzcwLTliNDAtMzgwNmU2N2MwODkxOnVjUGprYTV0bnRCMktxc1A=');
define('PSN_BASE_URL',     'https://ca.account.sony.com');

// Renova com refresh_token (sem precisar do NPSSO)
function refreshAccessToken(string $refreshToken): ?array {
    $ch = curl_init(PSN_BASE_URL . '/api/authz/v3/oauth/token');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => http_build_query([
            'grant_type'    => 'refresh_token',
            'refresh_token' => $refreshToken,
            'scope'         => PSN_SCOPE,
            'token_format'  => 'jwt',
        ]),
        CURLOPT_HTTPHEADER     => [
            'Authorization: ' . PSN_AUTH_BASIC,
            'Content-Type: application/x-www-form-urlencoded',
        ],
        CURLOPT_USERAGENT      => 'com.sony.snei.np.android.sso.share.oauth.versa.USER_AGENT',
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => 0,
        CURLOPT_TIMEOUT        => 20,
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($httpCode !== 200) return null;

    $data = json_decode($response, true);
    return (!empty($data['access_token'])) ? $data : null;
}

// Verifica sessão e renova token se necessário
// Redireciona para login se não conseguir renovar
function requireAuth(): string {
    if (!isset($_SESSION['access_token'])) {
        header('Location: index.php');
        exit;
    }

    // Renovar se expirar nos próximos 5 minutos (300s de margem)
    $expiresAt = $_SESSION['expires_at'] ?? 0;
    $needsRefresh = time() > ($expiresAt - 300);

    if ($needsRefresh) {
        $refreshToken = $_SESSION['refresh_token'] ?? null;

        if (!$refreshToken) {
            // Sem refresh token — precisa logar de novo
            session_destroy();
            header('Location: index.php?reason=expired');
            exit;
        }

        $newToken = refreshAccessToken($refreshToken);

        if ($newToken) {
            // Atualiza sessão com novos tokens
            $_SESSION['access_token']  = $newToken['access_token'];
            $_SESSION['expires_at']    = time() + ($newToken['expires_in'] ?? 3600);

            // Atualiza refresh_token se um novo vier
            if (!empty($newToken['refresh_token'])) {
                $_SESSION['refresh_token'] = $newToken['refresh_token'];
            }
        } else {
            // Refresh falhou — token expirou completamente, logar de novo
            session_destroy();
            header('Location: index.php?reason=expired');
            exit;
        }
    }

    return $_SESSION['access_token'];
}

// Retorna tempo restante formatado
function tokenTimeLeft(): string {
    $left = ($_SESSION['expires_at'] ?? 0) - time();
    if ($left <= 0)  return 'Expirado';
    if ($left < 60)  return "{$left}s";
    $m = intdiv($left, 60);
    $s = $left % 60;
    if ($m < 60)     return "{$m}m {$s}s";
    $h = intdiv($m, 60);
    $m = $m % 60;
    return "{$h}h {$m}m";
}
