@extends('layouts.app')

@section('title', 'Doctores')

@section('content')
<style>
    .doctors-wrapper {
        padding: 30px;
        max-width: 1400px;
        margin: 0 auto;
    }

    .doctors-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        flex-wrap: wrap;
        gap: 20px;
    }

    .doctors-header-content h1 {
        font-size: 2.2rem;
        color: #2d3748;
        margin-bottom: 8px;
        font-weight: 600;
    }

    .doctors-header-content p {
        color: #718096;
        font-size: 1rem;
    }

    .btn-primary {
        padding: 14px 28px;
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 1rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(79, 172, 254, 0.4);
    }

    .btn-primary::before {
        content: "➕";
        font-size: 1.1rem;
    }

    .search-filter-section {
        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        margin-bottom: 25px;
    }

    .search-box {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }

    .search-input {
        flex: 1;
        min-width: 250px;
        padding: 12px 16px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 1rem;
        transition: all 0.3s ease;
        outline: none;
    }

    .search-input:focus {
        border-color: #4facfe;
        box-shadow: 0 0 0 3px rgba(79, 172, 254, 0.1);
    }

    .filter-select {
        padding: 12px 16px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 1rem;
        cursor: pointer;
        outline: none;
        background: white;
        min-width: 180px;
    }

    .table-container {
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }

    .tabla {
        width: 100%;
        border-collapse: collapse;
    }

    .tabla thead {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    }

    .tabla thead tr th {
        padding: 18px 20px;
        text-align: left;
        color: white;
        font-weight: 600;
        font-size: 0.95rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .tabla tbody tr {
        border-bottom: 1px solid #e2e8f0;
        transition: all 0.3s ease;
    }

    .tabla tbody tr:hover {
        background: #f7fafc;
        transform: scale(1.01);
    }

    .tabla tbody tr:last-child {
        border-bottom: none;
    }

    .tabla tbody td {
        padding: 20px;
        color: #4a5568;
        font-size: 0.95rem;
    }

    .doctor-name {
        display: flex;
        align-items: center;
        gap: 12px;
        font-weight: 600;
        color: #2d3748;
    }

    .doctor-avatar {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 1.1rem;
    }

    .specialty-badge {
        display: inline-block;
        padding: 6px 14px;
        background: #e6f7ff;
        color: #0066cc;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .phone-number {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #718096;
    }

    .phone-number::before {
        content: "📞";
    }

    .action-buttons {
        display: flex;
        gap: 10px;
    }

    .btn-edit,
    .btn-delete,
    .btn-view {
        padding: 8px 16px;
        border: none;
        border-radius: 8px;
        font-size: 0.9rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-view {
        background: #e6f7ff;
        color: #0066cc;
    }

    .btn-view:hover {
        background: #bae7ff;
        transform: translateY(-2px);
    }

    .btn-edit {
        background: #f0f9ff;
        color: #0284c7;
    }

    .btn-edit:hover {
        background: #e0f2fe;
        transform: translateY(-2px);
    }

    .btn-delete {
        background: #fee;
        color: #dc2626;
    }

    .btn-delete:hover {
        background: #fdd;
        transform: translateY(-2px);
    }

    .stats-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        text-align: center;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }

    .stat-icon {
        font-size: 2.5rem;
        margin-bottom: 12px;
    }

    .stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: #4facfe;
        margin-bottom: 5px;
    }

    .stat-label {
        color: #718096;
        font-size: 0.9rem;
        font-weight: 500;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #718096;
    }

    .empty-state-icon {
        font-size: 4rem;
        margin-bottom: 20px;
        opacity: 0.5;
    }

    .empty-state h3 {
        color: #2d3748;
        margin-bottom: 10px;
    }

    @media (max-width: 768px) {
        .doctors-wrapper {
            padding: 15px;
        }

        .doctors-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .table-container {
            overflow-x: auto;
        }

        .tabla {
            min-width: 700px;
        }

        .action-buttons {
            flex-direction: column;
        }

        .stats-cards {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="doctors-wrapper">
    <!-- Header -->
    <div class="doctors-header">
        <div class="doctors-header-content">
            <h1>👨‍⚕️ Gestión de Doctores</h1>
            <p>Administra el equipo médico del sistema</p>
        </div>
        <button class="btn-primary">Agregar Doctor</button>
    </div>

    <!-- Estadísticas -->
    <div class="stats-cards">
        <div class="stat-card">
            <div class="stat-icon">👨‍⚕️</div>
            <div class="stat-value">12</div>
            <div class="stat-label">Total Doctores</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">🏥</div>
            <div class="stat-value">5</div>
            <div class="stat-label">Especialidades</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">✅</div>
            <div class="stat-value">10</div>
            <div class="stat-label">Activos</div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">📅</div>
            <div class="stat-value">48</div>
            <div class="stat-label">Consultas Hoy</div>
        </div>
    </div>

    <!-- Búsqueda y Filtros -->
    <div class="search-filter-section">
        <div class="search-box">
            <input type="text" class="search-input" placeholder="🔍 Buscar por nombre o especialidad...">
            <select class="filter-select">
                <option value="">Todas las especialidades</option>
                <option value="dermatologia">Dermatología</option>
                <option value="medicina-general">Medicina General</option>
                <option value="infectologia">Infectología</option>
                <option value="urologia">Urología</option>
            </select>
            <select class="filter-select">
                <option value="">Todos los estados</option>
                <option value="activo">Activos</option>
                <option value="inactivo">Inactivos</option>
            </select>
        </div>
    </div>

    <!-- Tabla de Doctores -->
    <div class="table-container">
        <table class="tabla">
            <thead>
                <tr>
                    <th>Doctor</th>
                    <th>Especialidad</th>
                    <th>Teléfono</th>
                    <th>Pacientes</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <div class="doctor-name">
                            <div class="doctor-avatar">JP</div>
                            <div>
                                <div>Dr. Juan Pérez</div>
                                <small style="color: #a0aec0;">Cédula: 1234567</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="specialty-badge">Dermatología</span>
                    </td>
                    <td>
                        <div class="phone-number">555-1234</div>
                    </td>
                    <td>
                        <strong style="color: #4facfe;">24</strong> pacientes
                    </td>
                    <td>
                        <span style="color: #10b981; font-weight: 600;">● Activo</span>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn-view">Ver</button>
                            <button class="btn-edit">Editar</button>
                            <button class="btn-delete">Eliminar</button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="doctor-name">
                            <div class="doctor-avatar">MG</div>
                            <div>
                                <div>Dra. María González</div>
                                <small style="color: #a0aec0;">Cédula: 7654321</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="specialty-badge">Infectología</span>
                    </td>
                    <td>
                        <div class="phone-number">555-5678</div>
                    </td>
                    <td>
                        <strong style="color: #4facfe;">18</strong> pacientes
                    </td>
                    <td>
                        <span style="color: #10b981; font-weight: 600;">● Activo</span>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn-view">Ver</button>
                            <button class="btn-edit">Editar</button>
                            <button class="btn-delete">Eliminar</button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="doctor-name">
                            <div class="doctor-avatar">CR</div>
                            <div>
                                <div>Dr. Carlos Ramírez</div>
                                <small style="color: #a0aec0;">Cédula: 9876543</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="specialty-badge">Medicina General</span>
                    </td>
                    <td>
                        <div class="phone-number">555-9012</div>
                    </td>
                    <td>
                        <strong style="color: #4facfe;">32</strong> pacientes
                    </td>
                    <td>
                        <span style="color: #10b981; font-weight: 600;">● Activo</span>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn-view">Ver</button>
                            <button class="btn-edit">Editar</button>
                            <button class="btn-delete">Eliminar</button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Estado vacío (descomentar si no hay doctores) -->
    <!-- 
    <div class="empty-state">
        <div class="empty-state-icon">👨‍⚕️</div>
        <h3>No hay doctores registrados</h3>
        <p>Comienza agregando el primer doctor al sistema</p>
        <button class="btn-primary" style="margin-top: 20px;">Agregar Primer Doctor</button>
    </div>
    -->
</div>
@endsection