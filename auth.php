<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$npsso = trim($_POST['npsso'] ?? '');

if (strlen($npsso) !== 64) {
    $_SESSION['error'] = 'Token NPSSO inválido. Deve conter exatamente 64 caracteres.';
    header('Location: index.php');
    exit;
}

define('PSN_CLIENT_ID',    '09515159-7237-4370-9b40-3806e67c0891');
define('PSN_REDIRECT_URI', 'com.scee.psxandroid.scecompcall://redirect');
define('PSN_SCOPE',        'psn:mobile.v2.core psn:clientapp');
define('PSN_AUTH_BASIC',   'Basic MDk1MTUxNTktNzIzNy00MzcwLTliNDAtMzgwNmU2N2MwODkxOnVjUGprYTV0bnRCMktxc1A=');
define('PSN_BASE_URL',     'https://ca.account.sony.com');

function generateUUID(): string {
    return sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
        mt_rand(0,0xffff), mt_rand(0,0xffff), mt_rand(0,0xffff),
        mt_rand(0,0x0fff)|0x4000, mt_rand(0,0x3fff)|0x8000,
        mt_rand(0,0xffff), mt_rand(0,0xffff), mt_rand(0,0xffff));
}

function getAuthCode(string $npsso, string $cid): ?string {
    $cookieFile = tempnam(sys_get_temp_dir(), 'psn_');
    file_put_contents($cookieFile, implode("\n", [
        '# Netscape HTTP Cookie File',
        "ca.account.sony.com\tFALSE\t/\tTRUE\t0\tnpsso\t$npsso",
        "my.account.sony.com\tFALSE\t/\tTRUE\t0\tnpsso\t$npsso",
        '',
    ]));

    $params = http_build_query([
        'access_type'              => 'offline',
        'cid'                      => $cid,
        'client_id'                => PSN_CLIENT_ID,
        'device_base_font_size'    => '10',
        'device_profile'           => 'mobile',
        'elements_visibility'      => 'no_aclink',
        'enable_scheme_error_code' => 'true',
        'no_captcha'               => 'true',
        'PlatformPrivacyWs1'       => 'minimal',
        'redirect_uri'             => PSN_REDIRECT_URI,
        'response_type'            => 'code',
        'scope'                    => PSN_SCOPE,
        'service_entity'           => 'urn:service-entity:psn',
        'service_logo'             => 'ps',
        'smcid'                    => 'psapp:signin',
        'support_scheme'           => 'sneiprls',
        'turnOnTrustedBrowser'     => 'true',
        'ui'                       => 'pr',
    ]);

    $ch = curl_init(PSN_BASE_URL . "/api/authz/v3/oauth/authorize?$params");
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_HEADER         => true,
        CURLOPT_COOKIEFILE     => $cookieFile,
        CURLOPT_COOKIEJAR      => $cookieFile,
        CURLOPT_HTTPHEADER     => [
            'X-Requested-With: com.scee.psxandroid',
            'Sec-Fetch-Dest: document',
            'Sec-Fetch-Mode: navigate',
            'Sec-Fetch-Site: same-site',
            'Sec-Fetch-User: ?1',
            'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
            'Accept-Language: pt-BR,pt;q=0.9,en;q=0.8',
        ],
        CURLOPT_USERAGENT      => 'com.sony.snei.np.android.sso.share.oauth.versa.USER_AGENT',
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => 0,
        CURLOPT_TIMEOUT        => 15,
    ]);

    $response = curl_exec($ch);
    curl_close($ch);
    @unlink($cookieFile);

    preg_match('/^Location:\s*(.+)$/mi', $response, $loc);
    $location = trim($loc[1] ?? '');

    parse_str(parse_url($location, PHP_URL_QUERY), $q);
    return $q['code'] ?? null;
}

function getAccessToken(string $code, string $cid): ?array {
    $ch = curl_init(PSN_BASE_URL . '/api/authz/v3/oauth/token');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => http_build_query([
            'cid'          => $cid,
            'code'         => $code,
            'grant_type'   => 'authorization_code',
            'redirect_uri' => PSN_REDIRECT_URI,
            'scope'        => PSN_SCOPE,
            'token_format' => 'jwt',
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
    return json_decode($response, true);
}

$cid  = generateUUID();
$code = getAuthCode($npsso, $cid);

if (!$code) {
    $_SESSION['error'] = 'Token NPSSO inválido ou expirado. Gere um novo token e tente novamente.';
    header('Location: index.php');
    exit;
}

$tokenData = getAccessToken($code, $cid);

if (!$tokenData || empty($tokenData['access_token'])) {
    $_SESSION['error'] = 'Falha ao obter token de acesso. Tente novamente.';
    header('Location: index.php');
    exit;
}

$_SESSION['access_token']  = $tokenData['access_token'];
$_SESSION['refresh_token'] = $tokenData['refresh_token'] ?? null;
$_SESSION['expires_at']    = time() + ($tokenData['expires_in'] ?? 3600);

header('Location: dashboard.php');
exit;
