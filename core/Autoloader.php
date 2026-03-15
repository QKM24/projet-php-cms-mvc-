<?php
namespace Core;

class Autoloader {
    public static function register(): void {
        spl_autoload_register(function (string $class) {
            // Convertit App\Models\User en app/Models/User
            $path = str_replace('\\', '/', $class);
            // Minuscule pour le premier dossier (App -> app)
            $path = lcfirst($path);
            $file = dirname(__DIR__) . '/' . $path . '.php';
            if (file_exists($file)) {
                require_once $file;
            }
        });
    }
}
