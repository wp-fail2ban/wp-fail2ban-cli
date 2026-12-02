<?php
/**
 * Wrong invocation shape: missing argument, incompatible flags, or a flag
 * this command does not take.
 *
 * @package wp-fail2ban-cli/v1
 * @since   1.0.0
 * @internal
 */
declare(strict_types=1);

namespace WP_fail2ban\CLI\v1;

class UsageException extends CliException
{
    /**
     * @return ExitStatus::*
     */
    final public function exitStatus(): int
    {
        return ExitStatus::USAGE;
    }
}
