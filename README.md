# laravel-hexa-package-google-speech

A button for talking into a terminal shown on a page, using the speech recognition built into the visitor's own browser. The server receives no sound, and no API key or paid service is used.

## Identity

- Kind: Laravel package
- Version: `2.1.0`
- Composer name: `hexawebsystems/laravel-hexa-package-google-speech`
- PHP namespace: `hexa_package_google_speech`
- Package slug: `google-speech`
- Installed on: https://code.hexawebsystems.com

## Required packages and tools

- PHP `^8.2`.
- `hexawebsystems/laravel-hexa-core` `^11.5.31`: saved settings, page layout, package list and documentation page.
- In the visitor's browser: speech recognition (the Web Speech API).

## Features

### Voice button

Hold it, speak and let go: the words are typed into the page's xterm terminal. File: `resources/views/partials/voice-button.blade.php`.

### Settings page

Turns dictation on or off and chooses its language, for every page that reads these settings. Files: `src/Settings/SpeechSettings.php`, `src/Http/Controllers/GoogleSpeechSettingController.php`.

## How it is used

- In a page: `@include('google-speech::partials.voice-button', ['terminalVar' => 'term'])`, where `terminalVar` names the page's terminal object.
- A page with its own dictation asks `hexa_package_google_speech\Settings\SpeechSettings` whether it is on and for the language.
- `GET /settings/google-speech` (`settings.google-speech`) and `POST /settings/google-speech` (`settings.google-speech.save`), behind Hexa Core's sign-in and role checks.

## Settings

Hexa Core settings, changed on the settings page; each save is written to the activity log:

- `google_speech_enabled`: default on.
- `google_speech_language`: default `en-US`.
- `google_speech_page_<page>`: whether a page of this package is shown.

## Code layout

- `src/Settings`: the two saved values. `src/Http/Controllers`, `src/Providers`: the settings page and the wiring.
- `resources/views`: the button and the page. `routes`, `config`, `tests`.

## Tests

The two settings, that nothing points to Google Cloud, and the three basic checks. Run in the app's root: `php scripts/test-packages.php --package=laravel-hexa-package-google-speech`
