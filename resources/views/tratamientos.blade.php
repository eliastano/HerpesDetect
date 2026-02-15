@extends('layouts.app')

@section('title', 'Tratamientos')

@section('content')
<style>
    .treatments-wrapper {
        max-width: 100%;
    }

    .treatments-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        flex-wrap: wrap;
        gap: 20px;
    }

    .treatments-header-content h1 {
        font-size: 2.2rem;
        color: #2d3748;
        margin-bottom: 8px;
        font-weight: 600;
    }

    .treatments-header-content p {
        color: #718096;
        font-size: 1rem;
    }

    .treatments-btn-primary {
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

    .treatments-btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(79, 172, 254, 0.4);
    }

    .treatments-btn-primary::before {
        content: "➕";
        font-size: 1.1rem;
    }

    .treatments-stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .treatments-stat-card {
        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        text-align: center;
        transition: all 0.3s ease;
    }

    .treatments-stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }

    .treatments-stat-icon {
        font-size: 2.5rem;
        margin-bottom: 12px;
    }

    .treatments-stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: #4facfe;
        margin-bottom: 5px;
    }

    .treatments-stat-label {
        color: #718096;
        font-size: 0.9rem;
        font-weight: 500;
    }

    .treatments-search-section {
        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        margin-bottom: 25px;
    }

    .treatments-search-box {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }

    .treatments-search-input {
        flex: 1;
        min-width: 250px;
        padding: 12px 16px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 1rem;
        transition: all 0.3s ease;
        outline: none;
    }

    .treatments-search-input:focus {
        border-color: #4facfe;
        box-shadow: 0 0 0 3px rgba(79, 172, 254, 0.1);
    }

    .treatments-filter-select {
        padding: 12px 16px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 1rem;
        cursor: pointer;
        outline: none;
        background: white;
        min-width: 180px;
    }

    .treatments-table-container {
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }

    .treatments-table {
        width: 100%;
        border-collapse: collapse;
    }

    .treatments-table thead {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    }

    .treatments-table thead tr th {
        padding: 18px 20px;
        text-align: left;
        color: white;
        font-weight: 600;
        font-size: 0.95rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .treatments-table tbody tr {
        border-bottom: 1px solid #e2e8f0;
        transition: all 0.3s ease;
    }

    .treatments-table tbody tr:hover {
        background: #f7fafc;
    }

    .treatments-table tbody tr:last-child {
        border-bottom: none;
    }

    .treatments-table tbody td {
        padding: 20px;
        color: #4a5568;
        font-size: 0.95rem;
        vertical-align: middle;
    }

    .treatment-id-cell {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .treatment-icon {
        width: 45px;
        height: 45px;
        min-width: 45px;
        border-radius: 12px;
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
    }

    .treatment-info {
        display: flex;
        flex-direction: column;
    }

    .treatment-code {
        font-weight: 600;
        color: #2d3748;
        font-size: 1rem;
    }

    .treatment-date {
        font-size: 0.8rem;
        color: #a0aec0;
        margin-top: 3px;
    }

    .patient-cell {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .patient-avatar-small {
        width: 35px;
        height: 35px;
        min-width: 35px;
        border-radius: 50%;
        background: linear-gradient(135deg, #a78bfa 0%, #8b5cf6 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 0.9rem;
    }

    .patient-name-text {
        font-weight: 600;
        color: #2d3748;
    }

    .doctor-cell {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .doctor-avatar-small {
        width: 35px;
        height: 35px;
        min-width: 35px;
        border-radius: 50%;
        background: linear-gradient(135deg, #34d399 0%, #10b981 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 0.9rem;
    }

    .doctor-name-text {
        font-weight: 600;
        color: #2d3748;
    }

    .medication-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .medication-item {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 6px 12px;
        background: #f0f9ff;
        border-radius: 8px;
        font-size: 0.85rem;
    }

    .medication-item::before {
        content: "💊";
    }

    .medication-name-item {
        font-weight: 600;
        color: #0284c7;
    }

    .medication-dosage {
        color: #64748b;
        font-size: 0.8rem;
    }

    .status-badge-treatment {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .status-active-treatment {
        background: #d1fae5;
        color: #065f46;
    }

    .status-completed {
        background: #dbeafe;
        color: #1e40af;
    }

    .status-paused {
        background: #fef3c7;
        color: #92400e;
    }

    .status-cancelled {
        background: #fee2e2;
        color: #991b1b;
    }

    .duration-cell {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 600;
    }

    .duration-cell::before {
        content: "📅";
    }

    .progress-cell {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .progress-bar-container {
        width: 100%;
        height: 8px;
        background: #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
    }

    .progress-bar-fill {
        height: 100%;
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
        border-radius: 10px;
        transition: width 0.3s ease;
    }

    .progress-text {
        font-size: 0.8rem;
        color: #64748b;
        font-weight: 600;
    }

    .treatment-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .treat-btn-view,
    .treat-btn-edit,
    .treat-btn-delete,
    .treat-btn-details {
        padding: 8px 14px;
        border: none;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        white-space: nowrap;
    }

    .treat-btn-view {
        background: #e6f7ff;
        color: #0066cc;
    }

    .treat-btn-view:hover {
        background: #bae7ff;
        transform: translateY(-2px);
    }

    .treat-btn-details {
        background: #f3e8ff;
        color: #7c3aed;
    }

    .treat-btn-details:hover {
        background: #e9d5ff;
        transform: translateY(-2px);
    }

    .treat-btn-edit {
        background: #f0f9ff;
        color: #0284c7;
    }

    .treat-btn-edit:hover {
        background: #e0f2fe;
        transform: translateY(-2px);
    }

    .treat-btn-delete {
        background: #fee;
        color: #dc2626;
    }

    .treat-btn-delete:hover {
        background: #fdd;
        transform: translateY(-2px);
    }

    @media (max-width: 768px) {
        .treatments-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .treatments-table-container {
            overflow-x: auto;
        }

        .treatments-table {
            min-width: 1100px;
        }

        .treatments-stats-grid {
            grid-template-columns: 1fr;
        }

        .treatment-actions {
            flex-direction: column;
        }
    }
</style>

<div class="treatments-wrapper">
    <!-- Header -->
    <div class="treatments-header">
        <div class="treatments-header-content">
            <h1>📋 Gestión de Tratamientos</h1>
            <p>Administra los tratamientos médicos activos y completos</p>
        </div>
        <button class="treatments-btn-primary">Agregar Tratamiento</button>
    </div>

    <!-- Estadísticas -->
    <div class="treatments-stats-grid">
        <div class="treatments-stat-card">
            <div class="treatments-stat-icon">📋</div>
            <div class="treatments-stat-value">64</div>
            <div class="treatments-stat-label">Total Tratamientos</div>
        </div>
        <div class="treatments-stat-card">
            <div class="treatments-stat-icon">✅</div>
            <div class="treatments-stat-value">42</div>
            <div class="treatments-stat-label">Activos</div>
        </div>
        <div class="treatments-stat-card">
            <div class="treatments-stat-icon">🎯</div>
            <div class="treatments-stat-value">18</div>
            <div class="treatments-stat-label">Completados</div>
        </div>
        <div class="treatments-stat-card">
            <div class="treatments-stat-icon">⏸️</div>
            <div class="treatments-stat-value">4</div>
            <div class="treatments-stat-label">Pausados</div>
        </div>
    </div>

    <!-- Búsqueda y Filtros -->
    <div class="treatments-search-section">
        <div class="treatments-search-box">
            <input type="text" class="treatments-search-input" placeholder="🔍 Buscar por paciente, doctor o código...">
            <select class="treatments-filter-select">
                <option value="">Todos los estados</option>
                <option value="active">Activos</option>
                <option value="completed">Completados</option>
                <option value="paused">Pausados</option>
                <option value="cancelled">Cancelados</option>
            </select>
            <select class="treatments-filter-select">
                <option value="">Todos los doctores</option>
                <option value="doctor1">Dr. Juan Pérez</option>
                <option value="doctor2">Dra. María González</option>
                <option value="doctor3">Dr. Carlos Ramírez</option>
            </select>
            <select class="treatments-filter-select">
                <option value="">Ordenar por</option>
                <option value="date-desc">Más recientes</option>
                <option value="date-asc">Más antiguos</option>
                <option value="progress">Progreso</option>
            </select>
        </div>
    </div>

    <!-- Tabla de Tratamientos -->
    <div class="treatments-table-container">
        <table class="treatments-table">
            <thead>
                <tr>
                    <th>Tratamiento</th>
                    <th>Paciente</th>
                    <th>Doctor</th>
                    <th>Medicamentos</th>
                    <th>Duración</th>
                    <th>Progreso</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <div class="treatment-id-cell">
                            <div class="treatment-icon">📋</div>
                            <div class="treatment-info">
                                <div class="treatment-code">TRT-001</div>
                                <div class="treatment-date">Inicio: 10 Ene 2026</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="patient-cell">
                            <div class="patient-avatar-small">AL</div>
                            <div class="patient-name-text">Ana López</div>
                        </div>
                    </td>
                    <td>
                        <div class="doctor-cell">
                            <div class="doctor-avatar-small">JP</div>
                            <div class="doctor-name-text">Dr. Juan Pérez</div>
                        </div>
                    </td>
                    <td>
                        <div class="medication-list">
                            <div class="medication-item">
                                <span class="medication-name-item">Aciclovir</span>
                                <span class="medication-dosage">400mg - 3x día</span>
                            </div>
                            <div class="medication-item">
                                <span class="medication-name-item">Ibuprofeno</span>
                                <span class="medication-dosage">600mg - 2x día</span>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="duration-cell">14 días</div>
                    </td>
                    <td>
                        <div class="progress-cell">
                            <div class="progress-bar-container">
                                <div class="progress-bar-fill" style="width: 65%;"></div>
                            </div>
                            <div class="progress-text">65% completado</div>
                        </div>
                    </td>
                    <td>
                        <span class="status-badge-treatment status-active-treatment">● Activo</span>
                    </td>
                    <td>
                        <div class="treatment-actions">
                            <button class="treat-btn-view">Ver</button>
                            <button class="treat-btn-details">Detalles</button>
                            <button class="treat-btn-edit">Editar</button>
                            <button class="treat-btn-delete">Eliminar</button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="treatment-id-cell">
                            <div class="treatment-icon">📋</div>
                            <div class="treatment-info">
                                <div class="treatment-code">TRT-002</div>
                                <div class="treatment-date">Inicio: 05 Ene 2026</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="patient-cell">
                            <div class="patient-avatar-small">CM</div>
                            <div class="patient-name-text">Carlos Martínez</div>
                        </div>
                    </td>
                    <td>
                        <div class="doctor-cell">
                            <div class="doctor-avatar-small">MG</div>
                            <div class="doctor-name-text">Dra. María González</div>
                        </div>
                    </td>
                    <td>
                        <div class="medication-list">
                            <div class="medication-item">
                                <span class="medication-name-item">Valaciclovir</span>
                                <span class="medication-dosage">500mg - 2x día</span>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="duration-cell">10 días</div>
                    </td>
                    <td>
                        <div class="progress-cell">
                            <div class="progress-bar-container">
                                <div class="progress-bar-fill" style="width: 100%;"></div>
                            </div>
                            <div class="progress-text">100% completado</div>
                        </div>
                    </td>
                    <td>
                        <span class="status-badge-treatment status-completed">● Completado</span>
                    </td>
                    <td>
                        <div class="treatment-actions">
                            <button class="treat-btn-view">Ver</button>
                            <button class="treat-btn-details">Detalles</button>
                            <button class="treat-btn-edit">Editar</button>
                            <button class="treat-btn-delete">Eliminar</button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="treatment-id-cell">
                            <div class="treatment-icon">📋</div>
                            <div class="treatment-info">
                                <div class="treatment-code">TRT-003</div>
                                <div class="treatment-date">Inicio: 12 Feb 2026</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="patient-cell">
                            <div class="patient-avatar-small">LR</div>
                            <div class="patient-name-text">Laura Rodríguez</div>
                        </div>
                    </td>
                    <td>
                        <div class="doctor-cell">
                            <div class="doctor-avatar-small">CR</div>
                            <div class="doctor-name-text">Dr. Carlos Ramírez</div>
                        </div>
                    </td>
                    <td>
                        <div class="medication-list">
                            <div class="medication-item">
                                <span class="medication-name-item">Aciclovir</span>
                                <span class="medication-dosage">400mg - 3x día</span>
                            </div>
                            <div class="medication-item">
                                <span class="medication-name-item">Paracetamol</span>
                                <span class="medication-dosage">500mg - 3x día</span>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="duration-cell">21 días</div>
                    </td>
                    <td>
                        <div class="progress-cell">
                            <div class="progress-bar-container">
                                <div class="progress-bar-fill" style="width: 30%;"></div>
                            </div>
                            <div class="progress-text">30% completado</div>
                        </div>
                    </td>
                    <td>
                        <span class="status-badge-treatment status-active-treatment">● Activo</span>
                    </td>
                    <td>
                        <div class="treatment-actions">
                            <button class="treat-btn-view">Ver</button>
                            <button class="treat-btn-details">Detalles</button>
                            <button class="treat-btn-edit">Editar</button>
                            <button class="treat-btn-delete">Eliminar</button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="treatment-id-cell">
                            <div class="treatment-icon">📋</div>
                            <div class="treatment-info">
                                <div class="treatment-code">TRT-004</div>
                                <div class="treatment-date">Inicio: 20 Dic 2025</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="patient-cell">
                            <div class="patient-avatar-small">JS</div>
                            <div class="patient-name-text">José Sánchez</div>
                        </div>
                    </td>
                    <td>
                        <div class="doctor-cell">
                            <div class="doctor-avatar-small">JP</div>
                            <div class="doctor-name-text">Dr. Juan Pérez</div>
                        </div>
                    </td>
                    <td>
                        <div class="medication-list">
                            <div class="medication-item">
                                <span class="medication-name-item">Amoxicilina</span>
                                <span class="medication-dosage">500mg - 3x día</span>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="duration-cell">7 días</div>
                    </td>
                    <td>
                        <div class="progress-cell">
                            <div class="progress-bar-container">
                                <div class="progress-bar-fill" style="width: 45%;"></div>
                            </div>
                            <div class="progress-text">45% completado</div>
                        </div>
                    </td>
                    <td>
                        <span class="status-badge-treatment status-paused">● Pausado</span>
                    </td>
                    <td>
                        <div class="treatment-actions">
                            <button class="treat-btn-view">Ver</button>
                            <button class="treat-btn-details">Detalles</button>
                            <button class="treat-btn-edit">Editar</button>
                            <button class="treat-btn-delete">Eliminar</button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection