<?php
/**
 * Parent `wp fail2ban` command.
 *
 * @package wp-fail2ban-cli
 * @since   1.0.0
 */
declare(strict_types=1);

namespace WP_fail2ban\CLI;

use WP_fail2ban\CLI\v1\EditionException;
use WP_fail2ban\CLI\v1\Handler;

/**
 * Inspect WP fail2ban status, change settings, and run Site Health checks.
 */
class Fail2banCommand
{
    /**
     * Whether `fail2ban` is already in the WP-CLI command tree.
     *
     * A second copy of this file, or a parent the plugin registered first,
     * must not call `add_command` again.
     */
    public static function registered(): bool
    {
        $args = ['fail2ban'];
        $existing = \WP_CLI::get_root_command()->find_subcommand($args);

        return false !== $existing;
    }

    /**
     * Refuse a bare `wp fail2ban` when this install cannot provide children.
     *
     * Runs from the `after_wp_load` hook, after `cli_init`. A refusal is an
     * {@see EditionException} through {@see Handler::abort} (status 7). A
     * supported version returns and WP-CLI lists the children.
     */
    public static function guard(): void
    {
        if (!self::isBareInvocation()) {
            return;
        }

        $version = null;
        if (defined('WP_FAIL2BAN_VER')) {
            $version = (string) constant('WP_FAIL2BAN_VER');
        }

        $message = self::refusal($version);
        if (null !== $message) {
            Handler::abort(new EditionException($message));
        }
    }

    /**
     * Sentence for a bare invocation, or null when the command may continue.
     *
     * 5.6 is a supported line: `version_compare()` orders it before 6.3.0,
     * and also orders the string "5.6" before "5.6.0". It is not refused.
     * Versions from 6.0.0 up to but not including 6.3.0 are refused.
     *
     * @return string|null
     */
    public static function refusal(?string $version): ?string
    {
        if (null === $version) {
            return 'WP fail2ban is not active.';
        }

        if (self::supportsCommands($version)) {
            return null;
        }

        return 'WP fail2ban 6.3 or newer is required.';
    }

    /**
     * 6.3.0 and newer, or the 5.6 line (5.6 up to, not including, 6.0.0).
     */
    private static function supportsCommands(string $version): bool
    {
        if (version_compare($version, '6.3.0', '>=')) {
            return true;
        }

        return version_compare($version, '5.6', '>=')
            && version_compare($version, '6.0.0', '<');
    }

    private static function isBareInvocation(): bool
    {
        $runner = \WP_CLI::get_runner();
        if (['fail2ban'] !== array_values($runner->arguments)) {
            return false;
        }

        return !array_key_exists('completions', $runner->assoc_args);
    }
}
