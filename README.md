<div align="center">

# 💬 WhatsApp Floating Button

**Botão flutuante de WhatsApp — leve, responsivo, animado e sem plugins.**
**Floating WhatsApp button — lightweight, responsive, animated, plugin-free.**

[![License: MIT](https://img.shields.io/badge/license-MIT-25D366?style=flat-square)](LICENSE)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=flat-square&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=flat-square&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-Vanilla-F7DF1E?style=flat-square&logo=javascript&logoColor=black)
![WordPress Compatible](https://img.shields.io/badge/WordPress-Compatible-21759B?style=flat-square&logo=wordpress&logoColor=white)
![Zero Dependencies](https://img.shields.io/badge/dependencies-0-25D366?style=flat-square)
![Size](https://img.shields.io/badge/gzip-~3KB-25D366?style=flat-square)

[Demo](demo/index.html) · [Instalação](#-instalação) · [Configuração](#-configuração) · [Installation](#-installation-en) · [Configuration](#-configuration-en)

</div>

---

## 🇧🇷 Português

### Sobre o projeto

Um botão flutuante de WhatsApp para qualquer site — **um único arquivo `.js`**, sem
`jQuery`, sem CSS externo, sem chamadas para CDNs de terceiros além do próprio
WhatsApp. Foi desenhado pensando em **mobile primeiro**, já que a esmagadora
maioria dos acessos a sites institucionais e de vendas no Brasil vem de
celular.

O objetivo central deste projeto é simples:

> **Você não precisa de um plugin pesado só para ter um botão de WhatsApp flutuando no seu site.**

Plugins de "botão de WhatsApp" no WordPress costumam carregar dependências
inteiras (jQuery, bibliotecas de ícones, painéis de admin, chamadas para
servidores externos de analytics/upsell) para entregar, no fim das contas,
um `<a href="https://wa.me/...">` com CSS. Este projeto entrega exatamente
isso — e nada mais.

### Funcionalidades

- 📱 **Mobile-first** — alvo de toque de 56–62px, respeita `safe-area-inset`
  (notch/home indicator do iPhone).
- 🎯 **Flutuante e fixo** — canto inferior direito (ou esquerdo), configurável
  por atributo, com `z-index` alto para não ficar atrás de outros elementos.
- ✨ **Animado com propósito** — entrada com *bounce*, anel de pulso contínuo,
  hover no desktop e um balão de saudação que aparece após alguns segundos.
- 💬 **Mensagem pré-preenchida** — abre o WhatsApp (app ou Web) já com o texto
  configurado, via `wa.me`.
- ♿ **Acessível** — `aria-label`, foco visível por teclado, e respeita
  `prefers-reduced-motion` desabilitando animações quando o usuário pede.
- 🪶 **Extremamente leve** — script único, minificado + gzip ≈ 3 KB.
- 🔌 **Zero dependências** — nenhuma biblioteca externa, nenhuma chamada de
  rede além do link do WhatsApp.
- 🧩 **Compatível com qualquer stack** — HTML puro, WordPress (clássico,
  Elementor, Divi, Gutenberg), Shopify, landing pages estáticas, o que for.

### Como funciona

```mermaid
flowchart LR
    A[Visitante abre o site] --> B[Script injeta o botão flutuante]
    B --> C{Toca / clica no botão}
    C --> D[Abre wa.me com número e mensagem]
    D --> E{Dispositivo}
    E -->|Mobile| F[Abre o app do WhatsApp]
    E -->|Desktop| G[Abre o WhatsApp Web]
```

### Estrutura do repositório

```
whatsapp-floating-button/
├── whatsapp-floating-button.js       # Fonte legível (comentado)
├── whatsapp-floating-button.min.js   # Versão minificada para produção
├── demo/
│   └── index.html                    # Página de demonstração
├── wordpress/
│   ├── functions-snippet.php         # Snippet pronto (hooks nativos, sem classe)
│   └── child-theme-example/          # Child theme mínimo para temas que usam class{}
│       ├── style.css
│       ├── functions.php
│       └── assets/js/whatsapp-floating-button.min.js
├── LICENSE
├── CHANGELOG.md
└── README.md
```

### 🚀 Instalação

Não é necessário build, `npm install` ou qualquer ferramenta. É um script
que se auto-configura a partir dos atributos da própria tag `<script>`.

#### Opção 1 — HTML puro / qualquer site

Cole antes do `</body>`:

```html
<script
  src="whatsapp-floating-button.min.js"
  data-phone="5511999999999"
  data-message="Olá! Vim pelo site e gostaria de saber mais."
  data-greeting-text="Precisa de ajuda? Fale conosco! 👋"
  async
  defer
></script>
```

#### Opção 2 — WordPress, sem plugin (recomendado)

1. Suba o arquivo `whatsapp-floating-button.min.js` para
   `/wp-content/themes/seu-tema/assets/js/`.
2. Cole o conteúdo de [`wordpress/functions-snippet.php`](wordpress/functions-snippet.php)
   no `functions.php` do seu **tema filho** (ou em um plugin simples de
   snippets, como o WPCode).
3. Ajuste `data-phone` e `data-message` com seus dados.

Esse método usa apenas os hooks nativos do WordPress
(`wp_enqueue_scripts` e `script_loader_tag`) — nenhuma dependência nova é
adicionada ao seu site.

> ⚠️ **Deu erro `unexpected identifier "add_action", expecting "function"`?**
> Isso acontece quando o `functions.php` do seu tema organiza tudo dentro de
> uma `class { ... }` (comum em temas premium como Total, Avada, Enfold,
> Divi). Nesse caso **nunca edite o `functions.php` do tema original** — use
> um child theme. Veja o exemplo pronto em
> [`wordpress/child-theme-example/`](wordpress/child-theme-example/).

#### Opção 3 — WordPress via editor de HTML (sem tocar em código)

Se você já usa um plugin leve de "inserir scripts" (ex.: *Insert Headers and
Footers*, ou o campo *Rodapé* do seu tema/Elementor), cole o mesmo snippet da
**Opção 1** no rodapé do site. Nenhum plugin de "botão do WhatsApp" é
necessário.

### ⚙️ Configuração

Todas as opções são lidas dos atributos `data-*` da tag `<script>`:

| Atributo               | Padrão                                    | Descrição                                                        |
|-------------------------|--------------------------------------------|--------------------------------------------------------------------|
| `data-phone`            | *(obrigatório)*                            | Número com DDI + DDD, apenas dígitos. Ex.: `5511999999999`        |
| `data-message`          | `Olá! Vim pelo site...`                    | Mensagem pré-preenchida ao abrir a conversa                       |
| `data-position`         | `right`                                     | `right` ou `left`                                                  |
| `data-color`            | `#25D366`                                   | Cor primária do botão (gradiente)                                  |
| `data-color-dark`       | `#128C7E`                                   | Cor secundária do gradiente                                        |
| `data-greeting`         | `true`                                      | Exibe o balão de saudação (`true`/`false`)                        |
| `data-greeting-text`    | `Precisa de ajuda?...`                     | Texto do balão de saudação                                        |
| `data-greeting-delay`   | `2500`                                      | Tempo (ms) até o balão aparecer                                    |
| `data-greeting-autohide`| `0`                                         | Tempo (ms) até esconder sozinho (`0` = não esconde)                |
| `data-remember-close`   | `true`                                      | Não mostra o balão de novo na mesma sessão após fechado            |
| `data-badge`            | `true`                                      | Exibe o "pontinho" de notificação no botão                        |
| `data-bottom-offset`    | `20px`                                      | Distância da borda inferior da tela                                |
| `data-side-offset`      | `20px`                                      | Distância da lateral da tela                                       |
| `data-z-index`          | `999999`                                    | Camada de sobreposição (`z-index`)                                 |
| `data-aria-label`       | `Fale conosco pelo WhatsApp`               | Texto acessível para leitores de tela                              |

### Por que não usar um plugin pronto?

| | Plugin típico de "botão WhatsApp" | Este projeto |
|---|---|---|
| Dependências | jQuery, bibliotecas de ícones, admin UI | Nenhuma |
| Peso | Frequentemente 50–300 KB+ | ~3 KB (gzip) |
| Chamadas externas | Comuns (analytics, licença, upsell) | Nenhuma, além do `wa.me` |
| Manutenção | Precisa atualizar o plugin no WP | Um arquivo estático, você controla |
| Customização | Painel de admin limitado | CSS/JS aberto, edite o que quiser |
| Superfície de ataque | Maior (mais um plugin no site) | Mínima (um `<script>`) |

### Compatibilidade

Testado visualmente em Chrome, Safari (iOS), Firefox e Edge recentes.
Usa apenas recursos de CSS/JS amplamente suportados (Flexbox, `@keyframes`,
`env(safe-area-inset-*)`, `prefers-reduced-motion`), com *fallback* seguro em
navegadores mais antigos (o botão continua funcional mesmo sem as animações).

### Contribuindo

Pull requests são bem-vindos. Abra uma *issue* descrevendo a ideia antes de
enviar mudanças maiores.

### Licença

[MIT](LICENSE) — use livremente em projetos pessoais e comerciais.

---

## 🇺🇸 English

### About the project

A floating WhatsApp button for any website — **a single `.js` file**, no
jQuery, no external CSS, no third-party CDN calls beyond WhatsApp itself.
Built **mobile-first**, since the vast majority of traffic to business and
sales sites today comes from phones.

The core goal of this project is simple:

> **You don't need a heavy plugin just to have a floating WhatsApp button on your site.**

Typical WordPress "WhatsApp button" plugins tend to load entire dependency
chains (jQuery, icon libraries, admin panels, calls to external
analytics/upsell servers) to ultimately deliver a single
`<a href="https://wa.me/...">` with some CSS. This project delivers exactly
that — and nothing more.

### Features

- 📱 **Mobile-first** — 56–62px tap target, respects `safe-area-inset`
  (iPhone notch/home indicator).
- 🎯 **Floating & fixed** — bottom-right (or left) corner, configurable via
  attribute, with a high `z-index` so it stays above other elements.
- ✨ **Purposeful animation** — bounce-in entrance, continuous pulse ring,
  desktop hover state, and a greeting bubble that appears after a short
  delay.
- 💬 **Pre-filled message** — opens WhatsApp (app or Web) with your
  configured text via `wa.me`.
- ♿ **Accessible** — `aria-label`, visible keyboard focus, and honors
  `prefers-reduced-motion` by disabling animations when requested.
- 🪶 **Extremely lightweight** — single script, minified + gzip ≈ 3 KB.
- 🔌 **Zero dependencies** — no external libraries, no network calls besides
  the WhatsApp link itself.
- 🧩 **Works anywhere** — plain HTML, WordPress (classic, Elementor, Divi,
  Gutenberg), Shopify, static landing pages, you name it.

### 🚀 Installation (EN)

No build step, no `npm install`, no tooling required. The script
self-configures from the attributes on its own `<script>` tag.

#### Option 1 — Plain HTML / any site

Paste before `</body>`:

```html
<script
  src="whatsapp-floating-button.min.js"
  data-phone="5511999999999"
  data-message="Hi! I found your site and would like more info."
  data-greeting-text="Need help? Chat with us! 👋"
  async
  defer
></script>
```

#### Option 2 — WordPress, no plugin (recommended)

1. Upload `whatsapp-floating-button.min.js` to
   `/wp-content/themes/your-theme/assets/js/`.
2. Paste the contents of [`wordpress/functions-snippet.php`](wordpress/functions-snippet.php)
   into your **child theme**'s `functions.php` (or a lightweight snippets
   plugin such as WPCode).
3. Update `data-phone` and `data-message` with your own values.

This method relies only on native WordPress hooks (`wp_enqueue_scripts` and
`script_loader_tag`) — no new dependency is added to your site.

> ⚠️ **Getting `unexpected identifier "add_action", expecting "function"`?**
> This happens when your theme's `functions.php` wraps everything inside a
> `class { ... }` (common in premium themes like Total, Avada, Enfold,
> Divi). In that case **never edit the parent theme's `functions.php`** —
> use a child theme instead. A ready-to-use example lives in
> [`wordpress/child-theme-example/`](wordpress/child-theme-example/).

#### Option 3 — WordPress via a "custom scripts" field

If you already use a lightweight "insert scripts" plugin (e.g. *Insert
Headers and Footers*, or your theme's/Elementor's footer field), paste the
same snippet from **Option 1** into the site footer. No "WhatsApp button"
plugin required.

### ⚙️ Configuration (EN)

All options are read from `data-*` attributes on the `<script>` tag —
see the [Portuguese configuration table](#️-configuração) above for the full
reference (attribute names are identical in both languages).

### Compatibility

Visually tested on recent Chrome, Safari (iOS), Firefox, and Edge. Uses only
widely supported CSS/JS features (Flexbox, `@keyframes`,
`env(safe-area-inset-*)`, `prefers-reduced-motion`), with a safe fallback on
older browsers (the button remains fully functional even without the
animations).

### License

[MIT](LICENSE) — free for personal and commercial use.

---

<div align="center">

<img src="https://bru.ia.br/001_repo_external/og-image.webp" width="72" style="border-radius:50%" alt="Bruno Goulart"/>

**Bruno Goulart** — Full Stack Developer & AI Automation Specialist
[brunogoulart.com.br](https://brunogoulart.com.br) · [GitHub](https://github.com/brunopelatieri) · [bru.ia.br](https://bru.ia.br)

</div>
