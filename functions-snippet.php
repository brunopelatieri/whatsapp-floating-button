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

if ( ! function_exists( 'wafb_enqueue_whatsapp_button' ) ) {

	function wafb_enqueue_whatsapp_button() {
		wp_enqueue_script(
			'wafb-whatsapp-floating-button',
			// Troque pela URL onde você hospedou o arquivo
			// (tema, plugin próprio ou CDN como jsDelivr apontando pro GitHub).
			get_stylesheet_directory_uri() . '/assets/js/whatsapp-floating-button.min.js',
			array(),
			'1.0.0',
			true // carrega no rodapé
		);
	}
	add_action( 'wp_enqueue_scripts', 'wafb_enqueue_whatsapp_button' );

}

if ( ! function_exists( 'wafb_add_script_attributes' ) ) {

	function wafb_add_script_attributes( $tag, $handle ) {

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
	}
	add_filter( 'script_loader_tag', 'wafb_add_script_attributes', 10, 2 );

}
