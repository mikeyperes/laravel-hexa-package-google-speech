<?php

namespace hexa_package_google_speech\Http\Controllers;

use hexa_core\Http\Controllers\Controller;
use hexa_package_google_speech\Settings\SpeechSettings;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** The dictation settings page. */
class GoogleSpeechSettingController extends Controller
{
    /** Shows the page with the saved values filled in. */
    public function index(SpeechSettings $settings): View
    {
        return view('google-speech::settings.index', [
            'enabled' => $settings->enabled(),
            'language' => $settings->language(),
            'languages' => SpeechSettings::LANGUAGES,
        ]);
    }

    /** Saves both values; a language the page does not offer is refused. */
    public function save(Request $request, SpeechSettings $settings): JsonResponse
    {
        $values = $request->validate([
            SpeechSettings::ENABLED => ['required', 'boolean'],
            SpeechSettings::LANGUAGE => ['required', 'string', Rule::in(array_keys(SpeechSettings::LANGUAGES))],
        ]);
        $settings->save((bool) $values[SpeechSettings::ENABLED], $values[SpeechSettings::LANGUAGE]);

        return response()->json(['success' => true, 'message' => 'Google Speech settings saved.']);
    }
}
