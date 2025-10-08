<?php
// Use environment variable for security instead of hardcoding the key
$huggingface_token = getenv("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");

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

$input = json_decode(file_get_contents("php://input"), true);
$user_message = trim($input["message"] ?? "");

if (!$user_message) {
    echo json_encode(["reply" => "Nta message yatanzwe. Andika ikibazo cyawe."]);
    exit;
}

$model_url = "https://api-inference.huggingface.co/models/google/flan-t5-small";

$prompt = "Uri 'CineVaultAI'. Subiza mu Kinyarwanda gusa. Uzakomeze gusubiza ibibazo byerekeye CineVault.\n\nUmukoresha: $user_message\nCineVaultAI:";

$data = json_encode([
    "inputs" => $prompt,
    "options" => ["wait_for_model" => true],
    "parameters" => ["max_new_tokens" => 150, "temperature" => 0.7]
]);

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $model_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer " . $huggingface_token,
    "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_TIMEOUT, 30);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($http_code === 200) {
    $output = json_decode($response, true);
    $reply = $output[0]["generated_text"] ?? "Ndagerageza ariko nta gisubizo cyabonetse.";
    echo json_encode(["reply" => trim($reply)]);
} else {
    echo json_encode(["reply" => "Habaye ikibazo ($http_code) mu gusaba CineVaultAI."]);
}
?>
