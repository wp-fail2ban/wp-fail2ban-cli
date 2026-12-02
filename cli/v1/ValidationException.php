<?php
/**
 * Right shape, rejected value: schema, boolean token, JSON, range, date, IP,
 * or a similar constraint.
 *
 * @package wp-fail2ban-cli/v1
 * @since   1.0.0
 * @internal
 */
declare(strict_types=1);

namespace WP_fail2ban\CLI\v1;

class ValidationException extends CliException
{
    /**
     * @return ExitStatus::*
     */
    final public function exitStatus(): int
    {
        return ExitStatus::VALIDATION;
    }
}
