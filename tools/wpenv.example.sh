#!/usr/bin/env bash
# Copy to tools/wpenv.sh and adjust the paths. The other scripts `source` it and call `wpx`.
# Example values are for a Local by Flywheel site on Windows (Git Bash).

export PATH="/c/Users/<user>/AppData/Roaming/Local/lightning-services/php-8.2.29+0/bin/win64:/c/Users/<user>/AppData/Roaming/Local/lightning-services/mysql-8.4.0+2/bin/win64/bin:$PATH"
export MYSQL_HOME="C:/Users/<user>/AppData/Roaming/Local/run/<site-id>/conf/mysql"
export PHPRC="C:/Users/<user>/AppData/Roaming/Local/run/<site-id>/conf/php"
export WP_CLI_PHAR="C:/Users/<user>/AppData/Local/Programs/Local/resources/extraResources/bin/wp-cli/wp-cli.phar"
export WP_CLI_DISABLE_AUTO_CHECK_UPDATE=1
export WP_ROOT="D:/path/to/site/app/public"

wpx() { php -d display_startup_errors=0 "$WP_CLI_PHAR" --path="$WP_ROOT" "$@"; }
