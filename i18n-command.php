<?php

if ( ! class_exists( 'FP_CLI' ) ) {
	return;
}

$fpcli_i18n_autoloader = __DIR__ . '/vendor/autoload.php';

if ( file_exists( $fpcli_i18n_autoloader ) ) {
	require_once $fpcli_i18n_autoloader;
}

if ( class_exists( 'FP_CLI\Dispatcher\CommandNamespace' ) ) {
	FP_CLI::add_command( 'i18n', '\FP_CLI\I18n\CommandNamespace' );
}

FP_CLI::add_command(
	'i18n make-pot',
	'\FP_CLI\I18n\MakePotCommand',
	array(
		'before_invoke' => static function () {
			if ( ! function_exists( 'mb_ereg' ) ) {
				FP_CLI::error( 'The mbstring extension is required for string extraction to work reliably.' );
			}
		},
	)
);

FP_CLI::add_command( 'i18n make-json', '\FP_CLI\I18n\MakeJsonCommand' );

FP_CLI::add_command( 'i18n make-mo', '\FP_CLI\I18n\MakeMoCommand' );

FP_CLI::add_command( 'i18n make-php', '\FP_CLI\I18n\MakePhpCommand' );

FP_CLI::add_command( 'i18n update-po', '\FP_CLI\I18n\UpdatePoCommand' );
