@php
    use App\Models\BookSuggestion;
    use App\Models\BorrowRequest;
    use App\Models\Borrow;
    use Carbon\Carbon;

    $totalNotifications = 0;

    // Pour le bibliothécaire
    if(Auth::user()->role === 'librarian') {
        $pendingSuggestions = BookSuggestion::where('status', 'pending')->count();
        $overdueBooks = Borrow::where('status', 'active')
            ->where('due_date', '<', Carbon::now())
            ->count();
        $dueTodayBooks = Borrow::where('status', 'active')
            ->whereDate('due_date', Carbon::today())
            ->count();
        $pendingBorrowRequests = BorrowRequest::where('status', 'pending')->count();
        $totalNotifications = $pendingSuggestions + $overdueBooks + $dueTodayBooks + $pendingBorrowRequests;
    }
    // Pour l'admin
    else if(Auth::user()->role === 'admin') {
        $pendingSuggestions = BookSuggestion::where('status', 'pending')->count();
        $overdueBooks = Borrow::where('status', 'active')
            ->where('due_date', '<', Carbon::now())
            ->count();
        $dueTodayBooks = Borrow::where('status', 'active')
            ->whereDate('due_date', Carbon::today())
            ->count();
        $totalNotifications = $pendingSuggestions + $overdueBooks + $dueTodayBooks;
    }
    // Pour l'étudiant
    else if(Auth::user()->role === 'student') {
        // Vérifier si l'étudiant a visité la page "mes propositions" récemment
        $lastVisitKey = 'last_visit_suggestions_' . Auth::id();
        $lastVisit = session($lastVisitKey, Carbon::now()->subDays(30));
        
        // Propositions traitées depuis la dernière visite
        $processedSuggestions = BookSuggestion::where('user_id', Auth::id())
            ->whereIn('status', ['approved', 'rejected'])
            ->whereNotNull('processed_at')
            ->where('processed_at', '>', $lastVisit)
            ->count();
        
        // Livres en retard
        $myOverdueBooks = Borrow::where('user_id', Auth::id())
            ->where('status', 'active')
            ->where('due_date', '<', Carbon::now())
            ->count();
        
        // Livres à rendre dans 2 jours
        $dueSoonBooks = Borrow::where('user_id', Auth::id())
            ->where('status', 'active')
            ->whereBetween('due_date', [Carbon::now(), Carbon::now()->addDays(2)])
            ->count();
        
        $totalNotifications = $processedSuggestions + $myOverdueBooks + $dueSoonBooks;
    }
@endphp

<style>
    .notifications-dropdown {
        position: relative;
        margin-right: 10px;
    }

    .notif-btn {
        position: relative;
        background: #f5f5f5;
        border: none;
        padding: 12px 16px;
        border-radius: 12px;
        cursor: pointer;
        font-size: 20px;
        color: #666;
        transition: all 0.3s ease;
    }

    .notif-btn:hover {
        background: #e0e0e0;
        color: #1E88E5;
    }

    .notif-badge {
        position: absolute;
        top: 5px;
        right: 5px;
        background: #E53935;
        color: white;
        border-radius: 50%;
        min-width: 20px;
        height: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: 700;
        padding: 0 6px;
        box-shadow: 0 2px 8px rgba(229, 57, 53, 0.4);
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% {
            transform: scale(1);
        }
        50% {
            transform: scale(1.1);
        }
    }

    .notif-panel {
        display: none;
        position: absolute;
        top: 60px;
        right: 0;
        width: 380px;
        background: white;
        border-radius: 15px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.15);
        z-index: 1000;
        max-height: 500px;
        overflow-y: auto;
    }

    .notif-panel.show {
        display: block;
        animation: slideDown 0.3s ease;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .notif-header {
        padding: 20px;
        border-bottom: 2px solid #f0f0f0;
        position: sticky;
        top: 0;
        background: white;
        z-index: 10;
    }

    .notif-header h3 {
        margin: 0;
        font-size: 18px;
        font-weight: 800;
        color: #1a1a1a;
    }

    .notif-header p {
        margin: 5px 0 0 0;
        font-size: 12px;
        color: #666;
    }

    .notif-item {
        display: block;
        padding: 15px 20px;
        border-bottom: 1px solid #f0f0f0;
        text-decoration: none;
        transition: background 0.3s;
    }

    .notif-item:hover {
        background: #f8f9fa;
    }

    .notif-item-content {
        display: flex;
        align-items: start;
        gap: 12px;
    }

    .notif-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 18px;
        flex-shrink: 0;
    }

    .notif-icon.purple {
        background: linear-gradient(135deg, #8E24AA, #AB47BC);
    }

    .notif-icon.red {
        background: linear-gradient(135deg, #E53935, #EF5350);
    }

    .notif-icon.orange {
        background: linear-gradient(135deg, #FB8C00, #FFA726);
    }

    .notif-icon.green {
        background: linear-gradient(135deg, #43A047, #66BB6A);
    }

    .notif-text {
        flex: 1;
    }

    .notif-title {
        font-weight: 700;
        color: #1a1a1a;
        font-size: 14px;
        margin-bottom: 3px;
    }

    .notif-desc {
        font-size: 12px;
        color: #666;
    }

    .notif-empty {
        padding: 60px 20px;
        text-align: center;
    }

    .notif-empty i {
        font-size: 48px;
        color: #ddd;
        margin-bottom: 15px;
    }

    .notif-empty h4 {
        font-weight: 700;
        color: #666;
        margin-bottom: 5px;
    }

    .notif-empty p {
        font-size: 12px;
        color: #999;
    }
</style>

<div class="notifications-dropdown">
    <button onclick="toggleNotifications()" class="notif-btn">
        <i class="fas fa-bell"></i>
        @if($totalNotifications > 0)
            <span class="notif-badge">{{ $totalNotifications > 99 ? '99+' : $totalNotifications }}</span>
        @endif
    </button>
    
    <div id="notificationsPanel" class="notif-panel">
        <div class="notif-header">
            <h3>🔔 Notifications</h3>
            <p>{{ $totalNotifications }} notification(s)</p>
        </div>
        
        @if($totalNotifications > 0)
            @if(Auth::user()->role === 'librarian' || Auth::user()->role === 'admin')
                {{-- NOTIFICATIONS BIBLIOTHÉCAIRE ET ADMIN --}}
                
                @if($pendingSuggestions > 0)
                    <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('librarian.suggestions') }}" class="notif-item">
                        <div class="notif-item-content">
                            <div class="notif-icon purple">
                                <i class="fas fa-lightbulb"></i>
                            </div>
                            <div class="notif-text">
                                <div class="notif-title">{{ $pendingSuggestions }} Proposition(s)</div>
                                <div class="notif-desc">Livres proposés par les étudiants</div>
                            </div>
                        </div>
                    </a>
                @endif

                @if(isset($pendingBorrowRequests) && $pendingBorrowRequests > 0)
                    <a href="{{ route('librarian.borrow-requests') }}" class="notif-item">
                        <div class="notif-item-content">
                            <div class="notif-icon green">
                                <i class="fas fa-paper-plane"></i>
                            </div>
                            <div class="notif-text">
                                <div class="notif-title">{{ $pendingBorrowRequests }} Demande(s) d'emprunt</div>
                                <div class="notif-desc">Demandes envoyées par les étudiants</div>
                            </div>
                        </div>
                    </a>
                @endif
                
                @if($overdueBooks > 0)
                    <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('librarian.borrows') }}?filter=overdue" class="notif-item">
                        <div class="notif-item-content">
                            <div class="notif-icon red">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <div class="notif-text">
                                <div class="notif-title">{{ $overdueBooks }} Retard(s)</div>
                                <div class="notif-desc">Livres non retournés à temps</div>
                            </div>
                        </div>
                    </a>
                @endif
                
                @if($dueTodayBooks > 0)
                    <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('librarian.borrows') }}?filter=today" class="notif-item">
                        <div class="notif-item-content">
                            <div class="notif-icon orange">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="notif-text">
                                <div class="notif-title">{{ $dueTodayBooks }} À rendre aujourd'hui</div>
                                <div class="notif-desc">Échéance du jour</div>
                            </div>
                        </div>
                    </a>
                @endif
            @else
                {{-- NOTIFICATIONS ÉTUDIANT --}}
                
                @if($processedSuggestions > 0)
                    <a href="{{ route('student.my-suggestions') }}" class="notif-item" onclick="markSuggestionsAsRead()">
                        <div class="notif-item-content">
                            <div class="notif-icon green">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="notif-text">
                                <div class="notif-title">{{ $processedSuggestions }} Proposition(s) traitée(s)</div>
                                <div class="notif-desc">Réponse du bibliothécaire disponible</div>
                            </div>
                        </div>
                    </a>
                @endif
                
                @if($myOverdueBooks > 0)
                    <a href="{{ route('student.history') }}" class="notif-item">
                        <div class="notif-item-content">
                            <div class="notif-icon red">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <div class="notif-text">
                                <div class="notif-title">{{ $myOverdueBooks }} Livre(s) en retard</div>
                                <div class="notif-desc">Veuillez retourner au plus vite</div>
                            </div>
                        </div>
                    </a>
                @endif
                
                @if($dueSoonBooks > 0)
                    <a href="{{ route('student.dashboard') }}" class="notif-item">
                        <div class="notif-item-content">
                            <div class="notif-icon orange">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="notif-text">
                                <div class="notif-title">{{ $dueSoonBooks }} Livre(s) à rendre bientôt</div>
                                <div class="notif-desc">À retourner dans 2 jours</div>
                            </div>
                        </div>
                    </a>
                @endif
            @endif
        @else
            <div class="notif-empty">
                <i class="fas fa-check-circle"></i>
                <h4>Aucune notification</h4>
                <p>Tout est à jour !</p>
            </div>
        @endif
    </div>
</div>

<script>
    function toggleNotifications() {
        const panel = document.getElementById('notificationsPanel');
        panel.classList.toggle('show');
    }
    
    function markSuggestionsAsRead() {
        // Envoyer une requête AJAX pour marquer comme lu
        fetch('{{ route("student.mark-suggestions-read") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        });
    }
    
    // Fermer en cliquant ailleurs
    document.addEventListener('click', function(e) {
        const panel = document.getElementById('notificationsPanel');
        const dropdown = e.target.closest('.notifications-dropdown');
        
        if (!dropdown && panel.classList.contains('show')) {
            panel.classList.remove('show');
        }
    });
</script>
