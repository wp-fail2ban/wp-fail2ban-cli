<?php
/**
 * Turns a throwable into {@see \WP_CLI::error} and a process status.
 *
 * @package wp-fail2ban-cli/v1
 * @since   1.0.0
 * @internal
 */
declare(strict_types=1);

namespace WP_fail2ban\CLI\v1;

/**
 * The only place that chooses an exit code for a classified failure.
 */
final class Handler
{
    /**
     * Map a throwable to its process status.
     *
     * @return ExitStatus::*
     */
    public static function status(\Throwable $e): int
    {
        if ($e instanceof CliException) {
            return $e->exitStatus();
        }

        return ExitStatus::INTERNAL;
    }

    /**
     * Stderr via WP_CLI::error, then exit with {@see status()}.
     *
     * @return never
     */
    public static function abort(\Throwable $e): void
    {
        \WP_CLI::error($e->getMessage(), self::status($e));
    }

    /**
     * Stderr via WP_CLI::error, then exit with {@see ExitStatus::CHECK}.
     *
     * Call after the diagnostic rows are already on stdout.
     *
     * @return never
     */
    public static function checkFailed(string $message): void
    {
        \WP_CLI::error($message, ExitStatus::CHECK);
    }
}
