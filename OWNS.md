# What this package owns

Dictation in the visitor's own browser through its built-in speech recognition.

- `namespace hexa_package_google_speech`: its own code; it keeps no table and is no outside service's only client.

## How to call it

A page includes its button, `google-speech::partials.voice-button`, or draws its own and asks:

- Call `hexa_package_google_speech\Settings\SpeechSettings`: `enabled` says whether dictation is shown, `language` which language to listen for.
