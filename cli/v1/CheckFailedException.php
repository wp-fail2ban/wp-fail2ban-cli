<?php
/**
 * Diagnostic ran and at least one row is critical.
 *
 * @package wp-fail2ban-cli/v1
 * @since   1.0.0
 * @internal
 */
declare(strict_types=1);

namespace WP_fail2ban\CLI\v1;

/**
 * Prefer {@see Handler::checkFailed()} after rows are already on stdout.
 * This type exists so a caller that must throw still carries status 9.
 */
class CheckFailedException extends CliException
{
    /**
     * @return ExitStatus::*
     */
    final public function exitStatus(): int
    {
        return ExitStatus::CHECK;
    }
}
