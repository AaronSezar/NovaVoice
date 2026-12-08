<div align="center">
  <img src="assets/nova-logo.png" alt="NOVA — The Sezar Brain" width="112" />
  <h1>Nova Voice API</h1>
  <p><strong>Give your applications a voice.</strong></p>
  <p>Free text-to-speech API by AaronSezar · A SezarNetwork creation.</p>
  <a href="https://sezar.network/contact"><img alt="Request a free API key" src="https://img.shields.io/badge/API%20key-Request%20for%20free-00868D?style=for-the-badge" /></a>
  <img alt="Output WAV" src="https://img.shields.io/badge/Output-WAV-00868D?style=for-the-badge" />
  <img alt="HTTPS GET" src="https://img.shields.io/badge/HTTPS-GET-30363d?style=for-the-badge" />
  <br /><br />
  <img src="assets/nova-interface.png" alt="Nova's original voice waveform interface" width="100%" />
</div>

## About

Nova is a voice-enabled intelligent assistant created by AaronSezar and part of the SezarNetwork ecosystem since 2018. The Nova Voice API makes Nova's speech synthesis available to developers, websites, applications and automation projects through a simple HTTPS request.

Send text, receive playable WAV audio. No local AI installation is required.

**Access is free.** A free merchant API key is required to use the service. This repository contains public API documentation and client-side integration examples only; the Nova application and speech-generation backend are not distributed here.

## Get your free API key

1. Visit [SezarNetwork's contact page](https://sezar.network/contact).
2. Request a **Nova Voice API merchant key**.
3. Once you receive your key, use it as the `token` parameter in your requests.

[Request a free API key →](https://sezar.network/contact)

## API reference

**Endpoint**

```text
GET https://api.sezar.network/novaVoice
```

| Parameter | Required | Description |
| --- | --- | --- |
| `token` | Yes | Your Nova Voice merchant API key. |
| `text` | Yes | Text to synthesize. Maximum 1,800 bytes (before processing). |

A successful response contains **binary WAV audio**, not JSON or Base64. The content type is `audio/wav`. URL-encode parameter values, including spaces, punctuation and Unicode characters.

### Quick start

```bash
curl --fail --show-error --get 'https://api.sezar.network/novaVoice' \
  --data-urlencode 'token=YOUR_API_KEY' \
  --data-urlencode 'text=Hello, how are you?' \
  --output nova.wav
```

Open `nova.wav` with any WAV-compatible player.

### Browser playback

```text
https://api.sezar.network/novaVoice?token=YOUR_API_KEY&text=Hello%2C%20how%20are%20you%3F
```

Replace `YOUR_API_KEY` with your own key (URL-encode it if necessary). Open the resulting URL in your browser to play or download the audio.

## Integration examples

The examples below use an environment variable to avoid hard-coding merchant keys in source code. Set `NOVA_VOICE_TOKEN` to your issued key in your local environment before running them.

### Python (standard library)

```python
import os
from urllib.parse import urlencode
from urllib.request import urlopen

query = urlencode({
    "token": os.environ["NOVA_VOICE_TOKEN"],
    "text": "Hello, I am Nova."
})

with urlopen("https://api.sezar.network/novaVoice?" + query, timeout=75) as response:
    if response.headers.get_content_type() != "audio/wav":
        raise RuntimeError("Unexpected response type")
    audio = response.read()

with open("nova.wav", "wb") as output:
    output.write(audio)
```

### PHP (cURL)

```php
<?php
$token = getenv('NOVA_VOICE_TOKEN');
if (!$token) exit("Set NOVA_VOICE_TOKEN first.\n");

$url = 'https://api.sezar.network/novaVoice?' . http_build_query([
    'token' => $token,
    'text'  => 'Hello, I am Nova.'
], '', '&', PHP_QUERY_RFC3986);

$curl = curl_init($url);
curl_setopt_array($curl, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CONNECTTIMEOUT => 5,
    CURLOPT_TIMEOUT => 75,
    CURLOPT_FOLLOWLOCATION => false
]);
$audio = curl_exec($curl);
$status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
$type = curl_getinfo($curl, CURLINFO_CONTENT_TYPE);
curl_close($curl);

if ($status !== 200 || $audio === false ||
    stripos((string)$type, 'audio/wav') !== 0) {
    exit("Nova Voice request failed (HTTP $status).\n");
}
file_put_contents('nova.wav', $audio);
```

Runnable examples are included in [`examples/`](examples/).

## Response codes

| HTTP status | Meaning |
| --- | --- |
| `200` | WAV audio returned successfully. |
| `400` | Missing, empty or invalid text. |
| `401` | Missing or invalid Nova Voice merchant key. |
| `405` | Request method is not supported; use GET. |
| `413` | Text exceeds the 1,800-byte limit. |
| `503` | Voice generation is temporarily unavailable. |

Error responses may be plain text or empty; do not save them as WAV files. Handle failures and use reasonable request timeouts.

## Integration guidelines

- Keep your issued API key private. Never commit it to GitHub or embed it in public JavaScript.
- For public websites, call the API from your own backend. Query parameters can appear in logs and browser history.
- Only submit text you are permitted to process through an external service.
- Avoid excessive parallel requests. Free access does not imply unlimited capacity.
- The API uses Nova's configured voice; no voice-selection parameter is documented.

## Support

For free API keys, integration assistance or service questions, contact [SezarNetwork](https://sezar.network/contact).

<div align="center">
  <hr />
  <a href="https://sezar.network"><img src="assets/sezar-logo.png" alt="SezarNetwork" width="245" /></a>
  <p><strong>Nova — The Sezar Brain.</strong></p>
  <p>Created by <a href="https://github.com/AaronSezar">AaronSezar</a> · <a href="https://sezar.network">SezarNetwork</a></p>
</div>
