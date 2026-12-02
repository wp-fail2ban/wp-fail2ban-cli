<?php
/**
 * Token not in the catalogue: configuration name, field, event class,
 * report kind, or Quick Start slug.
 *
 * @package wp-fail2ban-cli/v1
 * @since   1.0.0
 * @internal
 */
declare(strict_types=1);

namespace WP_fail2ban\CLI\v1;

class UnknownNameException extends CliException
{
    /**
     * @return ExitStatus::*
     */
    final public function exitStatus(): int
    {
        return ExitStatus::UNKNOWN_NAME;
    }
}
