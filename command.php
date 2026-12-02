<?php
/**
 * Register the `fail2ban` parent before WordPress loads.
 *
 * Child commands are added later by the plugin. If `fail2ban` is already
 * registered, leave that command in place.
 *
 * @package wp-fail2ban-cli
 * @since   1.0.0
 */
declare(strict_types=1);

if (!class_exists('WP_CLI', false)) {
    return;
}

$wp_fail2ban_cli_autoload = __DIR__ . '/vendor/autoload.php';
if (file_exists($wp_fail2ban_cli_autoload)) {
    require_once $wp_fail2ban_cli_autoload;
}

if (\WP_fail2ban\CLI\Fail2banCommand::registered()) {
    return;
}

\WP_CLI::add_command('fail2ban', \WP_fail2ban\CLI\Fail2banCommand::class);
\WP_CLI::add_hook('after_wp_load', [\WP_fail2ban\CLI\Fail2banCommand::class, 'guard']);
