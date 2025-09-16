<?php

if ( ! class_exists( 'FIN_CLI' ) ) {
	return;
}

$fincli_i18n_autoloader = __DIR__ . '/vendor/autoload.php';

if ( file_exists( $fincli_i18n_autoloader ) ) {
	require_once $fincli_i18n_autoloader;
}

if ( class_exists( 'FIN_CLI\Dispatcher\CommandNamespace' ) ) {
	FIN_CLI::add_command( 'i18n', '\FIN_CLI\I18n\CommandNamespace' );
}

FIN_CLI::add_command(
	'i18n make-pot',
	'\FIN_CLI\I18n\MakePotCommand',
	array(
		'before_invoke' => static function () {
			if ( ! function_exists( 'mb_ereg' ) ) {
				FIN_CLI::error( 'The mbstring extension is required for string extraction to work reliably.' );
			}
		},
	)
);

FIN_CLI::add_command( 'i18n make-json', '\FIN_CLI\I18n\MakeJsonCommand' );

FIN_CLI::add_command( 'i18n make-mo', '\FIN_CLI\I18n\MakeMoCommand' );

FIN_CLI::add_command( 'i18n make-php', '\FIN_CLI\I18n\MakePhpCommand' );

FIN_CLI::add_command( 'i18n update-po', '\FIN_CLI\I18n\UpdatePoCommand' );
