# Como instalar o botão flutuante de WhatsApp no WordPress

Este tutorial cobre **4 formas de instalar**, da mais simples para a mais
avançada. **Nenhuma delas usa child theme.** Escolha UMA:

| Método | Quando usar | Precisa de FTP/Gerenciador de Arquivos? | Sobrevive a atualização do tema? |
|---|---|---|---|
| [1. Widget de HTML](#método-1--widget-de-html-personalizado-recomendado) | **Tente este primeiro** | ❌ Não | ✅ Sim |
| [2. mu-plugin pronto](#método-2--mu-plugin-pronto-mais-robusto) | Sem área de widget utilizável, e você tem acesso a FTP | ✅ Sim | ✅ Sim |
| [3. Editar footer.php](#método-3--editar-o-footerphp-do-tema) | Sem widget e sem FTP, só o editor de arquivos do wp-admin | ❌ Não | ⚠️ **Não** (veja aviso) |
| [4. Plugin de snippets](#método-4--último-recurso-plugin-leve-de-snippets) | Tema com editor de site completo (FSE), sem `footer.php` acessível | ❌ Não | ✅ Sim |

Dois arquivos deste pacote são usados, dependendo do método escolhido:

- **`whatsapp-floating-button-embed.html`** — bloco único (HTML+CSS+JS),
  usado nos Métodos 1, 3 e 4.
- **`wafb-mu-plugin.php`** — já pronto, usado no Método 2.

---

## Antes de começar: qual arquivo editar

### Se for usar o Método 1, 3 ou 4 → edite `whatsapp-floating-button-embed.html`

Abra em qualquer editor de texto (Bloco de Notas, VS Code, Notepad++) e
troque os valores dentro do bloco `CONFIGURAÇÃO`, logo no topo do
`<script>`:

```js
var cfg = {
  phone: '5511999999999',            // ← troque pelo seu número (DDI+DDD+número, só dígitos)
  message: 'Olá! Vim pelo site e gostaria de saber mais.',   // ← sua mensagem
  greetingText: 'Precisa de ajuda? Fale conosco! 👋',        // ← texto do balão
  ...
};
```

Depois de editar, **copie o arquivo inteiro** (Ctrl+A, Ctrl+C) — é isso que
você vai colar no widget ou no `footer.php`.

### Se for usar o Método 2 → edite `wafb-mu-plugin.php`

Esse arquivo **já vem pronto**, com o mesmo código, só que organizado
diferente por precisar rodar dentro do PHP do WordPress. Abra-o e troque
só estas três linhas, marcadas com `EDITE AQUI`:

```php
$phone         = '5511999999999'; // EDITE AQUI
$message       = 'Olá! Vim pelo site e gostaria de saber mais.'; // EDITE AQUI
$greeting_text = 'Precisa de ajuda? Fale conosco! 👋';
```

> 💡 Quer mudar cor, posição (esquerda/direita) ou outras opções além de
> telefone/mensagem? Elas estão mais abaixo no mesmo arquivo, dentro do
> objeto `cfg` do JavaScript (dentro da tag `<script>`) — use a
> [tabela de personalização](#personalização-rápida) no fim deste
> tutorial; as chaves são as mesmas em ambos os arquivos.

---

## Método 1 — Widget de HTML Personalizado (recomendado)

O mais simples e mais seguro: widgets ficam salvos no banco de dados do
WordPress, então **sobrevivem a qualquer atualização de tema** — ao
contrário de editar arquivos do tema diretamente. Não precisa de FTP.

### Passo a passo

1. No painel, vá em **Aparência → Widgets**.
2. Procure uma área chamada **"Rodapé"**, **"Footer"** ou parecido na
   lista de áreas de widget do seu tema (temas como o Total geralmente têm
   várias áreas de rodapé, ex.: "Footer Column 1", "Footer Widget Area").
   - Se seu tema usa o **Editor de Site completo (FSE)** ou não tem áreas
     de widget clássicas, pule para o [Método 2](#método-2--mu-plugin-pronto-mais-robusto)
     (se tiver FTP) ou o [Método 4](#método-4--último-recurso-plugin-leve-de-snippets)
     (se não tiver).
3. Clique em **"Adicionar bloco"** (ou "+") dentro dessa área e procure por
   **"HTML Personalizado"** (em inglês: *Custom HTML*).
4. Cole o conteúdo inteiro do `whatsapp-floating-button-embed.html` (já
   editado com seus dados) dentro da caixa de texto do widget.
5. Clique em **"Atualizar"** / **"Publicar"**.
6. Abra o site (de preferência em uma aba anônima) e confira o botão no
   canto inferior da tela.

> 💡 **Dica:** não importa em qual área de widget você cole — mesmo que a
> área não apareça visualmente no layout (algumas áreas de rodapé "escondidas"
> ainda são renderizadas no HTML da página), o botão vai flutuar por cima de
> tudo por causa do `position: fixed` no CSS. Se colar e não aparecer nada,
> tente uma área de widget diferente.

---

## Método 2 — mu-plugin pronto (mais robusto)

Use este método se seu tema **não tem área de widget utilizável** e você
tem acesso a **FTP ou Gerenciador de Arquivos** do seu painel de
hospedagem (cPanel, Hostinger, etc.). É a opção mais robusta de todas:
não depende do tema, nunca é sobrescrita em atualizações, e não precisa
de nenhum plugin instalado.

### Passo a passo

1. Edite `wafb-mu-plugin.php` como explicado [acima](#se-for-usar-o-método-2--edite-wafb-mu-pluginphp).
2. Conecte no seu site via FTP (ex.: FileZilla) ou abra o Gerenciador de
   Arquivos do painel de hospedagem.
3. Vá até a pasta `wp-content/`. Se **não existir** uma pasta chamada
   `mu-plugins`, crie uma (o nome precisa ser exatamente esse).
4. Envie o arquivo `wafb-mu-plugin.php` para dentro de
   `wp-content/mu-plugins/`.
5. Pronto — não precisa ativar nada. Arquivos dentro de `mu-plugins`
   ("must-use plugins") rodam automaticamente em 100% das páginas, sempre,
   e nem aparecem na lista de plugins do painel.
6. Recarregue o site e confira o botão.

### Por que esse é o método mais robusto

- **Não é sobrescrito quando o tema é atualizado** — porque não é um
  arquivo do tema.
- **Nunca cai dentro de uma `class { ... }` de tema** — porque é um
  arquivo PHP totalmente independente, isso resolve de vez o erro
  `unexpected identifier "add_action", expecting "function"` que
  aconteceu quando o snippet foi colado dentro do `functions.php` do
  Total.
- **Não precisa de plugin nenhum instalado/ativado.**

A única exigência é ter acesso a FTP ou Gerenciador de Arquivos — se você
não tiver, use o Método 1 (se seu tema tiver widget) ou o Método 4.

---

## Método 3 — Editar o footer.php do tema

Use este método **apenas se** as opções acima não servirem (sem área de
widget utilizável **e** sem acesso a FTP) — porque este método tem o
maior risco de manutenção dos quatro.

> ⚠️ **Aviso importante:** editar `footer.php` diretamente no tema
> **original** (não um child theme) significa que, na próxima vez que o
> tema for **atualizado**, o arquivo será **substituído** e sua edição
> será **perdida**. Isso é aceitável se você:
> - atualiza o tema raramente, ou
> - guarda uma cópia deste snippet à mão para colar de novo depois de cada
>   atualização.
>
> Se isso for um problema, prefira o **Método 1** ou o **Método 2**.

### Passo a passo

1. Vá em **Aparência → Editor de arquivos do tema** (em inglês:
   *Theme File Editor*). Se essa opção não aparecer no menu, seu
   hospedeiro pode ter desabilitado por segurança — nesse caso você
   precisará de FTP/Gerenciador de Arquivos mesmo, e o Método 2 é
   estritamente melhor (mesmo esforço, sem o risco de perda).
2. No canto direito, confirme que está editando o tema certo (o tema ativo
   principal, não um child theme).
3. Na lista de arquivos, clique em **`footer.php`**.
4. **Antes de editar, copie todo o conteúdo do arquivo e salve em um lugar
   seguro** (bloco de notas) — é o seu backup, caso algo dê errado.
5. Cole o conteúdo do `whatsapp-floating-button-embed.html` (já editado
   com seus dados) **logo antes** da tag `</body>`. Se o `footer.php` do
   seu tema não tiver a tag `</body>` (alguns temas colocam isso em outro
   arquivo, como `header.php` ou um arquivo próprio de estrutura), cole no
   final do arquivo mesmo — funciona igual.
6. Clique em **"Atualizar arquivo"**.
7. Recarregue o site e confira o botão.

---

## Método 4 — Último recurso: plugin leve de snippets

Use isto só se:
- seu tema usa o **Editor de Site completo (Full Site Editing / FSE)** e
  não tem `footer.php` nem áreas de widget clássicas acessíveis, **e**
- você não tem acesso a FTP/Gerenciador de Arquivos para usar o Método 2.

Recomendo o **WPCode** — não é um "plugin de botão de WhatsApp" (que
costuma vir cheio de opções, upsell e peso desnecessário); é só um
gerenciador de snippets, leve (poucos KB), usado apenas para colar o
mesmo código que você já tem.

### Passo a passo

1. **Plugins → Adicionar novo** → busque **"WPCode"** → **Instalar** →
   **Ativar**.
2. **Code Snippets → Adicionar novo**.
3. Dê um nome (ex.: "WhatsApp Floating Button").
4. Tipo de código: **HTML Snippet**.
5. Cole o conteúdo inteiro do `whatsapp-floating-button-embed.html` (já
   editado com seus dados).
6. Em **"Insertion"** (local de inserção), escolha **"Site Wide Footer"**
   (ou "Frontend Footer" — o nome varia por versão).
7. Ative o toggle **"Inactive → Active"** no topo da página e clique em
   **Salvar/Atualizar**.

Isso resolve até para temas mais complexos, porque o WPCode injeta o
código diretamente no `wp_footer` do WordPress, sem depender da estrutura
interna do tema.

---

## Troubleshooting

**O botão não aparece depois de colar:**
- Confirme que colou o bloco **inteiro**, incluindo as tags `<script>` e
  `</script>`.
- Abra o Console do navegador (F12 → aba "Console") e veja se aparece
  algum erro em vermelho — normalmente indica que só parte do código foi
  colada.
- Limpe o cache do site (se usar plugin de cache tipo WP Rocket, W3 Total
  Cache, ou cache do próprio hospedeiro/CDN).

**O botão aparece duas vezes:**
- Você colou o snippet em mais de um lugar (ex.: no widget **e** no
  footer.php). O código já tem uma proteção (`window.__wafbInitialized`)
  que evita isso na mesma página, mas remova a duplicata mesmo assim para
  não confundir no futuro.

**Erro de PHP tipo `unexpected identifier, expecting "function"`:**
- Isso só acontece se você colar **código PHP com `add_action`/`add_filter`
  soltos** dentro de um arquivo de tema que organiza tudo em uma
  `class { ... }` (foi o que aconteceu com o tema Total). Nenhum dos 4
  métodos deste tutorial tem esse problema: os Métodos 1, 3 e 4 colam
  apenas HTML/JS (sem PHP nenhum), e o Método 2 usa um arquivo PHP
  totalmente isolado, fora de qualquer classe de tema.

**No Método 3, o WordPress mostra "As mudanças foram desfeitas devido a
um erro" ao salvar:**
- Confirme que colou o snippet **fora** de qualquer `<?php ... ?>` do
  arquivo (o conteúdo do `whatsapp-floating-button-embed.html` é HTML/JS
  puro, não deve ficar dentro de tags PHP). Se o erro persistir, use o
  Método 2 — ele evita esse problema por completo.

---

## Personalização rápida

Todas as opções abaixo existem **nos dois arquivos** — como chaves do
objeto `cfg` (JavaScript) dentro do `<script>`, seja no
`whatsapp-floating-button-embed.html` ou dentro do `wafb-mu-plugin.php`.
No mu-plugin, apenas `phone`, `message` e `greetingText` foram elevados a
variáveis PHP separadas no topo do arquivo para facilitar; as demais
ficam direto no objeto `cfg`, um pouco mais abaixo no mesmo arquivo.

| Chave | Padrão | O que faz |
|---|---|---|
| `phone` | *(obrigatório)* | Número com DDI + DDD, só dígitos |
| `message` | `Olá! Vim pelo site...` | Mensagem pré-preenchida |
| `position` | `right` | `right` ou `left` |
| `color` / `colorDark` | `#25D366` / `#128C7E` | Cores do gradiente do botão |
| `greeting` | `true` | Mostra o balão de saudação |
| `greetingText` | `Precisa de ajuda?...` | Texto do balão |
| `greetingDelay` | `2500` | Tempo (ms) até o balão aparecer |
| `greetingAutoHide` | `0` | Tempo (ms) até esconder sozinho (`0` = não esconde) |
| `rememberClose` | `true` | Não repete o balão na mesma sessão após fechado |
| `badge` | `true` | Pontinho de notificação no botão |
| `bottomOffset` / `sideOffset` | `20px` | Distância das bordas da tela |
| `zIndex` | `999999` | Camada de sobreposição |
