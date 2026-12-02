<?php
/**
 * Process exit codes for classified CLI failures.
 *
 * @package wp-fail2ban-cli/v1
 * @since   1.0.0
 * @internal
 */
declare(strict_types=1);

namespace WP_fail2ban\CLI\v1;

/**
 * Each category owns one status. Changing a number, or removing a category,
 * breaks this v1 contract.
 */
final class ExitStatus
{
    public const SUCCESS = 0;

    /** Fallback for a throwable that is not a {@see CliException}. */
    public const INTERNAL = 1;

    public const USAGE = 2;

    public const UNKNOWN_NAME = 3;

    public const VALIDATION = 4;

    public const NOT_FOUND = 5;

    public const PERSIST = 6;

    public const EDITION = 7;

    public const CONFLICT = 8;

    public const CHECK = 9;
}
