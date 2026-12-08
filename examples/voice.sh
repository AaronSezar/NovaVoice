#!/usr/bin/env bash
set -euo pipefail
: "${NOVA_VOICE_TOKEN:?Set NOVA_VOICE_TOKEN first}"
text="$*"
if [[ -z "$text" ]]; then
  echo 'Usage: bash examples/voice.sh "Hello, I am Nova."' >&2
  exit 1
fi
if (( $(printf '%s' "$text" | wc -c) > 1800 )); then
  echo 'Text exceeds 1800 bytes.' >&2
  exit 1
fi
curl --fail --silent --show-error --connect-timeout 5 --max-time 75 \
  --get 'https://api.sezar.network/novaVoice' \
  --data-urlencode "token=$NOVA_VOICE_TOKEN" \
  --data-urlencode "text=$text" \
  --output nova.wav
printf 'Saved nova.wav\n'
