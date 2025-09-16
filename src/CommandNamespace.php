<?php

namespace FIN_CLI\I18n;

use FIN_CLI\Dispatcher\CommandNamespace as BaseCommandNamespace;

/**
 * Provides internationalization tools for FinPress projects.
 *
 * ## EXAMPLES
 *
 *     # Create a POT file for the FinPress plugin/theme in the current directory
 *     $ fin i18n make-pot . languages/my-plugin.pot
 *
 * @when before_fin_load
 */
class CommandNamespace extends BaseCommandNamespace {
}
