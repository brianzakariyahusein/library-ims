<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    fwrite(STDERR, "This script can only run from the command line.\n");
    exit(1);
}

require dirname(__DIR__) . '/vendor/autoload.php';

use App\Core\Database;
use App\Models\User;

const USERNAME_PATTERN = '/^[A-Za-z0-9_.-]{3,50}$/';
const MIN_PASSWORD_LENGTH = 8;
const MAX_PASSWORD_LENGTH = 255;
const MAX_NAME_LENGTH = 100;

function exitWithError(string $message): never
{
    fwrite(STDERR, "\n" . $message . "\n");
    exit(1);
}

function promptLine(string $label): string
{
    fwrite(STDOUT, $label);
    $line = fgets(STDIN);

    if ($line === false) {
        exitWithError('Input ended before the admin account was created. Nothing was saved.');
    }

    return trim($line);
}

function promptSecret(string $label): string
{
    fwrite(STDOUT, $label);
    $isInteractive = stream_isatty(STDIN);

    if ($isInteractive) {
        shell_exec('stty -echo');
    }

    try {
        $line = fgets(STDIN);
    } finally {
        if ($isInteractive) {
            shell_exec('stty echo');
            fwrite(STDOUT, "\n");
        }
    }

    if ($line === false) {
        exitWithError('Input ended before the admin account was created. Nothing was saved.');
    }

    return rtrim($line, "\r\n");
}

function askUsername(User $users): string
{
    while (true) {
        $username = promptLine('Username (3-50 characters: letters, digits, dot, dash, underscore): ');

        if (preg_match(USERNAME_PATTERN, $username) !== 1) {
            fwrite(STDOUT, "  Invalid username. Use 3-50 letters, digits, dots, dashes, or underscores.\n");

            continue;
        }

        if ($users->usernameExists($username)) {
            fwrite(STDOUT, "  This username is already taken. Choose another one.\n");

            continue;
        }

        return $username;
    }
}

function askFullName(): string
{
    while (true) {
        $name = promptLine('Full name: ');

        if ($name === '') {
            fwrite(STDOUT, "  Full name cannot be empty.\n");

            continue;
        }

        if (mb_strlen($name) > MAX_NAME_LENGTH) {
            fwrite(STDOUT, '  Full name must be at most ' . MAX_NAME_LENGTH . " characters.\n");

            continue;
        }

        return $name;
    }
}

function askPassword(): string
{
    while (true) {
        $password = promptSecret('Password (' . MIN_PASSWORD_LENGTH . '-' . MAX_PASSWORD_LENGTH . " characters, typing is hidden): ");

        if (strlen($password) < MIN_PASSWORD_LENGTH || strlen($password) > MAX_PASSWORD_LENGTH) {
            fwrite(STDOUT, '  Password must be ' . MIN_PASSWORD_LENGTH . '-' . MAX_PASSWORD_LENGTH . " characters.\n");

            continue;
        }

        $confirmation = promptSecret('Repeat password: ');

        if ($password !== $confirmation) {
            fwrite(STDOUT, "  The passwords do not match. Try again.\n");

            continue;
        }

        return $password;
    }
}

try {
    $users = new User(Database::connection());
} catch (Throwable $exception) {
    exitWithError('Cannot connect to the database: ' . $exception->getMessage());
}

fwrite(STDOUT, "Create the first admin account for Library IMS.\n");
fwrite(STDOUT, "Press Ctrl+C at any time to cancel. Nothing is saved until the last step.\n\n");

$username = askUsername($users);
$name = askFullName();
$password = askPassword();

$id = $users->create($name, $username, password_hash($password, PASSWORD_DEFAULT), 'admin');

fwrite(STDOUT, "\nAdmin account created.\n");
fwrite(STDOUT, "  Name:     {$name}\n");
fwrite(STDOUT, "  Username: {$username}\n");
fwrite(STDOUT, "  Role:     admin\n");
fwrite(STDOUT, "  ID:       {$id}\n\n");
fwrite(STDOUT, "Log in at /login with this username and the password you just set.\n");