<?php
session_start();
require_once 'includes/token.php';
require_once 'includes/psn_api.php';
require_once 'includes/xbox_api.php';

$psnConnected  = isset($_SESSION['access_token']);
$xboxConnected = isset($_SESSION['xbl_key']);

if (!$psnConnected && !$xboxConnected) {
    header('Location: index.php');
    exit;
}

// PSN: auto-refresh token if needed
$psnToken = null;
if ($psnConnected) {
    $psnToken = requireAuth();
}

$activeTab = $_GET['tab'] ?? 'games';
$platform  = $_GET['platform'] ?? 'all';

// --- Fetch PSN data ---
$psnProfile      = $psnToken ? getProfile($psnToken) : null;
$psnOnlineId     = $psnProfile['onlineId'] ?? 'PSN';
$psnAvatar       = $psnProfile['avatars'][0]['url'] ?? null;
$psnTrophySummary = $psnToken ? getTrophySummary($psnToken) : null;
$psnGames        = ($psnToken && $activeTab === 'games')    ? getRecentGames($psnToken, 20)   : [];
$psnTrophies     = ($psnToken && $activeTab === 'trophies') ? getTrophyTitles($psnToken, 20)  : [];

// --- Fetch Xbox data ---
$xblKey          = $_SESSION['xbl_key'] ?? null;
$xblGamertag     = $_SESSION['xbl_gamertag'] ?? 'Xbox';
$xblAvatar       = $_SESSION['xbl_avatar'] ?? null;
$xblScore        = $_SESSION['xbl_score'] ?? 0;
$xblGames        = ($xblKey && $activeTab === 'games')        ? xblGetRecentGames($xblKey, 20)         : [];
$xblAchievements = ($xblKey && $activeTab === 'achievements') ? xblGetAchievementTitles($xblKey, 20)   : [];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Tracker — Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Share+Tech+Mono&family=Exo+2:wght@300;400;600&display=swap" rel="stylesheet">
</head>
<body class="dashboard-page" data-expires-at="<?= $_SESSION['expires_at'] ?? 0 ?>">

<div class="bg-grid"></div>

<!-- HEADER -->
<header class="site-header">
    <div class="header-inner">
        <div class="brand-small">
            <span>GAME TRACKER</span>
        </div>
        <nav class="tab-nav">
            <a href="?tab=games"        class="tab-link <?= $activeTab === 'games'        ? 'active' : '' ?>">🎮 JOGOS</a>
            <?php if ($psnConnected): ?>
            <a href="?tab=trophies"     class="tab-link <?= $activeTab === 'trophies'     ? 'active' : '' ?>">🏆 TROFÉUS</a>
            <?php endif; ?>
            <?php if ($xboxConnected): ?>
            <a href="?tab=achievements" class="tab-link <?= $activeTab === 'achievements' ? 'active' : '' ?>">🎖 CONQUISTAS</a>
            <?php endif; ?>
        </nav>
        <div class="header-actions">
            <?php if ($psnConnected): ?><a href="logout.php" class="btn-logout" title="Sair da PSN">PSN ✕</a><?php endif; ?>
            <?php if ($xboxConnected): ?><a href="xbox_logout.php" class="btn-logout btn-logout-xbox" title="Sair do Xbox">XBX ✕</a><?php endif; ?>
            <?php if (!$psnConnected || !$xboxConnected): ?>
                <a href="index.php" class="btn-logout btn-add">+ Conectar</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<!-- PROFILES BANNER -->
<section class="profile-banner unified-banner">
    <div class="profile-inner unified-profiles">

        <?php if ($psnConnected): ?>
        <div class="profile-block psn-block">
            <div class="platform-tag psn-tag">PSN</div>
            <div class="avatar-wrap">
                <?php if ($psnAvatar): ?>
                    <img src="<?= htmlspecialchars($psnAvatar) ?>" alt="Avatar PSN" class="avatar">
                <?php else: ?>
                    <div class="avatar avatar-placeholder"><?= strtoupper(substr($psnOnlineId,0,1)) ?></div>
                <?php endif; ?>
                <div class="online-dot"></div>
            </div>
            <div class="profile-info">
                <h2 class="player-name"><?= htmlspecialchars($psnOnlineId) ?></h2>
                <?php if ($psnTrophySummary): ?>
                <div class="mini-stats">
                    <?php $e = $psnTrophySummary['earnedTrophies'] ?? []; ?>
                    <span class="trophy-platinum">🏆 <?= $e['platinum'] ?? 0 ?></span>
                    <span class="trophy-gold">🥇 <?= $e['gold'] ?? 0 ?></span>
                    <span class="trophy-silver">🥈 <?= $e['silver'] ?? 0 ?></span>
                    <span class="trophy-bronze">🥉 <?= $e['bronze'] ?? 0 ?></span>
                    <?php if (isset($psnTrophySummary['trophyLevel'])): ?>
                    <span class="level-badge">Nv <?= $psnTrophySummary['trophyLevel'] ?></span>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>

        <?php if ($psnConnected && $xboxConnected): ?>
        <div class="vs-divider">VS</div>
        <?php endif; ?>

        <?php if ($xboxConnected): ?>
        <div class="profile-block xbox-block">
            <div class="platform-tag xbox-tag">XBOX</div>
            <div class="avatar-wrap">
                <?php if ($xblAvatar): ?>
                    <img src="<?= htmlspecialchars($xblAvatar) ?>" alt="Avatar Xbox" class="avatar xbox-avatar">
                <?php else: ?>
                    <div class="avatar avatar-placeholder xbox-placeholder"><?= strtoupper(substr($xblGamertag,0,1)) ?></div>
                <?php endif; ?>
                <div class="online-dot xbox-online-dot"></div>
            </div>
            <div class="profile-info">
                <h2 class="player-name"><?= htmlspecialchars($xblGamertag) ?></h2>
                <div class="mini-stats">
                    <span class="gamerscore-badge">⭐ <?= number_format($xblScore) ?> G</span>
                </div>
            </div>
        </div>
        <?php endif; ?>

    </div>
</section>

<!-- MAIN CONTENT -->
<main class="main-content">

    <?php if ($activeTab === 'games'): ?>
    <!-- ===== GAMES TAB ===== -->

    <?php if ($psnConnected && !empty($psnGames)): ?>
    <section class="content-section">
        <div class="section-header">
            <span class="section-platform-badge psn-badge-sm">PSN</span>
            <h2 class="section-heading">JOGOS RECENTES</h2>
            <span class="section-count"><?= count($psnGames) ?> títulos</span>
        </div>
        <div class="games-grid">
            <?php foreach ($psnGames as $game):
                $title      = $game['name'] ?? $game['titleName'] ?? 'Desconhecido';
                $imgUrl     = $game['imageUrl'] ?? $game['titleIconUrl'] ?? null;
                $playTime   = isset($game['playDuration']) ? formatPlayTime((int)$game['playDuration']) : null;
                $lastPlayed = $game['lastPlayedDateTime'] ?? null;
                $cat        = strtolower($game['category'] ?? '');
                $plat       = str_contains($cat,'ps5') ? 'PS5' : (str_contains($cat,'ps4') ? 'PS4' : 'PSN');
            ?>
            <div class="game-card">
                <div class="game-cover">
                    <?php if ($imgUrl): ?><img src="<?= htmlspecialchars($imgUrl) ?>" alt="<?= htmlspecialchars($title) ?>" loading="lazy">
                    <?php else: ?><div class="cover-placeholder"><span><?= htmlspecialchars(substr($title,0,2)) ?></span></div><?php endif; ?>
                    <span class="platform-badge"><?= $plat ?></span>
                </div>
                <div class="game-info">
                    <h3 class="game-title"><?= htmlspecialchars($title) ?></h3>
                    <div class="game-meta">
                        <?php if ($playTime): ?><span class="meta-item">⏱ <?= $playTime ?></span><?php endif; ?>
                        <?php if ($lastPlayed): ?><span class="meta-item">📅 <?= date('d/m/Y', strtotime($lastPlayed)) ?></span><?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <?php if ($xboxConnected && !empty($xblGames)): ?>
    <section class="content-section">
        <div class="section-header">
            <span class="section-platform-badge xbox-badge-sm">XBOX</span>
            <h2 class="section-heading">JOGOS RECENTES</h2>
            <span class="section-count"><?= count($xblGames) ?> títulos</span>
        </div>
        <div class="games-grid">
            <?php foreach ($xblGames as $game):
                $title      = $game['name'] ?? 'Desconhecido';
                $imgUrl     = $game['displayImage'] ?? $game['titleHistory']['titleImage'] ?? null;
                $mins       = (int)($game['titleHistory']['minutesPlayed'] ?? 0);
                $playTime   = xblFormatPlaytime($mins);
                $lastPlayed = $game['titleHistory']['lastTimePlayed'] ?? null;
            ?>
            <div class="game-card xbox-card">
                <div class="game-cover">
                    <?php if ($imgUrl): ?><img src="<?= htmlspecialchars($imgUrl) ?>" alt="<?= htmlspecialchars($title) ?>" loading="lazy">
                    <?php else: ?><div class="cover-placeholder"><span><?= htmlspecialchars(substr($title,0,2)) ?></span></div><?php endif; ?>
                    <span class="platform-badge xbox-badge-tag">XBX</span>
                </div>
                <div class="game-info">
                    <h3 class="game-title"><?= htmlspecialchars($title) ?></h3>
                    <div class="game-meta">
                        <?php if ($mins > 0): ?><span class="meta-item">⏱ <?= $playTime ?></span><?php endif; ?>
                        <?php if ($lastPlayed): ?><span class="meta-item">📅 <?= date('d/m/Y', strtotime($lastPlayed)) ?></span><?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <?php if (empty($psnGames) && empty($xblGames)): ?>
    <div class="empty-state"><p>Nenhum jogo encontrado. Jogue algo primeiro!</p></div>
    <?php endif; ?>

    <?php elseif ($activeTab === 'trophies' && $psnConnected): ?>
    <!-- ===== TROPHIES TAB ===== -->
    <section class="content-section">
        <div class="section-header">
            <span class="section-platform-badge psn-badge-sm">PSN</span>
            <h2 class="section-heading">TROFÉUS POR JOGO</h2>
            <span class="section-count"><?= count($psnTrophies) ?> jogos</span>
        </div>
        <?php if (empty($psnTrophies)): ?>
            <div class="empty-state"><p>Nenhum troféu encontrado ainda.</p></div>
        <?php else: ?>
        <div class="trophy-list">
            <?php foreach ($psnTrophies as $title):
                $name     = $title['trophyTitleName'] ?? 'Desconhecido';
                $imgUrl   = $title['trophyTitleIconUrl'] ?? null;
                $earned   = $title['earnedTrophies'] ?? [];
                $defined  = $title['definedTrophies'] ?? [];
                $progress = $title['progress'] ?? 0;
                $platEarned = $earned['platinum'] ?? 0;
            ?>
            <div class="trophy-title-card <?= $platEarned > 0 ? 'platinum-earned' : '' ?>">
                <div class="trophy-title-cover">
                    <?php if ($imgUrl): ?><img src="<?= htmlspecialchars($imgUrl) ?>" alt="<?= htmlspecialchars($name) ?>" loading="lazy">
                    <?php else: ?><div class="cover-placeholder small"><span><?= htmlspecialchars(substr($name,0,2)) ?></span></div><?php endif; ?>
                    <?php if ($platEarned > 0): ?><div class="plat-badge">🏆</div><?php endif; ?>
                </div>
                <div class="trophy-title-info">
                    <h3 class="trophy-title-name"><?= htmlspecialchars($name) ?></h3>
                    <div class="progress-bar-wrap">
                        <div class="progress-bar"><div class="progress-fill" style="width:<?= $progress ?>%"></div></div>
                        <span class="progress-pct"><?= $progress ?>%</span>
                    </div>
                    <div class="trophy-counts">
                        <?php foreach(['platinum'=>'🏆','gold'=>'🥇','silver'=>'🥈','bronze'=>'🥉'] as $type => $icon):
                            $e = $earned[$type] ?? 0; $d = $defined[$type] ?? 0;
                            if ($d === 0) continue; ?>
                        <span class="tc trophy-<?= $type ?>"><?= $icon ?> <?= $e ?>/<?= $d ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </section>

    <?php elseif ($activeTab === 'achievements' && $xboxConnected): ?>
    <!-- ===== ACHIEVEMENTS TAB ===== -->
    <section class="content-section">
        <div class="section-header">
            <span class="section-platform-badge xbox-badge-sm">XBOX</span>
            <h2 class="section-heading">CONQUISTAS POR JOGO</h2>
            <span class="section-count"><?= count($xblAchievements) ?> jogos</span>
        </div>
        <?php if (empty($xblAchievements)): ?>
            <div class="empty-state"><p>Nenhuma conquista encontrada ainda.</p></div>
        <?php else: ?>
        <div class="trophy-list">
            <?php foreach ($xblAchievements as $title):
                $name        = $title['name'] ?? 'Desconhecido';
                $imgUrl      = $title['displayImage'] ?? null;
                $earned      = (int)($title['achievement']['currentAchievements'] ?? 0);
                $total       = (int)($title['achievement']['totalAchievements']   ?? 0);
                $gScore      = (int)($title['achievement']['currentGamerscore']   ?? 0);
                $gScoreTotal = (int)($title['achievement']['totalGamerscore']     ?? 0);
                $progress    = $total > 0 ? round($earned / $total * 100) : 0;
                $complete    = $progress === 100;
            ?>
            <div class="trophy-title-card <?= $complete ? 'platinum-earned' : '' ?> xbox-achieve-card">
                <div class="trophy-title-cover">
                    <?php if ($imgUrl): ?><img src="<?= htmlspecialchars($imgUrl) ?>" alt="<?= htmlspecialchars($name) ?>" loading="lazy">
                    <?php else: ?><div class="cover-placeholder small"><span><?= htmlspecialchars(substr($name,0,2)) ?></span></div><?php endif; ?>
                    <?php if ($complete): ?><div class="plat-badge">⭐</div><?php endif; ?>
                </div>
                <div class="trophy-title-info">
                    <h3 class="trophy-title-name"><?= htmlspecialchars($name) ?></h3>
                    <div class="progress-bar-wrap">
                        <div class="progress-bar xbox-progress"><div class="progress-fill xbox-fill" style="width:<?= $progress ?>%"></div></div>
                        <span class="progress-pct"><?= $progress ?>%</span>
                    </div>
                    <div class="trophy-counts">
                        <span class="tc" style="color:#9bf">🎖 <?= $earned ?>/<?= $total ?> conquistas</span>
                        <?php if ($gScoreTotal > 0): ?>
                        <span class="tc" style="color:#ffd700">⭐ <?= $gScore ?>/<?= $gScoreTotal ?> G</span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </section>
    <?php endif; ?>

</main>

<footer class="site-footer">
    <p>Game Tracker &bull; Projeto não oficial &bull; <a href="privacidade.php">Política de Privacidade</a><?php if ($psnConnected): ?> &bull; PSN expira em <span id="token-timer"><?= tokenTimeLeft() ?></span><?php endif; ?></p>
</footer>

<script src="assets/js/main.js"></script>
</body>
</html>
