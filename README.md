# PSN Tracker 🎮

Dashboard PHP para visualizar seus jogos e troféus da PlayStation Network.

## Requisitos

- PHP 7.4+
- Extensão `curl` habilitada
- Extensão `json` habilitada

## Estrutura

```
psn-tracker/
├── index.php           # Tela de login (inserção do token NPSSO)
├── auth.php            # Troca do NPSSO pelo access token
├── dashboard.php       # Dashboard principal (jogos e troféus)
├── logout.php          # Encerra a sessão
├── includes/
│   └── psn_api.php     # Funções wrapper da PSN API
└── assets/
    ├── css/style.css   # Estilo visual PlayStation
    └── js/main.js      # JavaScript do frontend
```

## Como usar

1. Clone ou baixe o projeto para sua pasta web (ex: `htdocs` ou `www`)
2. Acesse `index.php` no navegador
3. Obtenha seu token NPSSO:
   - Faça login em [playstation.com](https://www.playstation.com)
   - Acesse: https://ca.account.sony.com/api/v1/ssocookie
   - Copie o valor do campo `npsso`
4. Cole o token no formulário e clique em **CONECTAR**

## Funcionalidades

- 🔐 Autenticação via token NPSSO (sem armazenar senha)
- 🎮 Listagem de jogos recentes com capa, tempo jogado e última sessão
- 🏆 Lista de troféus por jogo com progresso e contagem por tipo
- 📊 Resumo geral de troféus (Platinum, Gold, Silver, Bronze, Nível)
- 🎨 Visual dark theme inspirado no PlayStation

## Segurança

- O token NPSSO e o access token ficam apenas na sessão PHP (memória do servidor)
- Nenhuma senha é armazenada
- O token expira automaticamente após algumas horas
- Sempre use HTTPS em produção

## Notas

A PSN API não é oficial e pode sofrer alterações pela Sony. O projeto usa os mesmos
endpoints que apps de terceiros como PSDLE e PSNProfiles.
