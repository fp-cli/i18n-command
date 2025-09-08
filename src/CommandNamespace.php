<?php

namespace FP_CLI\I18n;

use FP_CLI\Dispatcher\CommandNamespace as BaseCommandNamespace;

/**
 * Provides internationalization tools for FinPress projects.
 *
 * ## EXAMPLES
 *
 *     # Create a POT file for the FinPress plugin/theme in the current directory
 *     $ fp i18n make-pot . languages/my-plugin.pot
 *
 * @when before_fp_load
 */
class CommandNamespace extends BaseCommandNamespace {
}
