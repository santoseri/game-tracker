# 🎮 Game Tracker — PSN + Xbox

> Dashboard unificado para acompanhar seus jogos, troféus e conquistas da **PlayStation Network** e **Xbox Live**.

![PHP](https://img.shields.io/badge/PHP-7.4+-777BB4?style=flat-square&logo=php&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)
![Status](https://img.shields.io/badge/Status-Em%20desenvolvimento-yellow?style=flat-square)

> ⚠️ **Projeto não oficial.** Sem vínculo com Sony Interactive Entertainment ou Microsoft Corporation.

---

## 📸 Funcionalidades

- 🔐 Autenticação PSN via token NPSSO (sem armazenar senha)
- 🔐 Autenticação Xbox via [OpenXBL](https://xbl.io) (chave de API gratuita)
- 🔄 Refresh automático do token PSN
- 🎮 Jogos recentes com tempo de jogo e data da última sessão
- 🏆 Troféus PSN por jogo com progresso (Platinum, Gold, Silver, Bronze)
- 🎖 Conquistas Xbox por jogo com progresso e Gamerscore
- 👤 Perfil unificado das duas plataformas no mesmo dashboard
- 🌑 Visual dark theme inspirado no PlayStation
- 🔒 Política de Privacidade e conformidade com LGPD

---

## 📁 Estrutura do Projeto

```
game-tracker/
├── index.php              # Tela inicial — login PSN e Xbox
├── auth.php               # Autenticação PSN (troca NPSSO → access token)
├── xbox_auth.php          # Autenticação Xbox (valida chave OpenXBL)
├── dashboard.php          # Dashboard unificado
├── logout.php             # Encerra sessão PSN
├── xbox_logout.php        # Encerra sessão Xbox
├── privacidade.php        # Política de Privacidade
├── includes/
│   ├── token.php          # Refresh automático do token PSN
│   ├── psn_api.php        # Wrapper da PSN API
│   └── xbox_api.php       # Wrapper da Xbox API (OpenXBL)
└── assets/
    ├── css/style.css      # Estilos (dark theme PlayStation)
    └── js/main.js         # JavaScript (contador, animações, timer)
```

---

## ⚙️ Requisitos

- PHP **7.4** ou superior
- Extensão **cURL** habilitada
- Extensão **JSON** habilitada
- Servidor web (Apache, Nginx, XAMPP, Laragon etc.)
- Conexão com a internet

---

## 🚀 Instalação

### 1. Clone o repositório

```bash
git clone https://github.com/seu-usuario/game-tracker.git
cd game-tracker
```

### 2. Configure o servidor

**XAMPP / Laragon (local):**
```
Copie a pasta para htdocs/ (XAMPP) ou www/ (Laragon)
Acesse http://localhost/game-tracker
```

**Servidor de produção:**
```
Faça upload via FTP ou Git
Use HTTPS obrigatoriamente
```

> Nenhuma configuração adicional necessária. O projeto não usa banco de dados.

---

## 🔑 Como obter as credenciais

### PlayStation Network — Token NPSSO

1. Faça login em [playstation.com](https://www.playstation.com)
2. Na mesma aba, acesse: `https://ca.account.sony.com/api/v1/ssocookie`
3. Copie apenas os **64 caracteres** do valor de `npsso`
4. Cole no formulário PSN do Game Tracker

> O token expira em algumas horas. O sistema renova automaticamente via `refresh_token`.

### Xbox Live — Chave OpenXBL

1. Acesse [xbl.io/auth](https://xbl.io/auth) e faça login com sua conta Microsoft
2. Clique no seu **nome de usuário** → **Profile**
3. Em **API Keys**, crie uma nova chave
4. Cole no formulário Xbox do Game Tracker

> O plano gratuito permite **500 requisições/dia**.

---

## 🔒 Segurança e Privacidade

| O que fazemos | O que NÃO fazemos |
|---|---|
| ✅ Tokens apenas na sessão PHP | ❌ Armazenar senhas |
| ✅ Sessões com expiração automática | ❌ Salvar dados em banco |
| ✅ Renovação automática de token | ❌ Compartilhar dados com terceiros |
| ✅ HTTPS em produção | ❌ Cookies de rastreamento |

---

## 🌐 Deploy em Produção

### .htaccess (Apache)

```apache
# Forçar HTTPS
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

# Proteger pasta includes
<Directory "includes">
    Require all denied
</Directory>
```

### Antes do deploy, remova os arquivos de debug:

```bash
rm debug_psn*.php
```

---

## 📡 APIs Utilizadas

### PSN (não oficial)

| Endpoint | Uso |
|---|---|
| `ca.account.sony.com/api/authz/v3/oauth/authorize` | Authorization code |
| `ca.account.sony.com/api/authz/v3/oauth/token` | Access / refresh token |
| `m.np.playstation.com/api/userProfile/v1/...` | Perfil |
| `m.np.playstation.com/api/gamelist/v2/...` | Jogos recentes |
| `m.np.playstation.com/api/trophy/v1/...` | Troféus |

### Xbox via OpenXBL

| Endpoint | Uso |
|---|---|
| `xbl.io/api/v2/account` | Perfil |
| `xbl.io/api/v2/player/titleHistory` | Jogos recentes |
| `xbl.io/api/v2/achievements` | Conquistas |

---

## 🛠 Problemas Comuns

**Token NPSSO inválido**
→ Gere um novo token — expira em poucas horas. Copie apenas os 64 caracteres sem aspas.

**Erro SSL em localhost**
→ Normal. O projeto desativa verificação SSL automaticamente em ambiente local.

**Chave OpenXBL inválida**
→ Verifique em xbl.io → Profile → API Keys. Limite gratuito: 500 req/dia.

---

## 🤝 Contribuindo

1. Fork o projeto
2. Crie sua branch: `git checkout -b feature/nova-funcionalidade`
3. Commit: `git commit -m 'feat: descrição da mudança'`
4. Push: `git push origin feature/nova-funcionalidade`
5. Abra um Pull Request

---

## 📄 Licença

MIT License — veja [LICENSE](LICENSE) para detalhes.

---

## ⚠️ Aviso Legal

Projeto não oficial, sem vínculo com Sony ou Microsoft. "PlayStation", "PSN", "Xbox" são marcas registradas de seus respectivos proprietários. Use por sua conta e risco.
