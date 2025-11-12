<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

$apiKey = "JOUW_OPENAI_API_KEY_HIER";

$input = json_decode(file_get_contents("php://input"), true);
$user_message = $input["message"] ?? "";

$ch = curl_init("https://api.openai.com/v1/chat/completions");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Bearer $apiKey"
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
    "model" => "gpt-4o-mini",
    "messages" => [
        ["role" => "system", "content" => "Je bent een juridisch AI-assistent."],
        ["role" => "user", "content" => $user_message]
    ],
    "max_tokens" => 500
]));
$response = curl_exec($ch);
$error = curl_error($ch);
curl_close($ch);

if ($error) {
    echo json_encode(["error" => $error]);
    exit;
}

$result = json_decode($response, true);
$reply = $result["choices"][0]["message"]["content"] ?? "Geen antwoord ontvangen.";
echo json_encode(["reply" => $reply]);
?>
