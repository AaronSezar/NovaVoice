<?php
// Usage: php examples/voice.php "Hello, I am Nova."
$token = trim((string)getenv('NOVA_VOICE_TOKEN'));
$text = trim(implode(' ', array_slice($argv, 1)));
if ($token === '' || $text === '' || strlen($text) > 1800){
    exit("Set NOVA_VOICE_TOKEN and provide text of 1–1800 UTF-8 bytes.\n");
}
if (!function_exists('curl_init')) exit("PHP cURL is required.\n");
$url = 'https://api.sezar.network/novaVoice?' . http_build_query([
    'token'=>$token, 'text'=>$text
], '', '&', PHP_QUERY_RFC3986);
$curl = curl_init($url);
curl_setopt_array($curl, [
    CURLOPT_RETURNTRANSFER=>true,
    CURLOPT_CONNECTTIMEOUT=>5,
    CURLOPT_TIMEOUT=>75,
    CURLOPT_FOLLOWLOCATION=>false,
]);
$audio = curl_exec($curl);
$status = (int)curl_getinfo($curl, CURLINFO_HTTP_CODE);
$type = (string)curl_getinfo($curl, CURLINFO_CONTENT_TYPE);
curl_close($curl);
if ($status !== 200 || !is_string($audio) || stripos($type, 'audio/wav') !== 0 ||
    strlen($audio) < 44 || strlen($audio) > 15000000 ||
    substr($audio, 0, 4) !== 'RIFF' || substr($audio, 8, 4) !== 'WAVE'){
    exit("Nova Voice request failed or returned invalid audio (HTTP $status).\n");
}
if (file_put_contents('nova.wav', $audio) === false) exit("Could not save audio.\n");
echo "Saved nova.wav\n";
