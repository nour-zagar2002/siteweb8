@extends('layouts.app')

@section('title', 'Dashboard Administrateur')

@section('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap');

    * {
        font-family: 'Outfit', -apple-system, BlinkMacSystemFont, sans-serif !important;
    }

    body {
        background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%) !important;
    }

    .dashboard {
        padding: 40px 0;
        min-height: calc(100vh - 200px);
    }

    .dashboard-header {
        background: white;
        border-radius: 20px;
        padding: 30px 40px;
        margin-bottom: 30px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .welcome-section h1 {
        font-size: 32px;
        font-weight: 900;
        background: linear-gradient(135deg, #E53935, #EF5350);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        margin-bottom: 5px;
    }

    .welcome-section p {
        color: #666;
        font-size: 14px;
    }

    .quick-actions {
        display: flex;
        gap: 15px;
    }

    .quick-btn {
        padding: 12px 24px;
        border-radius: 12px;
        border: none;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 8px;
        text-decoration: none;
    }

    .quick-btn-primary {
        background: linear-gradient(135deg, #E53935, #EF5350);
        color: white;
        box-shadow: 0 8px 20px rgba(229, 57, 53, 0.3);
    }

    .quick-btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(229, 57, 53, 0.4);
    }

    .quick-btn-secondary {
        background: white;
        color: #E53935;
        border: 2px solid #E53935;
    }

    .quick-btn-secondary:hover {
        background: #FFEBEE;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 25px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: white;
        border-radius: 20px;
        padding: 30px;
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 5px;
        background: linear-gradient(90deg, var(--card-color-1), var(--card-color-2));
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
    }

    .stat-card.red { --card-color-1: #E53935; --card-color-2: #EF5350; }
    .stat-card.blue { --card-color-1: #1E88E5; --card-color-2: #42A5F5; }
    .stat-card.green { --card-color-1: #43A047; --card-color-2: #66BB6A; }
    .stat-card.orange { --card-color-1: #FB8C00; --card-color-2: #FFA726; }
    .stat-card.purple { --card-color-1: #8E24AA; --card-color-2: #AB47BC; }
    .stat-card.teal { --card-color-1: #00897B; --card-color-2: #26A69A; }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        margin-bottom: 20px;
        background: linear-gradient(135deg, var(--card-color-1), var(--card-color-2));
        color: white;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }

    .stat-value {
        font-size: 36px;
        font-weight: 900;
        color: #1a1a1a;
        margin-bottom: 5px;
    }

    .stat-label {
        font-size: 14px;
        color: #666;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .charts-section {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 25px;
        margin-bottom: 30px;
    }

    .chart-card {
        background: white;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }

    .chart-title {
        font-size: 20px;
        font-weight: 800;
        color: #1a1a1a;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .chart-title i {
        color: #E53935;
    }

    .chart-container {
        position: relative;
        height: 300px;
    }

    .activity-section {
        background: white;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }

    .activity-item {
        padding: 20px;
        border-radius: 12px;
        background: #f8f9fa;
        margin-bottom: 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: all 0.3s ease;
    }

    .activity-item:hover {
        background: #FFEBEE;
        transform: translateX(5px);
    }

    .activity-info {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .activity-icon {
        width: 45px;
        height: 45px;
        border-radius: 12px;
        background: linear-gradient(135deg, #E53935, #EF5350);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .activity-details h4 {
        font-size: 15px;
        font-weight: 700;
        color: #1a1a1a;
        margin-bottom: 3px;
    }

    .activity-details p {
        font-size: 13px;
        color: #666;
    }

    .activity-date {
        font-size: 12px;
        color: #999;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .dashboard-header {
            flex-direction: column;
            gap: 20px;
            text-align: center;
        }
        .quick-actions {
            flex-direction: column;
            width: 100%;
        }
        .stats-grid {
            grid-template-columns: 1fr;
        }
        .charts-section {
            grid-template-columns: 1fr;
        }
    }
</style>
@endsection

@section('content')
<div class="dashboard">
    <div class="container">
        
        <div class="dashboard-header">
            <div class="welcome-section">
                <h1>👑 Panneau Administrateur</h1>
                <p>Bienvenue, {{ Auth::user()->name }}</p>
            </div>
            <div class="quick-actions">
                <a href="{{ route('admin.librarians') }}" class="quick-btn quick-btn-primary">
                    <i class="fas fa-users"></i>
                    Gérer Bibliothécaires
                </a>
                <a href="{{ route('admin.settings') }}" class="quick-btn quick-btn-secondary">
                    <i class="fas fa-cog"></i>
                    Paramètres
                </a>
            </div>
        </div>

        <div class="stats-grid">
            <div class="stat-card blue">
                <div class="stat-icon"><i class="fas fa-books"></i></div>
                <div class="stat-value">{{ $stats['total_books'] }}</div>
                <div class="stat-label">Total Livres</div>
            </div>

            <div class="stat-card green">
                <div class="stat-icon"><i class="fas fa-user-graduate"></i></div>
                <div class="stat-value">{{ $stats['total_students'] }}</div>
                <div class="stat-label">Étudiants</div>
            </div>

            <div class="stat-card purple">
                <div class="stat-icon"><i class="fas fa-user-tie"></i></div>
                <div class="stat-value">{{ $stats['total_librarians'] }}</div>
                <div class="stat-label">Bibliothécaires</div>
            </div>

            <div class="stat-card orange">
                <div class="stat-icon"><i class="fas fa-hand-holding-book"></i></div>
                <div class="stat-value">{{ $stats['active_borrows'] }}</div>
                <div class="stat-label">Emprunts Actifs</div>
            </div>

            <div class="stat-card teal">
                <div class="stat-icon"><i class="fas fa-chart-line"></i></div>
                <div class="stat-value">{{ $stats['total_borrows'] }}</div>
                <div class="stat-label">Total Emprunts</div>
            </div>

            <a href="{{ route('admin.retards') }}" style="text-decoration: none;">
                <div class="stat-card red">
                    <div class="stat-icon"><i class="fas fa-exclamation-triangle"></i></div>
                    <div class="stat-value">{{ $stats['overdue_borrows'] }}</div>
                    <div class="stat-label">En Retard</div>
                </div>
            </a>
        </div>

        <div class="charts-section">
            <div class="chart-card">
                <div class="chart-title">
                    <i class="fas fa-chart-bar"></i>
                    Emprunts par Mois
                </div>
                <div class="chart-container">
                    <canvas id="monthlyChart"></canvas>
                </div>
            </div>

            <div class="chart-card">
                <div class="chart-title">
                    <i class="fas fa-chart-pie"></i>
                    Catégories Populaires
                </div>
                <div class="chart-container">
                    <canvas id="categoriesChart"></canvas>
                </div>
            </div>
        </div>

        <div class="activity-section">
            <div class="chart-title">
                <i class="fas fa-history"></i>
                Activité Récente
            </div>

            @if($recentActivities->count() > 0)
                @foreach($recentActivities as $activity)
                    <div class="activity-item">
                        <div class="activity-info">
                            <div class="activity-icon">
                                <i class="fas fa-book"></i>
                            </div>
                            <div class="activity-details">
                                <h4>{{ $activity->book->title }}</h4>
                                <p>Emprunté par {{ $activity->user->name }}</p>
                            </div>
                        </div>
                        <div class="activity-date">
                            {{ $activity->created_at->diffForHumans() }}
                        </div>
                    </div>
                @endforeach
            @else
                <p style="text-align: center; color: #999; padding: 40px;">Aucune activité récente</p>
            @endif
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Graphique des emprunts mensuels
    const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
    new Chart(monthlyCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($monthlyBorrows->pluck('month')->map(fn($m) => date('M', mktime(0, 0, 0, $m, 1)))) !!},
            datasets: [{
                label: 'Nombre d\'emprunts',
                data: {!! json_encode($monthlyBorrows->pluck('count')) !!},
                backgroundColor: 'rgba(229, 57, 53, 0.2)',
                borderColor: 'rgba(229, 57, 53, 1)',
                borderWidth: 2,
                borderRadius: 10
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            aspectRatio: 2,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { 
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });

    // Graphique des catégories
    const categoriesCtx = document.getElementById('categoriesChart').getContext('2d');
    new Chart(categoriesCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($topCategories->pluck('category')) !!},
            datasets: [{
                data: {!! json_encode($topCategories->pluck('borrow_count')) !!},
                backgroundColor: [
                    'rgba(229, 57, 53, 0.8)',
                    'rgba(30, 136, 229, 0.8)',
                    'rgba(67, 160, 71, 0.8)',
                    'rgba(251, 140, 0, 0.8)',
                    'rgba(142, 36, 170, 0.8)'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            aspectRatio: 2,
            plugins: {
                legend: { 
                    position: 'bottom',
                    labels: {
                        boxWidth: 12,
                        padding: 10,
                        font: {
                            size: 11
                        }
                    }
                }
            }
        }
    });
</script>
@endsection