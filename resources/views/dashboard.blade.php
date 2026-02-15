@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<style>
    .dashboard-wrapper {
        padding: 30px;
        max-width: 1400px;
        margin: 0 auto;
    }

    .dashboard-header {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        padding: 40px;
        border-radius: 20px;
        color: white;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(79, 172, 254, 0.3);
    }

    .dashboard-header h1 {
        font-size: 2.5rem;
        margin-bottom: 10px;
        font-weight: 600;
    }

    .dashboard-header p {
        font-size: 1.2rem;
        opacity: 0.95;
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 25px;
        margin-bottom: 30px;
    }

    .dashboard-card {
        background: white;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        border: 2px solid transparent;
    }

    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        border-color: #4facfe;
    }

    .card-icon {
        font-size: 3rem;
        margin-bottom: 15px;
    }

    .card-title {
        font-size: 1.3rem;
        color: #2d3748;
        margin-bottom: 10px;
        font-weight: 600;
    }

    .card-description {
        color: #718096;
        font-size: 0.95rem;
        line-height: 1.6;
        margin-bottom: 20px;
    }

    .card-stats {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-top: 20px;
        border-top: 2px solid #e2e8f0;
    }

    .stat-label {
        font-size: 0.85rem;
        color: #a0aec0;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .stat-value {
        font-size: 1.8rem;
        font-weight: 700;
        color: #4facfe;
    }

    .btn-card {
        display: inline-block;
        padding: 12px 24px;
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
        text-decoration: none;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
    }

    .btn-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(79, 172, 254, 0.4);
        color: white;
    }

    .activity-section {
        background: white;
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
    }

    .activity-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 2px solid #e2e8f0;
    }

    .activity-header h2 {
        color: #2d3748;
        font-size: 1.5rem;
        font-weight: 600;
    }

    .activity-item {
        display: flex;
        align-items: center;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 15px;
        background: #f7fafc;
        transition: all 0.3s ease;
    }

    .activity-item:hover {
        background: #edf2f7;
        transform: translateX(5px);
    }

    .activity-icon {
        font-size: 2rem;
        margin-right: 20px;
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .activity-content {
        flex: 1;
    }

    .activity-title {
        font-weight: 600;
        color: #2d3748;
        margin-bottom: 5px;
    }

    .activity-time {
        font-size: 0.85rem;
        color: #a0aec0;
    }

    @media (max-width: 768px) {
        .dashboard-wrapper {
            padding: 15px;
        }

        .dashboard-header {
            padding: 25px;
        }

        .dashboard-header h1 {
            font-size: 1.8rem;
        }

        .dashboard-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="dashboard-wrapper">
    <!-- Header Principal -->
    <div class="dashboard-header">
        <h1>👋 ¡Bienvenido, {{ Auth::user()->name }}!</h1>
        <p>Panel de control - HerpesDetect</p>
    </div>

    <!-- Tarjetas de estadísticas -->
    <div class="dashboard-grid">
        <div class="dashboard-card">
            <div class="card-icon">🔬</div>
            <h3 class="card-title">Diagnósticos</h3>
            <p class="card-description">Accede a tus análisis y resultados médicos</p>
            <div class="card-stats">
                <div>
                    <div class="stat-label">Total</div>
                    <div class="stat-value">0</div>
                </div>
                <a href="#" class="btn-card">Ver todos</a>
            </div>
        </div>

        <div class="dashboard-card">
            <div class="card-icon">📊</div>
            <h3 class="card-title">Reportes</h3>
            <p class="card-description">Consulta tus reportes y seguimiento</p>
            <div class="card-stats">
                <div>
                    <div class="stat-label">Pendientes</div>
                    <div class="stat-value">0</div>
                </div>
                <a href="#" class="btn-card">Ver reportes</a>
            </div>
        </div>

        <div class="dashboard-card">
            <div class="card-icon">📅</div>
            <h3 class="card-title">Citas</h3>
            <p class="card-description">Agenda y gestiona tus citas médicas</p>
            <div class="card-stats">
                <div>
                    <div class="stat-label">Próximas</div>
                    <div class="stat-value">0</div>
                </div>
                <a href="#" class="btn-card">Agendar</a>
            </div>
        </div>

        <div class="dashboard-card">
            <div class="card-icon">💊</div>
            <h3 class="card-title">Tratamientos</h3>
            <p class="card-description">Sigue tu plan de tratamiento</p>
            <div class="card-stats">
                <div>
                    <div class="stat-label">Activos</div>
                    <div class="stat-value">0</div>
                </div>
                <a href="#" class="btn-card">Ver detalles</a>
            </div>
        </div>
    </div>

    <!-- Sección de actividad reciente -->
    <div class="activity-section">
        <div class="activity-header">
            <h2>📋 Actividad Reciente</h2>
            <a href="#" style="color: #4facfe; text-decoration: none; font-weight: 600;">Ver todo</a>
        </div>

        <div class="activity-item">
            <div class="activity-icon">✅</div>
            <div class="activity-content">
                <div class="activity-title">Cuenta creada exitosamente</div>
                <div class="activity-time">Hoy</div>
            </div>
        </div>

        <div class="activity-item">
            <div class="activity-icon">🏥</div>
            <div class="activity-content">
                <div class="activity-title">Bienvenido a HerpesDetect</div>
                <div class="activity-time">Comienza tu seguimiento médico</div>
            </div>
        </div>
    </div>
</div>
@endsection