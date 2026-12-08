#!/usr/bin/env python3
"""Request Nova Voice audio using only the Python standard library."""
import os
import sys
from urllib.parse import urlencode
from urllib.request import urlopen
from urllib.error import HTTPError, URLError


def main():
    token = os.environ.get("NOVA_VOICE_TOKEN", "").strip()
    text = " ".join(sys.argv[1:]).strip()
    if not token or not text or len(text.encode("utf-8")) > 1800:
        sys.exit("Set NOVA_VOICE_TOKEN and provide text of 1–1800 UTF-8 bytes.")
    query = urlencode({"token": token, "text": text})
    try:
        with urlopen("https://api.sezar.network/novaVoice?" + query, timeout=75) as response:
            if response.headers.get_content_type() != "audio/wav":
                sys.exit("Unexpected response type.")
            audio = response.read(15_000_001)
    except HTTPError as error:
        sys.exit(f"Nova Voice request failed (HTTP {error.code}).")
    except (URLError, TimeoutError):
        sys.exit("Could not reach Nova Voice.")
    if not (44 <= len(audio) <= 15_000_000 and audio[:4] == b"RIFF" and audio[8:12] == b"WAVE"):
        sys.exit("Invalid WAV response.")
    with open("nova.wav", "wb") as output:
        output.write(audio)
    print("Saved nova.wav")


if __name__ == "__main__":
    main()
