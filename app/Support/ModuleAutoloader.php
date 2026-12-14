<?php

namespace App\Support;

class ModuleAutoloader
{
    private static bool $registered = false;

    /**
     * Register dynamic PSR-4 autoloading for standalone modules under Modules/.
     */
    public static function register(): void
    {
        if (self::$registered) {
            return;
        }

        spl_autoload_register(static function (string $class): void {
            if (! str_starts_with($class, 'Modules\\')) {
                return;
            }

            $relative = substr($class, strlen('Modules\\'));
            $baseDir = dirname(__DIR__, 2).DIRECTORY_SEPARATOR.'Modules';
            $file = $baseDir.DIRECTORY_SEPARATOR.str_replace('\\', DIRECTORY_SEPARATOR, $relative).'.php';

            if (is_file($file)) {
                require_once $file;
            }
        });

        self::$registered = true;
    }
}
