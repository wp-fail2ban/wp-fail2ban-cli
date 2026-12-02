<?php
/**
 * Base type for classified CLI failures.
 *
 * @package wp-fail2ban-cli/v1
 * @since   1.0.0
 * @internal
 */
declare(strict_types=1);

namespace WP_fail2ban\CLI\v1;

/**
 * Do not throw this class. Throw a category so {@see exitStatus()} is fixed.
 */
abstract class CliException extends \RuntimeException
{
    /**
     * Process status for this failure class.
     *
     * @return ExitStatus::*
     */
    abstract public function exitStatus(): int;
}
