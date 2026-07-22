<?php
/**
 * WhatsApp Floating Button — mu-plugin
 * ------------------------------------------------------------------
 * Como instalar:
 * 1. Edite as duas linhas marcadas com "EDITE AQUI" logo abaixo.
 * 2. Envie este arquivo (sem alterar o nome) para a pasta:
 *      wp-content/mu-plugins/
 *    (crie a pasta "mu-plugins" se ela não existir, via FTP ou
 *    Gerenciador de Arquivos do seu painel de hospedagem).
 * 3. Pronto. Não precisa ativar nada — arquivos em mu-plugins rodam
 *    automaticamente em 100% das páginas, sempre, sem aparecer na
 *    lista de plugins.
 *
 * Por que este método é o mais robusto:
 * - Não é sobrescrito quando o tema é atualizado (não é um arquivo do tema).
 * - Nunca cai dentro de uma `class { ... }` de tema (é um arquivo isolado),
 *   então não sofre o erro "unexpected identifier, expecting function".
 * - Não depende de nenhum plugin instalado/ativado.
 *
 * Repositório: https://github.com/brunopelatieri/whatsapp-floating-button
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_footer', function () {
	$phone         = '5511999999999'; // EDITE AQUI — DDI + DDD + número, só dígitos
	$message       = 'Olá! Vim pelo site e gostaria de saber mais.'; // EDITE AQUI
	$greeting_text = 'Precisa de ajuda? Fale conosco! 👋';
	?>
	<script>
	(function () {
		'use strict';
		if (window.__wafbInitialized) return;
		window.__wafbInitialized = true;

		var cfg = {
			phone: '<?php echo esc_js( $phone ); ?>',
			message: '<?php echo esc_js( $message ); ?>',
			position: 'right',
			color: '#25D366',
			colorDark: '#128C7E',
			greeting: true,
			greetingText: '<?php echo esc_js( $greeting_text ); ?>',
			greetingDelay: 2500,
			greetingAutoHide: 0,
			rememberClose: true,
			badge: true,
			bottomOffset: '20px',
			sideOffset: '20px',
			zIndex: '999999',
			ariaLabel: 'Fale conosco pelo WhatsApp'
		};

		if (!cfg.phone) return;

		var cleanPhone = String(cfg.phone).replace(/\D/g, '');
		var waLink = 'https://wa.me/' + cleanPhone + (cfg.message ? '?text=' + encodeURIComponent(cfg.message) : '');
		var STORAGE_KEY = 'wafb_greeting_closed';
		var side = cfg.position === 'left' ? 'left' : 'right';

		var css = ''
			+ '.wafb-container{position:fixed;' + side + ':0;bottom:0;margin:' + cfg.bottomOffset + ' ' + cfg.sideOffset + ';'
			+ 'z-index:' + cfg.zIndex + ';display:flex;flex-direction:column;align-items:' + (side === 'right' ? 'flex-end' : 'flex-start') + ';'
			+ 'gap:12px;font-family:-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,Helvetica,Arial,sans-serif;'
			+ 'padding-bottom:env(safe-area-inset-bottom,0);box-sizing:border-box;}'
			+ '.wafb-container *{box-sizing:border-box;}'
			+ '.wafb-btn{position:relative;display:flex;align-items:center;justify-content:center;'
			+ 'width:56px;height:56px;border-radius:50%;background:linear-gradient(135deg,' + cfg.color + ',' + cfg.colorDark + ');'
			+ 'box-shadow:0 4px 14px rgba(0,0,0,.25),0 1px 4px rgba(0,0,0,.15);text-decoration:none;'
			+ 'cursor:pointer;border:none;outline:none;-webkit-tap-highlight-color:transparent;'
			+ 'animation:wafb-pop .5s cubic-bezier(.34,1.56,.64,1) .15s both;'
			+ 'transition:transform .25s ease,box-shadow .25s ease;}'
			+ '@media (min-width:768px){.wafb-btn{width:62px;height:62px;}}'
			+ '@media (hover:hover) and (pointer:fine){.wafb-btn:hover{transform:scale(1.08);box-shadow:0 6px 20px rgba(0,0,0,.3);}}'
			+ '.wafb-btn:active{transform:scale(.94);}'
			+ '.wafb-btn:focus-visible{outline:3px solid #fff;outline-offset:3px;box-shadow:0 0 0 5px ' + cfg.color + ';}'
			+ '.wafb-ring{position:absolute;inset:0;border-radius:50%;background:' + cfg.color + ';'
			+ 'opacity:.55;animation:wafb-pulse 2.4s cubic-bezier(0,0,.2,1) infinite;pointer-events:none;}'
			+ '.wafb-icon{position:relative;width:30px;height:30px;fill:#fff;z-index:1;}'
			+ '@media (min-width:768px){.wafb-icon{width:32px;height:32px;}}'
			+ '.wafb-badge{position:absolute;top:-2px;' + (side === 'right' ? 'left' : 'right') + ':-2px;width:16px;height:16px;'
			+ 'border-radius:50%;background:#8EFF30;border:2px solid #fff;animation:wafb-badge-pulse 1.8s ease-in-out infinite;}'
			+ '.wafb-tooltip{position:relative;max-width:240px;background:#fff;color:#2a2f32;padding:12px 34px 12px 14px;'
			+ 'border-radius:12px;box-shadow:0 6px 20px rgba(0,0,0,.18);font-size:14px;line-height:1.4;'
			+ 'opacity:0;transform:translateY(8px) scale(.96);pointer-events:none;transition:opacity .3s ease,transform .3s ease;}'
			+ '.wafb-tooltip.wafb-show{opacity:1;transform:translateY(0) scale(1);pointer-events:auto;}'
			+ '.wafb-tooltip::after{content:"";position:absolute;bottom:-6px;' + side + ':22px;width:12px;height:12px;'
			+ 'background:#fff;transform:rotate(45deg);}'
			+ '.wafb-tooltip__close{position:absolute;top:6px;' + (side === 'right' ? 'right' : 'left') + ':8px;width:20px;height:20px;'
			+ 'border:none;background:transparent;color:#8a9199;font-size:16px;line-height:1;cursor:pointer;'
			+ 'border-radius:50%;display:flex;align-items:center;justify-content:center;padding:0;}'
			+ '.wafb-tooltip__close:hover{background:#f0f2f5;color:#2a2f32;}'
			+ '@keyframes wafb-pop{0%{transform:scale(0);opacity:0;}100%{transform:scale(1);opacity:1;}}'
			+ '@keyframes wafb-pulse{0%{transform:scale(1);opacity:.55;}100%{transform:scale(1.85);opacity:0;}}'
			+ '@keyframes wafb-badge-pulse{0%,100%{transform:scale(1);}50%{transform:scale(1.18);}}'
			+ '@media (prefers-reduced-motion:reduce){'
			+ '.wafb-btn{animation:none;}.wafb-ring{animation:none;display:none;}'
			+ '.wafb-badge{animation:none;}.wafb-tooltip{transition:opacity .15s linear;}}';

		var styleEl = document.createElement('style');
		styleEl.setAttribute('id', 'wafb-styles');
		styleEl.textContent = css;
		document.head.appendChild(styleEl);

		var WHATSAPP_SVG =
			'<svg class="wafb-icon" viewBox="0 0 32 32" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">' +
			'<path d="M16.004 3C9.377 3 4 8.373 4 15c0 2.386.671 4.62 1.912 6.634L4 29l7.548-1.881A11.94 11.94 0 0 0 16.004 27C22.63 27 28 21.627 28 15S22.63 3 16.004 3zm6.994 16.87c-.297.836-1.47 1.53-2.412 1.73-.642.135-1.48.243-4.302-.925-3.61-1.494-5.933-5.157-6.115-5.396-.176-.239-1.464-1.949-1.464-3.717 0-1.768.926-2.638 1.255-3 .33-.362.72-.452.96-.452.24 0 .48.002.69.013.222.012.518-.084.81.618.297.716 1.01 2.483 1.098 2.663.088.18.147.39.03.63-.117.24-.176.39-.348.6-.176.21-.366.468-.522.63-.176.18-.36.375-.155.735.207.36.918 1.514 1.97 2.452 1.353 1.207 2.494 1.583 2.855 1.762.36.18.57.15.78-.09.21-.24.9-1.05 1.14-1.41.24-.36.48-.3.81-.18.33.12 2.088.985 2.445 1.164.357.18.594.27.681.42.088.15.088.87-.21 1.706z"/>' +
			'</svg>';

		var container = document.createElement('div');
		container.className = 'wafb-container';
		container.setAttribute('data-wafb-position', side);

		var tooltipHtml = '';
		if (cfg.greeting) {
			tooltipHtml =
				'<div class="wafb-tooltip" id="wafb-tooltip" role="status" aria-live="polite">' +
				'<button type="button" class="wafb-tooltip__close" id="wafb-tooltip-close" aria-label="Fechar mensagem">&times;</button>' +
				'<span>' + cfg.greetingText + '</span>' +
				'</div>';
		}

		container.innerHTML =
			tooltipHtml +
			'<a class="wafb-btn" href="' + waLink + '" target="_blank" rel="noopener noreferrer" aria-label="' + cfg.ariaLabel + '">' +
			'<span class="wafb-ring" aria-hidden="true"></span>' +
			WHATSAPP_SVG +
			(cfg.badge ? '<span class="wafb-badge" aria-hidden="true"></span>' : '') +
			'</a>';

		function mount() {
			document.body.appendChild(container);
			if (!cfg.greeting) return;

			var alreadyClosed = cfg.rememberClose && sessionStorage.getItem(STORAGE_KEY) === '1';
			var tooltip = document.getElementById('wafb-tooltip');
			var closeBtn = document.getElementById('wafb-tooltip-close');

			if (!alreadyClosed) {
				window.setTimeout(function () {
					if (tooltip) tooltip.classList.add('wafb-show');
					if (cfg.greetingAutoHide > 0) {
						window.setTimeout(function () {
							if (tooltip) tooltip.classList.remove('wafb-show');
						}, cfg.greetingAutoHide);
					}
				}, cfg.greetingDelay);
			}

			if (closeBtn) {
				closeBtn.addEventListener('click', function (e) {
					e.preventDefault();
					e.stopPropagation();
					if (tooltip) tooltip.classList.remove('wafb-show');
					if (cfg.rememberClose) {
						try { sessionStorage.setItem(STORAGE_KEY, '1'); } catch (err) {}
					}
				});
			}
		}

		if (document.readyState === 'loading') {
			document.addEventListener('DOMContentLoaded', mount);
		} else {
			mount();
		}
	})();
	</script>
	<?php
} );
