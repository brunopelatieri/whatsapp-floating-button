<?php
/**
 * WhatsApp Floating Button — snippet de integração para WordPress
 * ------------------------------------------------------------------
 * Cole este bloco no functions.php do seu tema filho (child theme)
 * OU em um plugin de "code snippets" (ex.: WPCode, Code Snippets).
 *
 * Isso NÃO instala nenhum plugin pesado: apenas registra um único
 * arquivo .js de poucos KB e injeta seus atributos de configuração.
 *
 * Ajuste os valores em $wafb_attributes antes de usar.
 */

/**
 * IMPORTANTE: este bloco precisa ficar no nível principal do arquivo,
 * fora de qualquer `class { ... }`. Se o seu functions.php organiza tudo
 * dentro de uma classe de tema/framework, cole este trecho FORA dela
 * (por exemplo, logo após o `<?php` do arquivo, ou em um arquivo
 * separado incluído via `require_once`).
 */

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_script(
		'wafb-whatsapp-floating-button',
		// Troque pela URL onde você hospedou o arquivo
		// (tema, plugin próprio ou CDN como jsDelivr apontando pro GitHub).
		get_stylesheet_directory_uri() . '/assets/js/whatsapp-floating-button.min.js',
		array(),
		'1.0.0',
		true // carrega no rodapé
	);
} );

add_filter( 'script_loader_tag', function ( $tag, $handle ) {

	if ( 'wafb-whatsapp-floating-button' !== $handle ) {
		return $tag;
	}

	$wafb_attributes = array(
		'data-phone'          => '5511999999999', // DDI+DDD+número, só dígitos
		'data-message'        => 'Olá! Vim pelo site e gostaria de saber mais.',
		'data-position'       => 'right',          // 'right' ou 'left'
		'data-color'          => '#25D366',
		'data-greeting'       => 'true',
		'data-greeting-text'  => 'Precisa de ajuda? Fale conosco! 👋',
		'data-greeting-delay' => '3000',
		'async'               => 'async',
		'defer'               => 'defer',
	);

	foreach ( $wafb_attributes as $attr => $value ) {
		$tag = str_replace(
			' src=',
			sprintf( ' %s="%s" src=', $attr, esc_attr( $value ) ),
			$tag
		);
	}

	return $tag;
}, 10, 2 );
