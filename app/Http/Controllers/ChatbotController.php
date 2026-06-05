<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrow;
use App\Models\User;
use App\Models\BookSuggestion;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatbotController extends Controller
{
    public function chat(Request $request)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        $user = Auth::user();

        try {
            $reply = $this->generateReply($validated['message'], $user);

            return response()->json([
                'success' => true,
                'message' => $reply,
            ]);
        } catch (\Exception $e) {
            Log::error('Chatbot error', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => true,
                'message' => "Désolé, une erreur est survenue. Veuillez réessayer.",
            ]);
        }
    }

    private function generateReply(string $message, User $user): string
    {
        $lower = mb_strtolower($message);

        // Salutations
        if ($this->isGreeting($lower)) {
            return $this->greet($user);
        }

        // Remerciements
        if ($this->isThanks($lower)) {
            return "Avec plaisir ! N'hésitez pas si vous avez d'autres questions. 😊";
        }

        // Au revoir
        if ($this->isGoodbye($lower)) {
            return "Au revoir ! Bonne journée ! 😊";
        }

        // Essayer OpenAI d'abord
        $apiKey = env('OPENAI_API_KEY');
        
        if ($apiKey && strlen($apiKey) > 40 && str_starts_with($apiKey, 'sk-')) {
            try {
                return $this->callOpenAI($message, $user);
            } catch (\Exception $e) {
                Log::warning('OpenAI failed, using fallback', ['error' => $e->getMessage()]);
                // Continue vers le fallback local
            }
        }

        // Fallback local
        return $this->localResponse($message, $user);
    }

    private function callOpenAI(string $message, User $user): string
    {
        $systemPrompt = $this->getSystemPrompt($user);

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('OPENAI_API_KEY'),
            'Content-Type' => 'application/json',
        ])
        ->timeout(30)
        ->post('https://api.openai.com/v1/chat/completions', [
            'model' => 'gpt-3.5-turbo',
            'messages' => [
                ['role' => 'system', 'content' => $systemPrompt],
                ['role' => 'user', 'content' => $message],
            ],
            'max_tokens' => 1000,
            'temperature' => 0.7,
        ]);

        if (!$response->successful()) {
            throw new \Exception('OpenAI API error: ' . $response->status());
        }

        $content = $response->json('choices.0.message.content');
        
        if (!$content) {
            throw new \Exception('No content in OpenAI response');
        }

        return trim($content);
    }

    private function getSystemPrompt(User $user): string
    {
        $role = $user->role;
        $program = $user->program ?? 'non spécifié';

        $prompt = "Tu es l'assistant IA d'ISIMG QRBooks, système de gestion de bibliothèque de l'ISIMG Gabès (Tunisie).\n\n";

        $prompt .= "📚 INFORMATIONS SYSTÈME :\n";
        $prompt .= "- Limite d'emprunt : 3 livres maximum par étudiant\n";
        $prompt .= "- Durée d'emprunt : 14 jours\n";
        $prompt .= "- Chaque livre possède un QR code unique scannable\n";
        $prompt .= "- Système de notifications automatiques pour rappels et retards\n";
        $prompt .= "- Les étudiants peuvent proposer de nouveaux livres\n";
        $prompt .= "- Catalogue consultable par titre, auteur, catégorie\n\n";

        switch ($role) {
            case 'student':
                $activeBorrows = Borrow::where('user_id', $user->id)->where('status', 'active')->count();
                $overdueCount = Borrow::where('user_id', $user->id)
                    ->where('status', 'active')
                    ->where('due_date', '<', Carbon::now())
                    ->count();
                
                $prompt .= "👤 UTILISATEUR : Étudiant - {$user->name}\n";
                $prompt .= "Programme : {$program}\n";
                $prompt .= "Emprunts actuels : {$activeBorrows}/3\n";
                $prompt .= "Livres en retard : {$overdueCount}\n\n";
                
                $prompt .= "FONCTIONNALITÉS DISPONIBLES :\n";
                $prompt .= "- 📚 Consulter le catalogue\n";
                $prompt .= "- 📱 Scanner un QR code pour vérifier disponibilité\n";
                $prompt .= "- 📖 Voir ses emprunts en cours\n";
                $prompt .= "- 📝 Proposer un nouveau livre\n";
                $prompt .= "- 🔔 Recevoir des notifications\n";
                $prompt .= "- ⚙️ Gérer son profil et mot de passe\n";
                break;

            case 'librarian':
                $totalBooks = Book::count();
                $activeBorrows = Borrow::where('status', 'active')->count();
                $pendingSuggestions = BookSuggestion::where('status', 'pending')->count();
                
                $prompt .= "👨‍💼 UTILISATEUR : Bibliothécaire - {$user->name}\n";
                $prompt .= "Livres dans le système : {$totalBooks}\n";
                $prompt .= "Emprunts actifs : {$activeBorrows}\n";
                $prompt .= "Propositions en attente : {$pendingSuggestions}\n\n";
                
                $prompt .= "FONCTIONNALITÉS DISPONIBLES :\n";
                $prompt .= "- 📚 Ajouter/modifier/supprimer des livres\n";
                $prompt .= "- 🖨️ Générer et imprimer des QR codes\n";
                $prompt .= "- 📖 Enregistrer emprunts et retours\n";
                $prompt .= "- 👥 Consulter profils étudiants\n";
                $prompt .= "- 📝 Valider/rejeter propositions étudiants\n";
                $prompt .= "- 📊 Voir statistiques bibliothèque\n";
                break;

            case 'admin':
                $totalUsers = User::count();
                $totalBooks = Book::count();
                $overdueCount = Borrow::where('status', 'active')
                    ->where('due_date', '<', Carbon::now())
                    ->count();
                
                $prompt .= "👑 UTILISATEUR : Administrateur - {$user->name}\n";
                $prompt .= "Total utilisateurs : {$totalUsers}\n";
                $prompt .= "Total livres : {$totalBooks}\n";
                $prompt .= "Retards actuels : {$overdueCount}\n\n";
                
                $prompt .= "FONCTIONNALITÉS DISPONIBLES :\n";
                $prompt .= "- 👥 Gérer utilisateurs (étudiants, bibliothécaires)\n";
                $prompt .= "- 📊 Statistiques globales du système\n";
                $prompt .= "- ⚙️ Configuration paramètres système\n";
                $prompt .= "- 🔄 Supervision des retards\n";
                break;
        }

        $prompt .= "\n💡 TES CAPACITÉS :\n";
        $prompt .= "- Réponds à TOUTES les questions (bibliothèque, informatique, général)\n";
        $prompt .= "- Explique les fonctionnalités du système\n";
        $prompt .= "- Guide l'utilisateur étape par étape\n";
        $prompt .= "- Parle en français, de manière amicale et professionnelle\n";
        $prompt .= "- Utilise des emojis appropriés\n";
        $prompt .= "- Sois précis, utile et pédagogue\n\n";

        $prompt .= "⚠️ IMPORTANT : Base-toi sur les données ci-dessus pour répondre aux questions sur le système.";

        return $prompt;
    }

    private function localResponse(string $message, User $user): string
    {
        $lower = mb_strtolower($message);
        $role = $user->role;

        // Recherche de livres
        if (preg_match('/\b(cherche|trouve|recherche|livre|python|sql|réseau|programmation)\b/', $lower)) {
            return $this->searchBooks($message);
        }

        // Mes emprunts
        if (preg_match('/\b(mes emprunts|emprunts en cours|mes livres)\b/', $lower)) {
            return $this->myBorrows($user);
        }

        // Retards
        if (preg_match('/\b(retard|en retard)\b/', $lower)) {
            return $this->overdueInfo($role, $user);
        }

        // Statistiques
        if (preg_match('/\b(statistiques|stats)\b/', $lower)) {
            return $this->statsInfo();
        }

        // Aide
        if (preg_match('/\b(aide|help|comment|fonction)\b/', $lower)) {
            return $this->help($role);
        }

        // Réponse par défaut
        return $this->defaultResponse($role);
    }

    // ===== Détection d'intentions =====

    private function isGreeting(string $msg): bool
    {
        return preg_match('/^(bonjour|bonsoir|salut|hello|hi|salam|bjr|bsr|hey)\b/', $msg) === 1;
    }

    private function isThanks(string $msg): bool
    {
        return preg_match('/\b(merci|thanks|parfait)\b/', $msg) === 1;
    }

    private function isGoodbye(string $msg): bool
    {
        return preg_match('/\b(au revoir|bye|a plus|goodbye)\b/', $msg) === 1;
    }

    // ===== Réponses =====

    private function greet(User $user): string
    {
        $hour = (int) Carbon::now()->format('H');
        $greeting = $hour < 18 ? 'Bonjour' : 'Bonsoir';
        
        return "{$greeting} {$user->name} ! 😊\n\nJe suis votre assistant ISIMG QRBooks. Comment puis-je vous aider aujourd'hui ?\n\n💡 Vous pouvez me demander :\n- Chercher un livre\n- Voir vos emprunts\n- Consulter les statistiques\n- Aide sur les fonctionnalités";
    }

    private function help(string $role): string
    {
        $base = "Voici ce que je peux faire pour vous :\n\n";
        
        switch ($role) {
            case 'student':
                return $base . 
                    "📚 Rechercher des livres dans le catalogue\n" .
                    "📖 Consulter vos emprunts en cours\n" .
                    "⏰ Vérifier vos retards éventuels\n" .
                    "📱 Scanner un QR code\n" .
                    "📝 Proposer un nouveau livre\n" .
                    "📊 Voir les statistiques\n" .
                    "🔒 Changer votre mot de passe\n\n" .
                    "Posez-moi vos questions ! 😊";
                    
            case 'librarian':
                return $base .
                    "📚 Gérer le catalogue (ajouter, modifier, supprimer)\n" .
                    "🖨️ Générer des QR codes\n" .
                    "📖 Enregistrer emprunts et retours\n" .
                    "👥 Consulter profils étudiants\n" .
                    "📝 Valider/rejeter propositions\n" .
                    "📊 Consulter statistiques\n" .
                    "⏰ Gérer les retards";
                    
            case 'admin':
                return $base .
                    "👥 Gérer les utilisateurs\n" .
                    "📊 Statistiques globales\n" .
                    "⚙️ Paramètres système\n" .
                    "🔄 Supervision des retards";
                    
            default:
                return "Je suis l'assistant ISIMG QRBooks. Posez-moi vos questions !";
        }
    }

    private function searchBooks(string $query): string
    {
        $terms = $this->extractTerms($query);
        
        if (empty($terms) || strlen($terms) < 2) {
            return "🔍 Je peux chercher dans le catalogue.\n\nQuel livre, auteur ou catégorie vous intéresse ?\n\nExemples : 'Python', 'SQL', 'réseau', 'base de données'...";
        }

        try {
            $books = Book::where(function ($q) use ($terms) {
                    foreach (explode(' ', $terms) as $kw) {
                        if (mb_strlen($kw) > 2) {
                            $q->orWhere('title', 'like', "%{$kw}%")
                              ->orWhere('author', 'like', "%{$kw}%")
                              ->orWhere('category', 'like', "%{$kw}%");
                        }
                    }
                })
                ->orderBy('title')
                ->limit(8)
                ->get();

            if ($books->isEmpty()) {
                return "❌ Aucun livre trouvé pour \"{$terms}\".\n\nEssayez : programmation, Python, SQL, réseau, base de données...";
            }

            $reply = "📚 Résultats pour \"{$terms}\" ({$books->count()}) :\n\n";
            foreach ($books as $book) {
                $status = $book->available > 0 
                    ? "✅ Disponible ({$book->available})" 
                    : "❌ Non disponible";
                $reply .= "▸ {$book->title}\n";
                $reply .= "  Auteur : {$book->author}\n";
                $reply .= "  Catégorie : {$book->category}\n";
                $reply .= "  Statut : {$status}\n\n";
            }
            return $reply;
        } catch (\Exception $e) {
            return "❌ Erreur lors de la recherche. Veuillez réessayer.";
        }
    }

    private function extractTerms(string $msg): string
    {
        $stopWords = ['je', 'veux', 'voudrais', 'cherche', 'recherche', 'trouver',
            'un', 'une', 'des', 'de', 'du', 'le', 'la', 'les', 'livres', 'livre', 
            'svp', 'stp', 'tous', 'tout', 'disponible'];

        $words = preg_split('/[^a-z0-9]+/', mb_strtolower($msg), -1, PREG_SPLIT_NO_EMPTY);
        $words = array_filter($words, function ($w) use ($stopWords) {
            return mb_strlen($w) >= 2 && !in_array($w, $stopWords);
        });

        return implode(' ', $words);
    }

    private function myBorrows(User $user): string
    {
        try {
            $borrows = Borrow::with('book')
                ->where('user_id', $user->id)
                ->where('status', 'active')
                ->orderBy('due_date')
                ->get();

            if ($borrows->isEmpty()) {
                return "📖 Vous n'avez aucun emprunt en cours.\n\nVous pouvez emprunter jusqu'à 3 livres pendant 14 jours.";
            }

            $reply = "📖 Vos emprunts en cours ({$borrows->count()}/3) :\n\n";
            foreach ($borrows as $b) {
                $dueDate = $b->due_date->format('d/m/Y');
                $isOverdue = Carbon::now()->isAfter($b->due_date);
                $daysLeft = Carbon::now()->diffInDays($b->due_date, false);
                
                if ($isOverdue) {
                    $status = "⚠️ RETARD de " . abs($daysLeft) . " jour(s)";
                } elseif ($daysLeft <= 2) {
                    $status = "⏰ À rendre dans {$daysLeft} jour(s)";
                } else {
                    $status = "✅ À rendre le {$dueDate}";
                }
                
                $reply .= "▸ {$b->book->title}\n";
                $reply .= "  {$status}\n\n";
            }
            return $reply;
        } catch (\Exception $e) {
            return "❌ Erreur lors de la récupération de vos emprunts.";
        }
    }

    private function overdueInfo(string $role, User $user): string
    {
        try {
            if ($role === 'student') {
                $overdue = Borrow::with('book')
                    ->where('user_id', $user->id)
                    ->where('status', 'active')
                    ->where('due_date', '<', Carbon::now())
                    ->get();

                if ($overdue->isEmpty()) {
                    return "✅ Excellent ! Vous n'avez aucun livre en retard. 🎉";
                }

                $reply = "⚠️ Vous avez {$overdue->count()} livre(s) en retard :\n\n";
                foreach ($overdue as $b) {
                    $days = Carbon::now()->diffInDays($b->due_date);
                    $reply .= "▸ {$b->book->title}\n";
                    $reply .= "  Retard : {$days} jour(s)\n\n";
                }
                return $reply . "Veuillez les retourner au plus vite pour éviter les pénalités.";
            }

            // Pour bibliothécaire/admin
            $count = Borrow::where('status', 'active')
                ->where('due_date', '<', Carbon::now())
                ->count();

            if ($count === 0) {
                return "✅ Aucun retard actuellement.";
            }

            return "📋 Il y a actuellement {$count} emprunt(s) en retard.\n\nConsultez le dashboard pour plus de détails.";
        } catch (\Exception $e) {
            return "❌ Erreur lors de la vérification des retards.";
        }
    }

    private function statsInfo(): string
    {
        try {
            $totalBooks = Book::count();
            $totalStudents = User::where('role', 'student')->count();
            $activeBorrows = Borrow::where('status', 'active')->count();
            $overdue = Borrow::where('status', 'active')
                ->where('due_date', '<', Carbon::now())
                ->count();

            return "📊 Statistiques ISIMG QRBooks :\n\n" .
                   "📚 Livres : {$totalBooks}\n" .
                   "👥 Étudiants : {$totalStudents}\n" .
                   "📖 Emprunts actifs : {$activeBorrows}\n" .
                   "⚠️ Retards : {$overdue}";
        } catch (\Exception $e) {
            return "❌ Erreur lors du calcul des statistiques.";
        }
    }

    private function defaultResponse(string $role): string
    {
        $responses = [
            "Je suis l'assistant ISIMG QRBooks. 😊\n\nComment puis-je vous aider ?\n\n💡 Essayez :\n- 'cherche un livre sur Python'\n- 'mes emprunts'\n- 'statistiques'\n- 'aide'",
            "Je suis là pour vous aider ! 😊\n\nQue voulez-vous savoir sur la bibliothèque ?",
            "Posez-moi vos questions sur ISIMG QRBooks !\n\n📚 Livres | 📖 Emprunts | 📊 Stats | ❓ Aide"
        ];

        return $responses[array_rand($responses)];
    }
}