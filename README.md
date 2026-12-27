# .

Google Speech — Browser-native Web Speech API voice-to-text integration for Hexa Web Systems.

## Identity

- Kind: Laravel support package
- Version: `2.0.8`
- Composer name: `hexawebsystems/laravel-hexa-package-google-speech`
- PHP namespace: `hexa_package_google_speech`
- Requires: `php` ^8.2, `hexawebsystems/laravel-hexa-core` ^11.5.31
- Installed: in a Hexa Core app, `packages/hexawebsystems/.`

## Features

- **GoogleSpeechSettingController** (`src/Http/Controllers/GoogleSpeechSettingController.php`): manages Google Speech integration settings.
- **GoogleSpeechServiceProvider** (`src/Providers/GoogleSpeechServiceProvider.php`): registers Google Speech package views, routes, and settings.

## How it is used

Pages and endpoints:

- `GET /google-speech` (`google-speech`)
- `POST /google-speech` (`google-speech.save`)

## Settings

Hexa Core settings read or written by the package: `google_speech_enabled`, `google_speech_language`.

Config `config/google-speech.php`: `version`, `pages`.

## What it calls

- Outside services: `cloud.google.com`, `console.cloud.google.com`.

## Code layout

- Service provider: `hexa_package_google_speech\Providers\GoogleSpeechServiceProvider`.
- Folders: `src/Http/Controllers/`, `src/Providers/`.
- Views: `resources/views/` (2 entries).

## Tests

`tests/` holds 1 test file(s). Run them from the host app with `php artisan test packages/hexawebsystems/./tests`.
