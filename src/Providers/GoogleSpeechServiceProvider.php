<?php

namespace hexa_package_google_speech\Providers;

use Illuminate\Support\ServiceProvider;

/**
 * GoogleSpeechServiceProvider -- registers Google Speech package views, routes, and settings.
 */
class GoogleSpeechServiceProvider extends ServiceProvider
{
    /**
     * Register services into the container.
     *
     * @return void
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../../config/google-speech.php', 'google-speech');
    }

    /**
     * Bootstrap package resources.
     *
     * @return void
     */
    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__ . '/../../routes/google-speech.php');
        $this->loadViewsFrom(__DIR__ . '/../../resources/views', 'google-speech');

        // Sidebar links — package-owned and auto-wired into the core registry.
        $registry = app(\hexa_core\Services\PackageRegistryService::class);
            // [L1/L2 sidebar hierarchy — auto-registered]
            $registry->registerDomainGroup('AI', 'M13 10V3L4 14h7v7l9-11h-7z', 50);
            $registry->registerSectionGroup('Google Speech', 'AI', 'M12 18.75a6 6 0 006-6v-1.5m-6 7.5a6 6 0 01-6-6v-1.5m6 7.5v3.75m-3.75 0h7.5M12 15.75a3 3 0 01-3-3V4.5a3 3 0 116 0v8.25a3 3 0 01-3 3z', 56);
            // [/L1/L2]
        $registry->registerSidebarLink('settings.google-speech', 'Google Speech', 'M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z', 'Google Speech', 'google-speech', 60);
        if (method_exists($registry, 'registerPackage')) {
            $registry->registerPackage('google-speech', 'hexawebsystems/laravel-hexa-package-google-speech', [
            'title' => 'Google Speech',
            'color' => 'red',
            'icon' => 'M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z',
            'settingsRoute' => 'settings.google-speech',
            'settingsShellClass' => 'max-w-4xl',
            'docsSlug' => 'google-speech',
            // Summary: what an administrator reads before using dictation.
            // Issue: the steps, links and documentation told people to enable an API in Google Cloud, but no key or
            // Google Cloud service is used, so they set up something that did nothing (found 2026-12-26).
            // Solution: they describe what happens, recognition in the visitor's own browser; a key was not added,
            // because the browser needs none.
            // Test: SpeechSettingsTest::test_nothing_sends_people_to_google_cloud
            'instructions' => [
                'Nothing to sign up for and no key: the visitor\'s own browser turns speech into text (Chrome or Edge).',
                'Choose the language on the settings page and try the microphone there.',
            ],
            'apiLinks' => [
                ['label' => 'Which browsers support it', 'url' => 'https://developer.mozilla.org/en-US/docs/Web/API/SpeechRecognition'],
            ],
            ]);
        }

        // Settings card on /settings page
        $this->registerSettingsCard();
    }

    /**
     * Register settings card on the core settings page.
     *
     * @return void
     */
    private function registerSettingsCard(): void
    {
        // Legacy settings-card push removed — core renders package cards from registry

        // Documentation
        if (class_exists(\hexa_core\Services\DocumentationService::class)) {
            app(\hexa_core\Services\DocumentationService::class)->register('google-speech', 'Google Speech', 'hexawebsystems/laravel-hexa-package-google-speech', [
                ['title' => 'Overview', 'content' => '<p>Dictation with the speech recognition built into the visitor\'s own browser. No key and no paid service.</p>'],
            ]);
        }
    }
}
