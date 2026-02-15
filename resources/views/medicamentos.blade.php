@extends('layouts.app')

@section('title', 'Medicamentos')

@section('content')
<style>
    .medications-wrapper {
        max-width: 100%;
    }

    .medications-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        flex-wrap: wrap;
        gap: 20px;
    }

    .medications-header-content h1 {
        font-size: 2.2rem;
        color: #2d3748;
        margin-bottom: 8px;
        font-weight: 600;
    }

    .medications-header-content p {
        color: #718096;
        font-size: 1rem;
    }

    .medications-btn-primary {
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

    .medications-btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(79, 172, 254, 0.4);
    }

    .medications-btn-primary::before {
        content: "➕";
        font-size: 1.1rem;
    }

    .medications-stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .medications-stat-card {
        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        text-align: center;
        transition: all 0.3s ease;
    }

    .medications-stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }

    .medications-stat-icon {
        font-size: 2.5rem;
        margin-bottom: 12px;
    }

    .medications-stat-value {
        font-size: 2rem;
        font-weight: 700;
        color: #4facfe;
        margin-bottom: 5px;
    }

    .medications-stat-label {
        color: #718096;
        font-size: 0.9rem;
        font-weight: 500;
    }

    .medications-search-section {
        background: white;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        margin-bottom: 25px;
    }

    .medications-search-box {
        display: flex;
        gap: 15px;
        flex-wrap: wrap;
    }

    .medications-search-input {
        flex: 1;
        min-width: 250px;
        padding: 12px 16px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 1rem;
        transition: all 0.3s ease;
        outline: none;
    }

    .medications-search-input:focus {
        border-color: #4facfe;
        box-shadow: 0 0 0 3px rgba(79, 172, 254, 0.1);
    }

    .medications-filter-select {
        padding: 12px 16px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 1rem;
        cursor: pointer;
        outline: none;
        background: white;
        min-width: 200px;
    }

    .medications-table-container {
        background: white;
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }

    .medications-table {
        width: 100%;
        border-collapse: collapse;
    }

    .medications-table thead {
        background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
    }

    .medications-table thead tr th {
        padding: 18px 20px;
        text-align: left;
        color: white;
        font-weight: 600;
        font-size: 0.95rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .medications-table tbody tr {
        border-bottom: 1px solid #e2e8f0;
        transition: all 0.3s ease;
    }

    .medications-table tbody tr:hover {
        background: #f7fafc;
    }

    .medications-table tbody tr:last-child {
        border-bottom: none;
    }

    .medications-table tbody td {
        padding: 20px;
        color: #4a5568;
        font-size: 0.95rem;
        vertical-align: middle;
    }

    .medication-name-cell {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .medication-icon {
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

    .medication-info {
        display: flex;
        flex-direction: column;
    }

    .medication-name {
        font-weight: 600;
        color: #2d3748;
        font-size: 1rem;
    }

    .medication-code {
        font-size: 0.8rem;
        color: #a0aec0;
        margin-top: 3px;
    }

    .dosage-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 14px;
        background: #f0f9ff;
        color: #0284c7;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .dosage-badge::before {
        content: "💊";
    }

    .category-badge {
        display: inline-block;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .category-antiviral {
        background: #dbeafe;
        color: #1e40af;
    }

    .category-analgesic {
        background: #fce7f3;
        color: #9f1239;
    }

    .category-antibiotic {
        background: #d1fae5;
        color: #065f46;
    }

    .category-antiinflammatory {
        background: #fef3c7;
        color: #92400e;
    }

    .stock-cell {
        display: flex;
        align-items: center;
        gap: 8px;
        font-weight: 600;
    }

    .stock-high {
        color: #059669;
    }

    .stock-medium {
        color: #d97706;
    }

    .stock-low {
        color: #dc2626;
    }

    .stock-icon {
        font-size: 1.2rem;
    }

    .description-cell {
        max-width: 300px;
        line-height: 1.5;
        color: #64748b;
    }

    .medication-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
    }

    .med-btn-view,
    .med-btn-edit,
    .med-btn-delete,
    .med-btn-stock {
        padding: 8px 14px;
        border: none;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        white-space: nowrap;
    }

    .med-btn-view {
        background: #e6f7ff;
        color: #0066cc;
    }

    .med-btn-view:hover {
        background: #bae7ff;
        transform: translateY(-2px);
    }

    .med-btn-stock {
        background: #f3e8ff;
        color: #7c3aed;
    }

    .med-btn-stock:hover {
        background: #e9d5ff;
        transform: translateY(-2px);
    }

    .med-btn-edit {
        background: #f0f9ff;
        color: #0284c7;
    }

    .med-btn-edit:hover {
        background: #e0f2fe;
        transform: translateY(-2px);
    }

    .med-btn-delete {
        background: #fee;
        color: #dc2626;
    }

    .med-btn-delete:hover {
        background: #fdd;
        transform: translateY(-2px);
    }

    @media (max-width: 768px) {
        .medications-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .medications-table-container {
            overflow-x: auto;
        }

        .medications-table {
            min-width: 900px;
        }

        .medications-stats-grid {
            grid-template-columns: 1fr;
        }

        .medication-actions {
            flex-direction: column;
        }
    }
</style>

<div class="medications-wrapper">
    <!-- Header -->
    <div class="medications-header">
        <div class="medications-header-content">
            <h1>💊 Gestión de Medicamentos</h1>
            <p>Administra el inventario de medicamentos del sistema</p>
        </div>
        <button class="medications-btn-primary">Agregar Medicamento</button>
    </div>

    <!-- Estadísticas -->
    <div class="medications-stats-grid">
        <div class="medications-stat-card">
            <div class="medications-stat-icon">💊</div>
            <div class="medications-stat-value">48</div>
            <div class="medications-stat-label">Total Medicamentos</div>
        </div>
        <div class="medications-stat-card">
            <div class="medications-stat-icon">✅</div>
            <div class="medications-stat-value">42</div>
            <div class="medications-stat-label">En Stock</div>
        </div>
        <div class="medications-stat-card">
            <div class="medications-stat-icon">⚠️</div>
            <div class="medications-stat-value">6</div>
            <div class="medications-stat-label">Stock Bajo</div>
        </div>
        <div class="medications-stat-card">
            <div class="medications-stat-icon">📦</div>
            <div class="medications-stat-value">8</div>
            <div class="medications-stat-label">Nuevos (Este Mes)</div>
        </div>
    </div>

    <!-- Búsqueda y Filtros -->
    <div class="medications-search-section">
        <div class="medications-search-box">
            <input type="text" class="medications-search-input" placeholder="🔍 Buscar por nombre, código o principio activo...">
            <select class="medications-filter-select">
                <option value="">Todas las categorías</option>
                <option value="antiviral">Antivirales</option>
                <option value="analgesic">Analgésicos</option>
                <option value="antibiotic">Antibióticos</option>
                <option value="antiinflammatory">Antiinflamatorios</option>
            </select>
            <select class="medications-filter-select">
                <option value="">Todos los estados</option>
                <option value="high">Stock Alto</option>
                <option value="medium">Stock Medio</option>
                <option value="low">Stock Bajo</option>
            </select>
        </div>
    </div>

    <!-- Tabla de Medicamentos -->
    <div class="medications-table-container">
        <table class="medications-table">
            <thead>
                <tr>
                    <th>Medicamento</th>
                    <th>Dosis</th>
                    <th>Categoría</th>
                    <th>Stock</th>
                    <th>Descripción</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <div class="medication-name-cell">
                            <div class="medication-icon">💊</div>
                            <div class="medication-info">
                                <div class="medication-name">Aciclovir</div>
                                <div class="medication-code">Código: MED-001</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="dosage-badge">400mg</span>
                    </td>
                    <td>
                        <span class="category-badge category-antiviral">Antiviral</span>
                    </td>
                    <td>
                        <div class="stock-cell stock-high">
                            <span class="stock-icon">✅</span>
                            <span>250 unidades</span>
                        </div>
                    </td>
                    <td>
                        <div class="description-cell">
                            Medicamento antiviral utilizado para el tratamiento de infecciones causadas por el virus del herpes
                        </div>
                    </td>
                    <td>
                        <div class="medication-actions">
                            <button class="med-btn-view">Ver</button>
                            <button class="med-btn-stock">Stock</button>
                            <button class="med-btn-edit">Editar</button>
                            <button class="med-btn-delete">Eliminar</button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="medication-name-cell">
                            <div class="medication-icon">💊</div>
                            <div class="medication-info">
                                <div class="medication-name">Valaciclovir</div>
                                <div class="medication-code">Código: MED-002</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="dosage-badge">500mg</span>
                    </td>
                    <td>
                        <span class="category-badge category-antiviral">Antiviral</span>
                    </td>
                    <td>
                        <div class="stock-cell stock-medium">
                            <span class="stock-icon">⚠️</span>
                            <span>85 unidades</span>
                        </div>
                    </td>
                    <td>
                        <div class="description-cell">
                            Profármaco del aciclovir con mejor biodisponibilidad oral
                        </div>
                    </td>
                    <td>
                        <div class="medication-actions">
                            <button class="med-btn-view">Ver</button>
                            <button class="med-btn-stock">Stock</button>
                            <button class="med-btn-edit">Editar</button>
                            <button class="med-btn-delete">Eliminar</button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="medication-name-cell">
                            <div class="medication-icon">💊</div>
                            <div class="medication-info">
                                <div class="medication-name">Ibuprofeno</div>
                                <div class="medication-code">Código: MED-003</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="dosage-badge">600mg</span>
                    </td>
                    <td>
                        <span class="category-badge category-antiinflammatory">Antiinflamatorio</span>
                    </td>
                    <td>
                        <div class="stock-cell stock-high">
                            <span class="stock-icon">✅</span>
                            <span>450 unidades</span>
                        </div>
                    </td>
                    <td>
                        <div class="description-cell">
                            Antiinflamatorio no esteroideo utilizado para aliviar el dolor y reducir la inflamación
                        </div>
                    </td>
                    <td>
                        <div class="medication-actions">
                            <button class="med-btn-view">Ver</button>
                            <button class="med-btn-stock">Stock</button>
                            <button class="med-btn-edit">Editar</button>
                            <button class="med-btn-delete">Eliminar</button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="medication-name-cell">
                            <div class="medication-icon">💊</div>
                            <div class="medication-info">
                                <div class="medication-name">Paracetamol</div>
                                <div class="medication-code">Código: MED-004</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="dosage-badge">500mg</span>
                    </td>
                    <td>
                        <span class="category-badge category-analgesic">Analgésico</span>
                    </td>
                    <td>
                        <div class="stock-cell stock-low">
                            <span class="stock-icon">⛔</span>
                            <span>25 unidades</span>
                        </div>
                    </td>
                    <td>
                        <div class="description-cell">
                            Analgésico y antipirético utilizado para aliviar el dolor leve a moderado y reducir la fiebre
                        </div>
                    </td>
                    <td>
                        <div class="medication-actions">
                            <button class="med-btn-view">Ver</button>
                            <button class="med-btn-stock">Stock</button>
                            <button class="med-btn-edit">Editar</button>
                            <button class="med-btn-delete">Eliminar</button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="medication-name-cell">
                            <div class="medication-icon">💊</div>
                            <div class="medication-info">
                                <div class="medication-name">Amoxicilina</div>
                                <div class="medication-code">Código: MED-005</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="dosage-badge">500mg</span>
                    </td>
                    <td>
                        <span class="category-badge category-antibiotic">Antibiótico</span>
                    </td>
                    <td>
                        <div class="stock-cell stock-high">
                            <span class="stock-icon">✅</span>
                            <span>180 unidades</span>
                        </div>
                    </td>
                    <td>
                        <div class="description-cell">
                            Antibiótico de amplio espectro del grupo de las penicilinas
                        </div>
                    </td>
                    <td>
                        <div class="medication-actions">
                            <button class="med-btn-view">Ver</button>
                            <button class="med-btn-stock">Stock</button>
                            <button class="med-btn-edit">Editar</button>
                            <button class="med-btn-delete">Eliminar</button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection