<?php
// xbox_auth.php — valida a chave OpenXBL e salva na sessão
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

require_once 'includes/xbox_api.php';

$apiKey = trim($_POST['xbl_key'] ?? '');

if (empty($apiKey)) {
    $_SESSION['xbox_error'] = 'Chave OpenXBL inválida. Por favor, verifique e tente novamente.';
    header('Location: index.php#xbox');
    exit;
}

// Test key by fetching profile
$profile = xblGetProfile($apiKey);

if (!$profile) {
    $_SESSION['xbox_error'] = 'Chave OpenXBL inválida ou expirada. Verifique em xbl.io e tente novamente.';
    header('Location: index.php#xbox');
    exit;
}

// Store in session
$_SESSION['xbl_key']      = $apiKey;
$_SESSION['xbl_gamertag'] = xblGetGamertag($profile);
$_SESSION['xbl_avatar']   = xblGetAvatar($profile);
$_SESSION['xbl_score']    = xblGetGamerscore($profile);

header('Location: dashboard.php');
exit;
