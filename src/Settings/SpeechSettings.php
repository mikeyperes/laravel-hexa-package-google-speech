<?php

namespace hexa_package_google_speech\Settings;

use hexa_core\Models\ActivityLog;
use hexa_core\Models\Setting;

/** Whether people can dictate, and in which language; pages with dictation read both here. */
class SpeechSettings
{
    /** The setting that turns dictation on or off. */
    public const ENABLED = 'google_speech_enabled';

    /** The setting that holds the language the browser listens for. */
    public const LANGUAGE = 'google_speech_language';

    /** The languages offered on the settings page, by the code the browser knows. */
    public const LANGUAGES = [
        'en-US' => 'English (US)',
        'en-GB' => 'English (UK)',
        'es-ES' => 'Spanish',
        'fr-FR' => 'French',
        'de-DE' => 'German',
        'pt-BR' => 'Portuguese (Brazil)',
        'it-IT' => 'Italian',
        'ja-JP' => 'Japanese',
        'ko-KR' => 'Korean',
        'zh-CN' => 'Chinese (Mandarin)',
        'ru-RU' => 'Russian',
        'ar-SA' => 'Arabic',
        'hi-IN' => 'Hindi',
    ];

    /** Whether dictation is shown; on until someone turns it off. */
    public function enabled(): bool
    {
        return (string) Setting::getValue(self::ENABLED, '1') === '1';
    }

    /** The language the browser listens for; US English when none, or an unknown one, is saved. */
    public function language(): string
    {
        $saved = (string) Setting::getValue(self::LANGUAGE, 'en-US');

        return isset(self::LANGUAGES[$saved]) ? $saved : 'en-US';
    }

    /** Both values by their names in the form. @return array{google_speech_enabled: bool, google_speech_language: string} */
    public function all(): array
    {
        return [self::ENABLED => $this->enabled(), self::LANGUAGE => $this->language()];
    }

    /** Saves both values and writes the change to the activity log. */
    public function save(bool $enabled, string $language): void
    {
        $before = $this->all();
        Setting::setValue(self::ENABLED, $enabled ? '1' : '0');
        Setting::setValue(self::LANGUAGE, $language);
        ActivityLog::log('google-speech', 'settings_save', 'Saved the dictation settings.', ['before' => $before, 'after' => $this->all()]);
    }
}
