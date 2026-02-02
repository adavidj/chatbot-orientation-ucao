<?php
header('Content-Type: application/json');

$input = json_decode(file_get_contents('php://input'), true);
$userMessage = isset($input['message']) ? strtolower(trim($input['message'])) : '';

if (empty($userMessage)) {
    echo json_encode(['reply' => 'Veuillez poser une question.']);
    exit;
}

$kbFile = 'data/knowledge_base.json';
if (!file_exists($kbFile)) {
    echo json_encode(['reply' => 'Erreur: Base de connaissances introuvable.']);
    exit;
}

$kb = json_decode(file_get_contents($kbFile), true);
$reply = null;

// Function to calculate similarity or check for keywords
function findResponse($message, $kb) {
    // Check FAQ
    foreach ($kb['faq'] as $item) {
        if (stripos($item['question'], $message) !== false || stripos($message, $item['question']) !== false) {
            return $item['answer'];
        }
    }

    // Check Reglements
    foreach ($kb['reglements'] as $item) {
        if (stripos($item['titre'], $message) !== false) {
            return $item['contenu'];
        }
    }

    // Check Orientation
    foreach ($kb['orientation'] as $item) {
        if (stripos($item['domaine'], $message) !== false) {
            return $item['description'];
        }
    }

    // Check Services
    foreach ($kb['services'] as $item) {
        if (stripos($item['nom'], $message) !== false) {
            return $item['description'];
        }
    }

    // Keyword matching
    $keywords = [
        'inscri' => 0, // 'inscription', 'inscrire'
        'bibli' => 1, // 'bibliothèque'
        'bourse' => 3, // 'bourses'
        'exam' => 1, // 'examens'
        'sant' => 0, // 'santé', 'médical'
        'sport' => 1, // 'sport'
        'transport' => 3, // 'transport', 'bus'
        'mang' => 2, // 'manger', 'restauration'
    ];

    return null;
}

$reply = findResponse($userMessage, $kb);

if (!$reply) {
    $reply = "Désolé, je ne connais pas la réponse précise. Voici quelques sujets que vous pouvez aborder : l'inscription, la bibliothèque, les bourses, les règlements sur l'assiduité, ou les services comme le sport et la santé.";
}

echo json_encode(['reply' => $reply]);
