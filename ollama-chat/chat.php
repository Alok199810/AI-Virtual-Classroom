<!DOCTYPE html>
<html>
<head>
    <title>DeepSeek Chat (Offline)</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 30px; }
        .chat-box { background: white; padding: 20px; border-radius: 10px; width: 600px; margin: auto; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        .input-group { display: flex; gap: 10px; margin-top: 20px; }
        input[type="text"] { flex: 1; padding: 10px; font-size: 16px; border: 1px solid #ccc; border-radius: 5px; }
        button { padding: 10px 20px; font-size: 16px; border: none; background: #007bff; color: white; border-radius: 5px; cursor: pointer; }
        button:hover { background: #0056b3; }
        .response { margin-top: 20px; padding: 15px; background: #e9ecef; border-radius: 5px; white-space: pre-wrap; }
    </style>
</head>
<body>
<div class="chat-box">
    <h2>Ask DeepSeek (Offline Chat)</h2>
    <form method="POST">
        <div class="input-group">
            <input type="text" name="user_input" placeholder="Ask anything..." required />
            <button type="submit">Ask</button>
        </div>
    </form>

<?php
if ($_SERVER["REQUEST_METHOD"] === "POST" && !empty($_POST["user_input"])) {
    $prompt = $_POST["user_input"];
    
    $data = [
        "model" => "deepseek-coder", // Change if you're using another model like "deepseek-chat"
        "prompt" => $prompt,
        "stream" => false
    ];

    $ch = curl_init("http://localhost:11434/api/generate");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

    $response = curl_exec($ch);
    curl_close($ch);

    $json = json_decode($response, true);
    $reply = $json["response"] ?? "❌ No response from DeepSeek.";

    echo "<div class='response'><strong>DeepSeek:</strong><br>" . htmlspecialchars($reply) . "</div>";
}
?>
</div>
</body>
</html>
