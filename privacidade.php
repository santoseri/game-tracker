<?php
$currentYear = date('Y');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PSN Tracker — Política de Privacidade</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Share+Tech+Mono&family=Exo+2:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        .legal-page { max-width: 780px; margin: 0 auto; padding: 48px 24px; position: relative; z-index: 1; }
        .legal-back { display: inline-flex; align-items: center; gap: 8px; font-family: var(--font-head); font-size: .75rem; letter-spacing: 3px; color: var(--text-muted); margin-bottom: 40px; transition: color .2s; }
        .legal-back:hover { color: var(--psn-cyan); text-shadow: none; }
        .legal-title { font-family: var(--font-head); font-size: 2rem; font-weight: 700; letter-spacing: 3px; color: #fff; margin-bottom: 8px; }
        .legal-updated { font-family: var(--font-mono); font-size: .75rem; color: var(--text-muted); margin-bottom: 40px; }
        .legal-section { margin-bottom: 36px; }
        .legal-section h2 { font-family: var(--font-head); font-size: 1rem; letter-spacing: 3px; color: var(--psn-cyan); margin-bottom: 14px; padding-bottom: 8px; border-bottom: 1px solid var(--border); }
        .legal-section p { font-size: .9rem; color: var(--text-muted); line-height: 1.8; margin-bottom: 12px; }
        .legal-section ul { list-style: none; padding: 0; margin-bottom: 12px; }
        .legal-section ul li { font-size: .9rem; color: var(--text-muted); line-height: 1.8; padding-left: 16px; position: relative; }
        .legal-section ul li::before { content: '—'; position: absolute; left: 0; color: var(--psn-blue); }
        .highlight-box { background: rgba(0,112,209,.08); border: 1px solid rgba(0,112,209,.25); border-left: 3px solid var(--psn-blue); border-radius: 2px; padding: 16px 20px; margin-bottom: 16px; }
        .highlight-box p { margin: 0; color: var(--text-primary); }
        .warning-box { background: rgba(255,170,0,.06); border: 1px solid rgba(255,170,0,.2); border-left: 3px solid #ffaa00; border-radius: 2px; padding: 16px 20px; margin-bottom: 16px; }
        .warning-box p { margin: 0; color: #ffcc55; }
        .legal-divider { height: 1px; background: linear-gradient(90deg, transparent, var(--border), transparent); margin: 40px 0; }
    </style>
</head>
<body>
    <div class="bg-grid"></div>

    <div class="legal-page">
        <a href="index.php" class="legal-back">← VOLTAR</a>

        <h1 class="legal-title">POLÍTICA DE PRIVACIDADE</h1>
        <p class="legal-updated">Última atualização: <?= date('d/m/Y') ?> &bull; PSN Tracker</p>

        <div class="highlight-box">
            <p>⚠ PSN Tracker é um projeto <strong>não oficial</strong>, sem qualquer vínculo com a Sony Interactive Entertainment LLC ou a PlayStation Network. "PlayStation", "PSN" e logos relacionados são marcas registradas da Sony.</p>
        </div>

        <div class="legal-section">
            <h2>01 — O QUE COLETAMOS</h2>
            <p>PSN Tracker coleta o mínimo necessário para funcionar:</p>
            <ul>
                <li>O <strong>token NPSSO</strong> que você fornece voluntariamente — usado apenas para autenticar com a API da Sony durante a sessão</li>
                <li>O <strong>access token</strong> temporário obtido da Sony — armazenado apenas na sessão PHP do servidor</li>
                <li>Dados do seu perfil PSN obtidos via API: nome de usuário, avatar, jogos recentes, troféus</li>
            </ul>
        </div>

        <div class="legal-section">
            <h2>02 — O QUE NÃO FAZEMOS</h2>
            <div class="highlight-box">
                <p>✓ Não armazenamos sua senha da PSN<br>
                   ✓ Não salvamos seus dados em banco de dados<br>
                   ✓ Não compartilhamos seus dados com terceiros<br>
                   ✓ Não utilizamos cookies de rastreamento<br>
                   ✓ Não exibimos anúncios</p>
            </div>
        </div>

        <div class="legal-section">
            <h2>03 — COMO SEUS DADOS SÃO USADOS</h2>
            <p>Seus dados são usados exclusivamente para exibir informações do seu perfil PSN na interface do PSN Tracker. Nenhuma informação é persistida após o encerramento da sua sessão.</p>
            <p>A sessão PHP expira automaticamente após algumas horas ou quando você clica em "Sair". Ao encerrar a sessão, todos os tokens são destruídos do servidor.</p>
        </div>

        <div class="legal-section">
            <h2>04 — TOKEN NPSSO</h2>
            <p>O token NPSSO é uma chave de autenticação gerada pela Sony que concede acesso temporário à sua conta PSN. Algumas informações importantes:</p>
            <ul>
                <li>O token é válido por poucas horas e expira automaticamente</li>
                <li>Ele é transmitido de forma segura via HTTPS</li>
                <li>Não armazenamos o token NPSSO após a troca pelo access token</li>
                <li>O access token é armazenado apenas na memória da sessão do servidor</li>
            </ul>
            <div class="warning-box">
                <p>⚠ Nunca compartilhe seu token NPSSO com outros serviços ou pessoas. Ele concede acesso temporário à sua conta PSN.</p>
            </div>
        </div>

        <div class="legal-section">
            <h2>05 — SEGURANÇA</h2>
            <p>Adotamos as seguintes medidas para proteger seus dados:</p>
            <ul>
                <li>Comunicação exclusivamente via HTTPS</li>
                <li>Tokens armazenados apenas em sessões server-side (não expostos ao navegador)</li>
                <li>Sessões com tempo de expiração automático</li>
                <li>Nenhum dado gravado em disco ou banco de dados</li>
            </ul>
        </div>

        <div class="legal-section">
            <h2>06 — SEUS DIREITOS (LGPD)</h2>
            <p>Conforme a Lei Geral de Proteção de Dados (Lei nº 13.709/2018), você tem direito a:</p>
            <ul>
                <li><strong>Acesso</strong> — saber quais dados processamos sobre você</li>
                <li><strong>Exclusão</strong> — encerrar a sessão a qualquer momento apagando todos os dados</li>
                <li><strong>Portabilidade</strong> — seus dados vêm da Sony e podem ser acessados diretamente na PlayStation Network</li>
                <li><strong>Revogação</strong> — basta clicar em "Sair" para encerrar o acesso imediatamente</li>
            </ul>
            <p>Como não armazenamos dados permanentemente, encerrar sua sessão é suficiente para remover completamente qualquer dado do nosso servidor.</p>
        </div>

        <div class="legal-section">
            <h2>07 — API DA PLAYSTATION NETWORK</h2>
            <p>PSN Tracker acessa a API não oficial da PlayStation Network para obter dados do seu perfil. Esta API não é disponibilizada publicamente pela Sony e seu uso está sujeito aos <a href="https://www.playstation.com/pt-br/legal/psn-terms-of-service/" target="_blank">Termos de Serviço da PSN</a>.</p>
            <div class="warning-box">
                <p>⚠ O uso desta aplicação pode estar em conflito com os Termos de Serviço da Sony. Use por sua conta e risco.</p>
            </div>
        </div>

        <div class="legal-section">
            <h2>08 — ALTERAÇÕES NESTA POLÍTICA</h2>
            <p>Esta política pode ser atualizada a qualquer momento. A data de última atualização sempre estará visível no topo desta página.</p>
        </div>

        <div class="legal-section">
            <h2>09 — CONTATO</h2>
            <p>Dúvidas sobre privacidade ou proteção de dados? Entre em contato pelo repositório do projeto ou pelo e-mail do desenvolvedor.</p>
        </div>

        <div class="legal-divider"></div>
        <p style="text-align:center; font-family: var(--font-mono); font-size: .7rem; color: var(--text-dim);">
            PSN Tracker &copy; <?= $currentYear ?> &bull; Projeto não oficial &bull; Sem vínculo com Sony Interactive Entertainment
        </p>
    </div>
</body>
</html>
