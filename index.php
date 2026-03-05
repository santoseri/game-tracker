<?php
session_start();

$psnConnected  = isset($_SESSION['access_token']);
$xboxConnected = isset($_SESSION['xbl_key']);

if ($psnConnected && $xboxConnected) {
    header('Location: dashboard.php');
    exit;
}

$psnError  = $_SESSION['error']      ?? null;
$xboxError = $_SESSION['xbox_error'] ?? null;
unset($_SESSION['error'], $_SESSION['xbox_error']);

if (isset($_GET['reason']) && $_GET['reason'] === 'expired' && !$psnError) {
    $psnError = 'Sessão PSN expirada. Gere um novo token NPSSO.';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Tracker — PSN &amp; Xbox</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Share+Tech+Mono&family=Exo+2:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body class="login-page">
<div class="bg-grid"></div>
<div class="bg-glow"></div>

<div class="login-wrapper unified">

    <div class="unified-header">
        <h1 class="unified-title">GAME TRACKER</h1>
        <p class="unified-sub">Conecte suas plataformas para ver jogos e conquistas</p>
    </div>

    <?php if ($psnConnected || $xboxConnected): ?>
    <div class="connected-bar">
        <?php if ($psnConnected): ?><span class="connected-badge psn-badge">&#10003; PSN conectada</span><?php endif; ?>
        <?php if ($xboxConnected): ?><span class="connected-badge xbox-badge">&#10003; Xbox conectado</span><?php endif; ?>
        <a href="dashboard.php" class="btn-go-dashboard">Ver Dashboard &rarr;</a>
    </div>
    <?php endif; ?>

    <div class="platforms-grid">

        <!-- PSN -->
        <div class="platform-card <?= $psnConnected ? 'is-connected' : '' ?>" id="psn">
            <div class="platform-header psn-header">
                <div class="platform-logo">
                    <svg viewBox="0 0 100 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M37 60V20l10 3.3V53s12 4 12-8V20l10 3.3V47s1 18-22 13z" fill="#fff"/>
                        <path d="M59 65l-22-7v-8l22 7.5zM69 57l-6 2-4-1.3 6-2z" fill="#00aaff"/>
                    </svg>
                </div>
                <div>
                    <h2 class="platform-name">PlayStation</h2>
                    <span class="platform-network">PlayStation Network</span>
                </div>
                <?php if ($psnConnected): ?><span class="status-dot"></span><?php endif; ?>
            </div>

            <?php if ($psnConnected): ?>
                <div class="already-connected">
                    <p>&#10003; Conta PSN conectada com sucesso.</p>
                    <a href="logout.php" class="btn-disconnect">Desconectar PSN</a>
                </div>
            <?php else: ?>
                <?php if ($psnError): ?>
                    <div class="alert alert-error"><span class="alert-icon">&#9888;</span><?= htmlspecialchars($psnError) ?></div>
                <?php endif; ?>
                <p class="platform-desc">O token NPSSO é gerado pela Sony e permite acesso seguro aos seus dados. Válido por algumas horas.</p>
                <div class="steps">
                    <div class="step"><span class="step-num">01</span><span class="step-text">Faça login em <a href="https://www.playstation.com" target="_blank">playstation.com</a></span></div>
                    <div class="step"><span class="step-num">02</span><span class="step-text">Acesse <a href="https://ca.account.sony.com/api/v1/ssocookie" target="_blank">esta página</a> e copie o valor de <code>npsso</code></span></div>
                    <div class="step"><span class="step-num">03</span><span class="step-text">Cole o token de 64 caracteres abaixo</span></div>
                </div>
                <form action="auth.php" method="POST">
                    <div class="field-group">
                        <label for="npsso">TOKEN NPSSO</label>
                        <div class="input-wrapper">
                            <input type="password" id="npsso" name="npsso" maxlength="64" placeholder="Cole seu token aqui..." autocomplete="off" required>
                            <button type="button" class="toggle-visibility" onclick="toggleVisibility('npsso','eye-psn')"><span id="eye-psn">&#128065;</span></button>
                        </div>
                        <div class="char-counter"><span id="psn-count">0</span>/64 caracteres</div>
                    </div>
                    <button type="submit" class="btn-connect btn-psn"><span class="btn-text">CONECTAR PSN</span><span class="btn-arrow">&rarr;</span></button>
                </form>
            <?php endif; ?>
        </div>

        <!-- XBOX -->
        <div class="platform-card <?= $xboxConnected ? 'is-connected' : '' ?>" id="xbox">
            <div class="platform-header xbox-header">
                <div class="platform-logo xbox-logo">
                    <svg viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="50" cy="50" r="48" fill="#107C10"/>
                        <path d="M26 32c5-7 24 5 24 5s19-12 24-5c-4 5-24 28-24 28S30 37 26 32z" fill="#fff"/>
                        <path d="M20 45c-2 4-2 8-1 12 3 10 12 17 22 18-8-6-17-19-21-30zM80 45c2 4 2 8 1 12-3 10-12 17-22 18 8-6 17-19 21-30z" fill="#fff" opacity=".7"/>
                        <path d="M34 22c5-4 10-6 16-6s11 2 16 6c-5-2-11 0-16 3-5-3-11-5-16-3z" fill="#fff"/>
                    </svg>
                </div>
                <div>
                    <h2 class="platform-name">Xbox</h2>
                    <span class="platform-network">Xbox Live via OpenXBL</span>
                </div>
                <?php if ($xboxConnected): ?><span class="status-dot xbox-dot"></span><?php endif; ?>
            </div>

            <?php if ($xboxConnected): ?>
                <div class="already-connected">
                    <p>&#10003; Conta Xbox conectada com sucesso.</p>
                    <a href="xbox_logout.php" class="btn-disconnect">Desconectar Xbox</a>
                </div>
            <?php else: ?>
                <?php if ($xboxError): ?>
                    <div class="alert alert-error"><span class="alert-icon">&#9888;</span><?= htmlspecialchars($xboxError) ?></div>
                <?php endif; ?>
                <p class="platform-desc">O OpenXBL fornece acesso à Xbox Live API com uma chave gratuita. Não armazenamos sua senha Microsoft.</p>
                <div class="steps">
                    <div class="step"><span class="step-num">01</span><span class="step-text">Acesse <a href="https://xbl.io" target="_blank">xbl.io</a> e crie uma conta gratuita</span></div>
                    <div class="step"><span class="step-num">02</span><span class="step-text">No painel, vá em <strong>API Keys</strong> e copie sua chave</span></div>
                    <div class="step"><span class="step-num">03</span><span class="step-text">Cole a chave abaixo</span></div>
                </div>
                <form action="xbox_auth.php" method="POST">
                    <div class="field-group">
                        <label for="xbl_key">CHAVE OPENXBL</label>
                        <div class="input-wrapper">
                            <input type="password" id="xbl_key" name="xbl_key" placeholder="Cole sua chave aqui..." autocomplete="off" required>
                            <button type="button" class="toggle-visibility" onclick="toggleVisibility('xbl_key','eye-xbox')"><span id="eye-xbox">&#128065;</span></button>
                        </div>
                    </div>
                    <button type="submit" class="btn-connect btn-xbox"><span class="btn-text">CONECTAR XBOX</span><span class="btn-arrow">&rarr;</span></button>
                </form>
            <?php endif; ?>
        </div>

    </div>

    <div class="login-footer">
        <p>Projeto não oficial, sem vínculo com Sony ou Microsoft &bull; <a href="privacidade.php">Política de Privacidade</a></p>
    </div>

</div>
<script src="assets/js/main.js"></script>
</body>
</html>
