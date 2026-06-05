<?php
// Test script pour déboguer le chatbot
require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Http\Controllers\ChatbotController;
use App\Models\User;

echo "=== Test Chatbot Controller ===\n\n";

// Récupérer un utilisateur test (premier étudiant)
$user = User::where('role', 'student')->first();
if (!$user) {
    echo "Aucun utilisateur étudiant trouvé!\n";
    exit(1);
}

echo "Utilisateur test: {$user->name} (ID: {$user->id})\n";
echo "Rôle: {$user->role}\n\n";

// Créer une instance du contrôleur
$controller = new ChatbotController();

// Tests de différentes questions
$tests = [
    "salut",
    "définition de php",
    "pourquoi",
    "total livres",
    "liste des étudiants"
];

foreach ($tests as $question) {
    echo "Question: \"$question\"\n";
    
    try {
        // Utiliser la réflexion pour appeler la méthode privée generateReply
        $reflection = new ReflectionClass($controller);
        $method = $reflection->getMethod('generateReply');
        $method->setAccessible(true);
        
        $reply = $method->invoke($controller, $question, $user->role, $user, 'test-session');
        echo "Réponse: $reply\n\n";
    } catch (Exception $e) {
        echo "ERREUR: " . $e->getMessage() . "\n";
        echo "Stack trace:\n" . $e->getTraceAsString() . "\n\n";
    }
}

echo "\n=== Test terminé ===\n";