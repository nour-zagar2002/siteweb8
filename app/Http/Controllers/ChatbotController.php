<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrow;
use App\Models\User;
use App\Models\BookSuggestion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ChatbotController extends Controller
{
    public function processMessage(Request $request)
    {
        $message = strtolower(trim($request->input('message')));
        $user = Auth::user();
        $role = $user->role;

        // Détection d'intention commune
        if ($this->containsKeywords($message, ['bonjour', 'salut', 'hello', 'hi'])) {
            return $this->greetUser($user);
        }

        if ($this->containsKeywords($message, ['aide', 'help', 'commandes'])) {
            return $this->showHelp($user);
        }

        // ========== ÉTUDIANT ==========
        if ($role === 'student') {
            return $this->handleStudentMessage($message, $user);
        }

        // ========== BIBLIOTHÉCAIRE ==========
        if ($role === 'librarian') {
            return $this->handleLibrarianMessage($message, $user);
        }

        // ========== ADMIN ==========
        if ($role === 'admin') {
            return $this->handleAdminMessage($message, $user);
        }

        // Réponse par défaut
        return response()->json([
            'reply' => "Désolé, je n'ai pas compris. 😅 Tapez **aide** pour voir mes commandes !",
            'suggestions' => ['Aide']
        ]);
    }

    // ==================== GESTION ÉTUDIANT ====================
    private function handleStudentMessage($message, $user)
    {
        if ($this->containsKeywords($message, ['rechercher', 'chercher', 'trouver', 'livre'])) {
            return $this->searchBooks($message);
        }

        if ($this->containsKeywords($message, ['mes emprunts', 'emprunts', 'livres empruntés'])) {
            return $this->getUserBorrows($user);
        }

        if ($this->containsKeywords($message, ['retard', 'en retard'])) {
            return $this->checkOverdue($user);
        }

        if ($this->containsKeywords($message, ['proposer', 'suggérer', 'nouveau livre'])) {
            return response()->json([
                'reply' => "💡 Pour proposer un livre, allez dans **Proposer un livre** dans le menu !",
                'suggestions' => ['Rechercher un livre', 'Mes emprunts']
            ]);
        }

        return response()->json([
            'reply' => "Je n'ai pas compris. 😅 Tapez **aide** pour voir ce que je peux faire !",
            'suggestions' => ['Aide', 'Rechercher un livre', 'Mes emprunts']
        ]);
    }

    // ==================== GESTION BIBLIOTHÉCAIRE ====================
    private function handleLibrarianMessage($message, $user)
    {
        if ($this->containsKeywords($message, ['statistiques', 'stats', 'chiffres'])) {
            return $this->getLibrarianStats();
        }

        if ($this->containsKeywords($message, ['retards', 'retard', 'en retard', 'overdue'])) {
            return $this->getOverdueBooks();
        }

        if ($this->containsKeywords($message, ['propositions', 'suggestions', 'demandes'])) {
            return $this->getPendingSuggestions();
        }

        if ($this->containsKeywords($message, ['étudiant', 'chercher étudiant', 'étudiants'])) {
            return response()->json([
                'reply' => "🔍 Pour chercher un étudiant, allez dans **Gérer les Étudiants** !",
                'suggestions' => ['Statistiques', 'Retards', 'Propositions']
            ]);
        }

        if ($this->containsKeywords($message, ['livres', 'livre', 'catalogue'])) {
            return response()->json([
                'reply' => "📚 Pour gérer les livres, allez dans **Gérer les Livres** !\n\nVous pouvez ajouter, modifier ou supprimer des livres.",
                'suggestions' => ['Statistiques', 'Retards']
            ]);
        }

        return response()->json([
            'reply' => "Je n'ai pas compris. 😅\n\nTapez **aide** pour voir mes commandes !",
            'suggestions' => ['Aide', 'Statistiques', 'Retards']
        ]);
    }

    // ==================== GESTION ADMIN ====================
    private function handleAdminMessage($message, $user)
    {
        if ($this->containsKeywords($message, ['statistiques', 'stats', 'dashboard'])) {
            return $this->getAdminStats();
        }

        if ($this->containsKeywords($message, ['bibliothécaires', 'librarians'])) {
            return $this->getLibrariansInfo();
        }

        if ($this->containsKeywords($message, ['paramètres', 'settings', 'configuration'])) {
            return response()->json([
                'reply' => "⚙️ Pour modifier les paramètres, allez dans **Paramètres** !",
                'suggestions' => ['Statistiques', 'Bibliothécaires']
            ]);
        }

        return response()->json([
            'reply' => "Je n'ai pas compris. Tapez **aide** pour voir mes commandes !",
            'suggestions' => ['Aide', 'Statistiques', 'Bibliothécaires']
        ]);
    }

    // ==================== FONCTIONS COMMUNES ====================
    private function containsKeywords($message, $keywords)
    {
        foreach ($keywords as $keyword) {
            if (strpos($message, $keyword) !== false) {
                return true;
            }
        }
        return false;
    }

    private function greetUser($user)
    {
        $hour = Carbon::now()->hour;
        $greeting = $hour < 12 ? 'Bonjour' : ($hour < 18 ? 'Bon après-midi' : 'Bonsoir');

        $roleText = [
            'student' => '🎓 Étudiant',
            'librarian' => '📚 Bibliothécaire',
            'admin' => '👑 Administrateur'
        ];

        $reply = "$greeting **{$user->name}** ! 👋\n\n";
        $reply .= "Je suis votre assistant (" . $roleText[$user->role] . ").\n";
        $reply .= "Comment puis-je vous aider ?";

        $suggestions = $user->role === 'student' 
            ? ['Rechercher un livre', 'Mes emprunts', 'Aide']
            : ($user->role === 'librarian' 
                ? ['Statistiques', 'Retards', 'Aide']
                : ['Statistiques', 'Bibliothécaires', 'Aide']);

        return response()->json([
            'reply' => $reply,
            'suggestions' => $suggestions
        ]);
    }

    private function showHelp($user)
    {
        $role = $user->role;

        if ($role === 'student') {
            $reply = "🤖 **Commandes Étudiant :**\n\n";
            $reply .= "🔍 Rechercher un livre\n";
            $reply .= "📖 Mes emprunts\n";
            $reply .= "⚠️ Vérifier les retards\n";
            $reply .= "💡 Proposer un livre\n";
            $suggestions = ['Rechercher un livre', 'Mes emprunts'];
        } elseif ($role === 'librarian') {
            $reply = "🤖 **Commandes Bibliothécaire :**\n\n";
            $reply .= "📊 Statistiques\n";
            $reply .= "⚠️ Voir les retards\n";
            $reply .= "💡 Propositions en attente\n";
            $reply .= "🔍 Chercher un étudiant\n";
            $suggestions = ['Statistiques', 'Retards'];
        } else {
            $reply = "🤖 **Commandes Admin :**\n\n";
            $reply .= "📊 Statistiques globales\n";
            $reply .= "👥 Gérer les bibliothécaires\n";
            $reply .= "⚙️ Paramètres système\n";
            $suggestions = ['Statistiques', 'Bibliothécaires'];
        }

        return response()->json([
            'reply' => $reply,
            'suggestions' => $suggestions
        ]);
    }

    // ==================== FONCTIONS ÉTUDIANT ====================
    private function searchBooks($message)
    {
        $searchTerm = trim(str_replace(['rechercher', 'chercher', 'trouver', 'livre'], '', $message));

        if (empty($searchTerm)) {
            return response()->json([
                'reply' => "📚 Quel livre cherchez-vous ?\n\nDonnez-moi un titre ou un auteur !",
                'suggestions' => []
            ]);
        }

        $books = Book::where('title', 'LIKE', "%$searchTerm%")
            ->orWhere('author', 'LIKE', "%$searchTerm%")
            ->limit(5)
            ->get();

        if ($books->isEmpty()) {
            return response()->json([
                'reply' => "Aucun livre trouvé pour \"**$searchTerm**\" 😔",
                'suggestions' => ['Proposer ce livre']
            ]);
        }

        $reply = "Résultats pour \"**$searchTerm**\" :\n\n";
        foreach ($books as $book) {
            $status = $book->available_copies > 0 ? '✅ Disponible' : '❌ Emprunté';
            $reply .= "**{$book->title}**\n";
            $reply .= "Auteur: {$book->author}\n";
            $reply .= "Statut: $status\n\n";
        }

        return response()->json([
            'reply' => $reply,
            'suggestions' => ['Rechercher autre chose', 'Mes emprunts']
        ]);
    }

    private function getUserBorrows($user)
    {
        $borrows = Borrow::where('user_id', $user->id)
            ->where('status', 'active')
            ->with('book')
            ->get();

        if ($borrows->isEmpty()) {
            return response()->json([
                'reply' => "Aucun livre emprunté actuellement. 📚",
                'suggestions' => ['Rechercher un livre']
            ]);
        }

        $reply = "📖 **Vos emprunts actuels :**\n\n";
        foreach ($borrows as $borrow) {
            $daysLeft = Carbon::now()->diffInDays($borrow->due_date, false);
            $status = $daysLeft < 0 
                ? "⚠️ Retard de " . abs($daysLeft) . " jour(s)" 
                : "✅ À rendre dans $daysLeft jour(s)";
            
            $reply .= "**{$borrow->book->title}**\n";
            $reply .= "Retour: " . $borrow->due_date->format('d/m/Y') . "\n";
            $reply .= "$status\n\n";
        }

        return response()->json([
            'reply' => $reply,
            'suggestions' => ['Rechercher un livre']
        ]);
    }

    private function checkOverdue($user)
    {
        $overdue = Borrow::where('user_id', $user->id)
            ->where('status', 'active')
            ->where('due_date', '<', Carbon::now())
            ->count();

        if ($overdue > 0) {
            return response()->json([
                'reply' => "⚠️ Vous avez **$overdue livre(s) en retard** !\n\nRetournez-les vite !",
                'suggestions' => ['Mes emprunts']
            ]);
        }

        return response()->json([
            'reply' => "✅ Aucun retard ! Vous êtes à jour ! 🎉",
            'suggestions' => ['Mes emprunts', 'Rechercher un livre']
        ]);
    }

    // ==================== FONCTIONS BIBLIOTHÉCAIRE ====================
    private function getLibrarianStats()
    {
        $totalBooks = Book::count();
        $activeBorrows = Borrow::where('status', 'active')->count();
        $overdue = Borrow::where('status', 'active')
            ->where('due_date', '<', Carbon::now())
            ->count();
        $pending = BookSuggestion::where('status', 'pending')->count();

        $reply = "📊 **Statistiques :**\n\n";
        $reply .= "📚 Total livres: **$totalBooks**\n";
        $reply .= "📖 Emprunts actifs: **$activeBorrows**\n";
        $reply .= "⚠️ En retard: **$overdue**\n";
        $reply .= "💡 Propositions: **$pending**\n";

        return response()->json([
            'reply' => $reply,
            'suggestions' => ['Retards', 'Propositions']
        ]);
    }

    private function getOverdueBooks()
    {
        $overdue = Borrow::where('status', 'active')
            ->where('due_date', '<', Carbon::now())
            ->count();

        return response()->json([
            'reply' => "⚠️ Il y a **$overdue livre(s) en retard** actuellement.\n\nConsultez la page Emprunts pour plus de détails.",
            'suggestions' => ['Statistiques']
        ]);
    }

    private function getPendingSuggestions()
    {
        $pending = BookSuggestion::where('status', 'pending')->count();

        return response()->json([
            'reply' => "💡 Vous avez **$pending proposition(s)** en attente.\n\nAllez dans Propositions pour les traiter !",
            'suggestions' => ['Statistiques', 'Retards']
        ]);
    }

    // ==================== FONCTIONS ADMIN ====================
    private function getAdminStats()
    {
        $totalBooks = Book::count();
        $totalStudents = User::where('role', 'student')->count();
        $totalLibrarians = User::where('role', 'librarian')->count();
        $activeBorrows = Borrow::where('status', 'active')->count();

        $reply = "📊 **Statistiques Globales :**\n\n";
        $reply .= "📚 Total livres: **$totalBooks**\n";
        $reply .= "🎓 Étudiants: **$totalStudents**\n";
        $reply .= "👥 Bibliothécaires: **$totalLibrarians**\n";
        $reply .= "📖 Emprunts actifs: **$activeBorrows**\n";

        return response()->json([
            'reply' => $reply,
            'suggestions' => ['Bibliothécaires']
        ]);
    }

    private function getLibrariansInfo()
    {
        $totalLibrarians = User::where('role', 'librarian')->count();
        $active = User::where('role', 'librarian')->where('is_active', true)->count();

        $reply = "👥 **Bibliothécaires :**\n\n";
        $reply .= "Total: **$totalLibrarians**\n";
        $reply .= "Actifs: **$active**\n\n";
        $reply .= "Allez dans Gérer Bibliothécaires pour plus de détails.";

        return response()->json([
            'reply' => $reply,
            'suggestions' => ['Statistiques']
        ]);
    }
}