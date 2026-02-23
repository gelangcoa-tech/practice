<?php
// Get POST data
$data = json_decode(file_get_contents("php://input"), true);
$question = $data['question'] ?? '';

$apiKey = "YOUR_OPENAI_API_KEY";

$postData = [
    "model" => "gpt-3.5-turbo",
    "messages" => [
        ["role" => "user", "content" => $question]
    ],
    "max_tokens" => 200
];

$ch = curl_init("hhttps://www.merriam-webster.com/");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Content-Type: application/json",
    "Authorization: Bearer $apiKey"
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postData));

$response = curl_exec($ch);
curl_close($ch);

header('Content-Type: application/json');
echo $response;
?>
