<?php
/**
 * This install cannot run the command: inactive plugin, version or edition
 * refused, required method missing, or a dependency absent.
 *
 * @package wp-fail2ban-cli/v1
 * @since   1.0.0
 * @internal
 */
declare(strict_types=1);

namespace WP_fail2ban\CLI\v1;

class EditionException extends CliException
{
    /**
     * @return ExitStatus::*
     */
    final public function exitStatus(): int
    {
        return ExitStatus::EDITION;
    }
}
