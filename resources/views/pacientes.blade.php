@extends('layouts.app')

@section('title', 'Pacientes')

@section('content')
<style>
    .patients-wrapper {
        max-width: 100%;
    }

    .patients-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        flex-wrap: wrap;
        gap: 20px;
    }

    .patients-header-content h1 {
        font-size: 2.2rem;
        color: #2d3748;
        margin-bottom: 8px;
        font-weight: 600;
    }

    .patients-header-content p {
        color: #718096;
        font-size: 1rem;
    }

    .patients-btn-primary {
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

    .patients-btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(79, 172, 254, 0.4);
    }

    .patients-btn-primary::before {
        content: "➕";
        font-size: 1.1rem;
    }

    .patients-stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .patients-stat-card {
        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        text-align: center;
        transition: all 0.3s ease;
    }

    .patients-stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }

    .patients-stat-icon {
        font-size: 2.5rem;
        margin-bottom: 12px;
    }

    .patients-stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: #4facfe;
        margin-bottom: 5px;
    }

    .patients-stat-label {
        color: #718096;
        font-size: 0.9rem;
        font-weight: 500;
    }

    .patients-search-section {
        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        margin-bottom: 25px;
    }

    .patients-search-box {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }

    .patients-search-input {
        flex: 1;
        min-width: 250px;
        padding: 12px 16px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 1rem;
        transition: all 0.3s ease;
        outline: none;
    }

    .patients-search-input:focus {
        border-color: #4facfe;
        box-shadow: 0 0 0 3px rgba(79, 172, 254, 0.1);
    }

    .patients-filter-select {
        padding: 12px 16px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 1rem;
        cursor: pointer;
        outline: none;
        background: white;
        min-width: 180px;
    }

    .patients-table-container {
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }

    .patients-table {
        width: 100%;
        border-collapse: collapse;
    }

    .patients-table thead {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    }

    .patients-table thead tr th {
        padding: 18px 20px;
        text-align: left;
        color: white;
        font-weight: 600;
        font-size: 0.95rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .patients-table tbody tr {
        border-bottom: 1px solid #e2e8f0;
        transition: all 0.3s ease;
    }

    .patients-table tbody tr:hover {
        background: #f7fafc;
    }

    .patients-table tbody tr:last-child {
        border-bottom: none;
    }

    .patients-table tbody td {
        padding: 20px;
        color: #4a5568;
        font-size: 0.95rem;
        vertical-align: middle;
    }

    .patient-name-cell {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .patient-avatar {
        width: 45px;
        height: 45px;
        min-width: 45px;
        border-radius: 50%;
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 1.1rem;
    }

    .patient-info {
        display: flex;
        flex-direction: column;
    }

    .patient-name {
        font-weight: 600;
        color: #2d3748;
    }

    .patient-id {
        font-size: 0.8rem;
        color: #a0aec0;
        margin-top: 3px;
    }

    .patient-gender {
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .gender-icon {
        font-size: 1.2rem;
    }

    .age-badge {
        display: inline-block;
        padding: 6px 12px;
        background: #f0f9ff;
        color: #0284c7;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .phone-cell {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #718096;
    }

    .phone-cell::before {
        content: "📱";
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .status-active {
        background: #d1fae5;
        color: #065f46;
    }

    .status-inactive {
        background: #fee2e2;
        color: #991b1b;
    }

    .status-treatment {
        background: #fef3c7;
        color: #92400e;
    }

    .last-visit-cell {
        font-size: 0.85rem;
        color: #a0aec0;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .last-visit-cell::before {
        content: "📅";
    }

    .action-buttons {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .btn-view,
    .btn-history,
    .btn-edit,
    .btn-delete {
        padding: 8px 14px;
        border: none;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        white-space: nowrap;
    }

    .btn-view {
        background: #e6f7ff;
        color: #0066cc;
    }

    .btn-view:hover {
        background: #bae7ff;
        transform: translateY(-2px);
    }

    .btn-history {
        background: #f3e8ff;
        color: #7c3aed;
    }

    .btn-history:hover {
        background: #e9d5ff;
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

    @media (max-width: 768px) {
        .patients-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .patients-table-container {
            overflow-x: auto;
        }

        .patients-table {
            min-width: 900px;
        }

        .patients-stats-grid {
            grid-template-columns: 1fr;
        }

        .action-buttons {
            flex-direction: column;
        }
    }
</style>

<div class="patients-wrapper">
    <!-- Header -->
    <div class="patients-header">
        <div class="patients-header-content">
            <h1>👥 Gestión de Pacientes</h1>
            <p>Administra los pacientes registrados en el sistema</p>
        </div>
        <button class="patients-btn-primary">Agregar Paciente</button>
    </div>

    <!-- Estadísticas -->
    <div class="patients-stats-grid">
        <div class="patients-stat-card">
            <div class="patients-stat-icon">👥</div>
            <div class="patients-stat-value">156</div>
            <div class="patients-stat-label">Total Pacientes</div>
        </div>
        <div class="patients-stat-card">
            <div class="patients-stat-icon">✅</div>
            <div class="patients-stat-value">142</div>
            <div class="patients-stat-label">Activos</div>
        </div>
        <div class="patients-stat-card">
            <div class="patients-stat-icon">💊</div>
            <div class="patients-stat-value">28</div>
            <div class="patients-stat-label">En Tratamiento</div>
        </div>
        <div class="patients-stat-card">
            <div class="patients-stat-icon">🆕</div>
            <div class="patients-stat-value">12</div>
            <div class="patients-stat-label">Nuevos (Este Mes)</div>
        </div>
    </div>

    <!-- Búsqueda y Filtros -->
    <div class="patients-search-section">
        <div class="patients-search-box">
            <input type="text" class="patients-search-input" placeholder="🔍 Buscar por nombre, teléfono o ID...">
            <select class="patients-filter-select">
                <option value="">Todos los estados</option>
                <option value="activo">Activos</option>
                <option value="inactivo">Inactivos</option>
                <option value="tratamiento">En Tratamiento</option>
            </select>
            <select class="patients-filter-select">
                <option value="">Todos los géneros</option>
                <option value="femenino">Femenino</option>
                <option value="masculino">Masculino</option>
                <option value="otro">Otro</option>
            </select>
            <select class="patients-filter-select">
                <option value="">Rango de edad</option>
                <option value="18-25">18-25 años</option>
                <option value="26-35">26-35 años</option>
                <option value="36-50">36-50 años</option>
                <option value="51+">51+ años</option>
            </select>
        </div>
    </div>

    <!-- Tabla de Pacientes -->
    <div class="patients-table-container">
        <table class="patients-table">
            <thead>
                <tr>
                    <th>Paciente</th>
                    <th>Género</th>
                    <th>Edad</th>
                    <th>Teléfono</th>
                    <th>Estado</th>
                    <th>Última Visita</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <div class="patient-name-cell">
                            <div class="patient-avatar">AL</div>
                            <div class="patient-info">
                                <div class="patient-name">Ana López</div>
                                <div class="patient-id">ID: PAC-001</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="patient-gender">
                            <span class="gender-icon">♀️</span>
                            <span>Femenino</span>
                        </div>
                    </td>
                    <td>
                        <span class="age-badge">28 años</span>
                    </td>
                    <td>
                        <div class="phone-cell">555-5678</div>
                    </td>
                    <td>
                        <span class="status-badge status-treatment">● En Tratamiento</span>
                    </td>
                    <td>
                        <div class="last-visit-cell">15 Ene 2026</div>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn-view">Ver</button>
                            <button class="btn-history">Historial</button>
                            <button class="btn-edit">Editar</button>
                            <button class="btn-delete">Eliminar</button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="patient-name-cell">
                            <div class="patient-avatar">CM</div>
                            <div class="patient-info">
                                <div class="patient-name">Carlos Martínez</div>
                                <div class="patient-id">ID: PAC-002</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="patient-gender">
                            <span class="gender-icon">♂️</span>
                            <span>Masculino</span>
                        </div>
                    </td>
                    <td>
                        <span class="age-badge">35 años</span>
                    </td>
                    <td>
                        <div class="phone-cell">555-8765</div>
                    </td>
                    <td>
                        <span class="status-badge status-active">● Activo</span>
                    </td>
                    <td>
                        <div class="last-visit-cell">08 Feb 2026</div>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn-view">Ver</button>
                            <button class="btn-history">Historial</button>
                            <button class="btn-edit">Editar</button>
                            <button class="btn-delete">Eliminar</button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="patient-name-cell">
                            <div class="patient-avatar">LR</div>
                            <div class="patient-info">
                                <div class="patient-name">Laura Rodríguez</div>
                                <div class="patient-id">ID: PAC-003</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="patient-gender">
                            <span class="gender-icon">♀️</span>
                            <span>Femenino</span>
                        </div>
                    </td>
                    <td>
                        <span class="age-badge">42 años</span>
                    </td>
                    <td>
                        <div class="phone-cell">555-3456</div>
                    </td>
                    <td>
                        <span class="status-badge status-active">● Activo</span>
                    </td>
                    <td>
                        <div class="last-visit-cell">12 Feb 2026</div>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn-view">Ver</button>
                            <button class="btn-history">Historial</button>
                            <button class="btn-edit">Editar</button>
                            <button class="btn-delete">Eliminar</button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="patient-name-cell">
                            <div class="patient-avatar">JS</div>
                            <div class="patient-info">
                                <div class="patient-name">José Sánchez</div>
                                <div class="patient-id">ID: PAC-004</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="patient-gender">
                            <span class="gender-icon">♂️</span>
                            <span>Masculino</span>
                        </div>
                    </td>
                    <td>
                        <span class="age-badge">31 años</span>
                    </td>
                    <td>
                        <div class="phone-cell">555-7890</div>
                    </td>
                    <td>
                        <span class="status-badge status-inactive">● Inactivo</span>
                    </td>
                    <td>
                        <div class="last-visit-cell">20 Dic 2025</div>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn-view">Ver</button>
                            <button class="btn-history">Historial</button>
                            <button class="btn-edit">Editar</button>
                            <button class="btn-delete">Eliminar</button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection