# Changelog

Todas as mudanças notáveis deste projeto são documentadas aqui.
Formato baseado em [Keep a Changelog](https://keepachangelog.com/pt-BR/1.0.0/).

## [1.1.0] - 2026-07-21

### Corrigido
- `wordpress/functions-snippet.php`: reescrito usando closures direto nos
  hooks (`add_action`/`add_filter`) em vez de `function_exists()` +
  declaração nomeada, eliminando o risco de o snippet ser colado
  acidentalmente dentro do corpo de uma `class { ... }` de tema e quebrar
  com `unexpected identifier "add_action", expecting "function"`.

### Adicionado
- `wordpress/child-theme-example/`: child theme mínimo e genérico
  (`style.css` + `functions.php`) para sites que usam temas premium que
  organizam `functions.php` dentro de uma classe (Total, Avada, Enfold,
  Divi, entre outros).
- Nota de troubleshooting no README (PT-BR e EN) sobre o erro de escopo de
  classe e como resolvê-lo com um child theme.

## [1.0.0] - 2026-07-21

### Adicionado
- Primeira versão pública: `whatsapp-floating-button.js` (fonte + minificado),
  página de demo, snippet de integração WordPress e README bilíngue.
