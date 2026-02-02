<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chatbot d'Orientation Académique</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="chat-container">
        <header>
            <h1>Assistant Académique</h1>
            <p>Posez vos questions sur l'orientation, les services et les règlements.</p>
        </header>
        <div id="chat-box" class="chat-box">
            <div class="message bot-message">Bonjour ! Comment puis-je vous aider aujourd'hui ?</div>
        </div>
        <div class="input-area">
            <input type="text" id="user-input" placeholder="Tapez votre message ici..." autocomplete="off">
            <button id="send-btn">Envoyer</button>
        </div>
    </div>
    <script src="script.js"></script>
</body>
</html>
