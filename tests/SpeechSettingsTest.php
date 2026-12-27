<?php

namespace hexa_package_google_speech\Tests;

use hexa_core\Http\Middleware\StaffIpAllowlist;
use hexa_core\Models\Setting;
use hexa_core\Models\User;
use hexa_core\Services\DocumentationService;
use hexa_core\Services\PackageRegistryService;
use hexa_package_google_speech\Settings\SpeechSettings;
use Tests\TestCase;

/** Dictation is on in US English until someone changes it, and nobody is sent to Google Cloud for it. */
final class SpeechSettingsTest extends TestCase
{
    /** Makes the tables the settings page uses. */
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(StaffIpAllowlist::class);
        $core = glob(database_path('migrations/*_{users,activity_logs,settings}*.php'), GLOB_BRACE) ?: [];
        $this->artisan('migrate', ['--path' => $core, '--realpath' => true, '--force' => true])->assertExitCode(0);
        Setting::flushRuntimeCache();
    }

    /** What people see today stays the same on an application where nothing was saved. */
    public function test_nothing_saved_means_on_in_us_english(): void
    {
        $this->assertSame(['google_speech_enabled' => true, 'google_speech_language' => 'en-US'], app(SpeechSettings::class)->all());
    }

    /** Both values are saved and logged; a language the page does not offer is refused. */
    public function test_values_are_saved_logged_and_checked(): void
    {
        $this->actingAs(User::query()->forceCreate(['name' => 'Example', 'email' => 'admin@example.test', 'password' => 'unused', 'role' => 'admin']));
        $this->postJson(route('settings.google-speech.save'), ['google_speech_enabled' => false, 'google_speech_language' => 'fr-FR'])->assertOk();
        $this->assertSame(['google_speech_enabled' => false, 'google_speech_language' => 'fr-FR'], app(SpeechSettings::class)->all());
        $this->assertDatabaseHas('activity_logs', ['category' => 'google-speech', 'action' => 'settings_save']);

        $this->postJson(route('settings.google-speech.save'), ['google_speech_enabled' => true, 'google_speech_language' => 'xx-XX'])->assertJsonValidationErrors('google_speech_language');
        $this->assertSame('fr-FR', app(SpeechSettings::class)->language());
    }

    /** The setup steps, the links and the documentation describe the browser's own recognition. */
    public function test_nothing_sends_people_to_google_cloud(): void
    {
        $shown = json_encode([
            app(PackageRegistryService::class)->getRegisteredPackage('google-speech'),
            app(DocumentationService::class)->get('google-speech'),
        ], JSON_UNESCAPED_SLASHES);

        $this->assertStringContainsString('browser', $shown);
        $this->assertDoesNotMatchRegularExpression('/google cloud|cloud\.google|speech-to-text api/i', $shown);
    }
}
