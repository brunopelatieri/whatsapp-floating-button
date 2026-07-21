<?php
/**
 * Child theme functions.php — exemplo genérico
 * ------------------------------------------------------------------
 * Use este arquivo como ponto de partida quando o tema pai organiza
 * o próprio functions.php dentro de uma `class { ... }` — nesse caso,
 * colar snippets diretamente no tema pai causa erros como:
 *
 *   syntax error, unexpected identifier "add_action", expecting "function"
 *
 * porque, dentro do corpo de uma classe, o PHP só aceita declarações
 * de método — nunca chamadas soltas como add_action()/add_filter().
 *
 * A solução é sempre a mesma: mover as customizações para o
 * functions.php de um CHILD THEME, que roda no nível principal do
 * arquivo (fora de qualquer classe) e nunca é sobrescrito quando o
 * tema pai é atualizado.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Carrega o CSS do tema pai. Obrigatório: sem isso o child theme
 * perde todo o estilo do tema original.
 */
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'parent-style',
		get_template_directory_uri() . '/style.css'
	);

	wp_enqueue_style(
		'child-style',
		get_stylesheet_directory_uri() . '/style.css',
		array( 'parent-style' ),
		wp_get_theme()->get( 'Version' )
	);
} );

/**
 * ------------------------------------------------------------------
 * WhatsApp Floating Button
 * ------------------------------------------------------------------
 * Ajuste os valores em $wafb_attributes antes de usar.
 * Repositório: https://github.com/brunopelatieri/whatsapp-floating-button
 */
add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_script(
		'wafb-whatsapp-floating-button',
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
