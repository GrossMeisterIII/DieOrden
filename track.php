<?php
$token = "9213145578:AAF7lW-fCj1H7EKgqblgHjdK3bIukZV_3u0";
$chat_id = 5598451522;

$data = json_decode(file_get_contents("php://input"), true);
$lat = $data['lat'] ?? 0;
$lng = $data['lng'] ?? 0;
$acc = $data['acc'] ?? 0;

// Envía un pin en el mapa de Telegram
$url = "https://api.telegram.org/bot{$token}/sendLocation";
$payload = json_encode([
	'chat_id' => $chat_id,
	'latitude' => $lat,
	'longitude' => $lng,
	'horizontal_accuracy' => $acc,
	'reply_markup' => [
		'keyboard' => [[
			'text' => "📍 Ver en Google Maps",
			'url' => "https://maps.google.com/?q={$lat},{$lng}"
		]],
		'resize_keyboard' => true
	]
]);

file_get_contents("{$url}?chat_id={$chat_id}", false, stream_context_create([
	'http' => ['method' => 'POST', 'header' => 'Content-Type: application/json', 'content' => $payload]
]));

echo "ok";
?>   
