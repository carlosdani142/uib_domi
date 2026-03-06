<?php

/**
 * Panel de Administración de Pagos por Transferencia
 * UIB DOMI - Sistema de Delivery
 */

session_start();
require_once "../api/config/database.php";

// Verificar que el usuario sea administrador
$isAdmin = isset($_SESSION['admin_id']) || isset($_SESSION['es_admin']);

if (!$isAdmin) {
    header('Location: ../index.php');
    exit();
}

$db = (new Database())->getConnection();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administración de Pagos - UIB DOMI</title>

    <link rel="stylesheet" href="../assets/css/main.css">
    <link rel="stylesheet" href="../assets/css/pages.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lucide/0.344.0/lucide.min.css" rel="stylesheet">

    <style>
        .admin-container {
            max-width: 1400px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .admin-header {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
        }

        .admin-header h1 {
            font-size: 2rem;
            color: #1f2937;
            margin-bottom: 10px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .stat-card h3 {
            font-size: 0.9rem;
            color: #6b7280;
            margin-bottom: 8px;
            text-transform: uppercase;
            font-weight: 600;
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: #1f2937;
        }

        .stat-card.pending {
            border-left: 4px solid #f59e0b;
        }

        .stat-card.approved {
            border-left: 4px solid #10b981;
        }

        .stat-card.rejected {
            border-left: 4px solid #ef4444;
        }

        .payments-table {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .table-header {
            padding: 20px 30px;
            border-bottom: 2px solid #e5e7eb;
        }

        .table-header h2 {
            font-size: 1.3rem;
            color: #1f2937;
        }

        .filters {
            display: flex;
            gap: 12px;
            margin-top: 16px;
        }

        .filter-btn {
            padding: 8px 16px;
            border: 2px solid #e5e7eb;
            background: white;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
        }

        .filter-btn.active {
            background: #ea580c;
            color: white;
            border-color: #ea580c;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f9fafb;
            padding: 16px 20px;
            text-align: left;
            font-weight: 600;
            color: #374151;
            font-size: 0.9rem;
            text-transform: uppercase;
        }

        td {
            padding: 20px;
            border-bottom: 1px solid #e5e7eb;
        }

        tr:hover {
            background: #f9fafb;
        }

        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-block;
        }

        .status-pendiente {
            background: #fef3c7;
            color: #92400e;
        }

        .status-verificando {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-aprobado {
            background: #d1fae5;
            color: #065f46;
        }

        .status-rechazado {
            background: #fee2e2;
            color: #991b1b;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.3s ease;
        }

        .btn-view {
            background: #3b82f6;
            color: white;
        }

        .btn-approve {
            background: #10b981;
            color: white;
        }

        .btn-reject {
            background: #ef4444;
            color: white;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }

        .modal.active {
            display: flex;
        }

        .modal-content {
            background: white;
            border-radius: 12px;
            max-width: 800px;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            padding: 30px;
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .modal-header h2 {
            font-size: 1.5rem;
            color: #1f2937;
        }

        .close-modal {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #6b7280;
        }

        .payment-detail {
            display: grid;
            gap: 16px;
            margin-bottom: 24px;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #e5e7eb;
        }

        .detail-label {
            font-weight: 600;
            color: #6b7280;
        }

        .detail-value {
            color: #1f2937;
            font-weight: 500;
        }

        .receipt-image {
            width: 100%;
            max-width: 500px;
            border-radius: 8px;
            margin: 20px 0;
        }

        .verification-form {
            margin-top: 24px;
            padding-top: 24px;
            border-top: 2px solid #e5e7eb;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
        }

        .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 1rem;
            resize: vertical;
        }

        .modal-actions {
            display: flex;
            gap: 12px;
            justify-content: flex-end;
            margin-top: 20px;
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }

            table {
                font-size: 0.85rem;
            }

            th,
            td {
                padding: 12px 8px;
            }

            .action-buttons {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

    <div class="admin-container">
        <!-- Header -->
        <div class="admin-header">
            <h1>💳 Administración de Pagos por Transferencia</h1>
            <p style="color: #6b7280;">Verifica y gestiona los pagos recibidos por transferencia bancaria</p>
        </div>

        <!-- Estadísticas -->
        <div class="stats-grid">
            <div class="stat-card pending">
                <h3>Pendientes</h3>
                <div class="stat-value" id="statPending">0</div>
            </div>
            <div class="stat-card approved">
                <h3>Aprobados Hoy</h3>
                <div class="stat-value" id="statApproved">0</div>
            </div>
            <div class="stat-card rejected">
                <h3>Rechazados</h3>
                <div class="stat-value" id="statRejected">0</div>
            </div>
            <div class="stat-card">
                <h3>Total Procesado Hoy</h3>
                <div class="stat-value" id="statTotal">$0</div>
            </div>
        </div>

        <!-- Tabla de Pagos -->
        <div class="payments-table">
            <div class="table-header">
                <h2>Pagos Registrados</h2>
                <div class="filters">
                    <button class="filter-btn active" data-filter="all">Todos</button>
                    <button class="filter-btn" data-filter="pendiente">Pendientes</button>
                    <button class="filter-btn" data-filter="verificando">En Verificación</button>
                    <button class="filter-btn" data-filter="aprobado">Aprobados</button>
                    <button class="filter-btn" data-filter="rechazado">Rechazados</button>
                </div>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Pedido</th>
                        <th>Cliente</th>
                        <th>Monto</th>
                        <th>Banco</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="paymentsTableBody">
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 40px; color: #9ca3af;">
                            Cargando pagos...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal de Detalles -->
    <div id="paymentModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>Detalles del Pago</h2>
                <button class="close-modal" onclick="closeModal()">×</button>
            </div>

            <div id="modalBody">
                <!-- Se llenará dinámicamente -->
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    <script>
        lucide.createIcons();

        let currentFilter = 'all';
        let allPayments = [];

        // Cargar pagos
        async function loadPayments() {
            try {
                const response = await fetch('/flash3/flash/api/pagos/pagos_transferencia_api.php?action=pendientes');
                const data = await response.json();

                if (data.success && data.pagos) {
                    allPayments = data.pagos;
                    displayPayments(allPayments);
                    updateStats(allPayments);
                } else {
                    document.getElementById('paymentsTableBody').innerHTML = `
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 40px; color: #ef4444;">
                                Error al cargar los pagos
                            </td>
                        </tr>
                    `;
                }
            } catch (error) {
                console.error('Error:', error);
                document.getElementById('paymentsTableBody').innerHTML = `
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 40px; color: #ef4444;">
                            Error de conexión
                        </td>
                    </tr>
                `;
            }
        }

        function displayPayments(payments) {
            const tbody = document.getElementById('paymentsTableBody');

            if (payments.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 40px; color: #9ca3af;">
                            No hay pagos para mostrar
                        </td>
                    </tr>
                `;
                return;
            }

            const html = payments.map(payment => `
                <tr data-status="${payment.estado}">
                    <td><strong>#${payment.id}</strong></td>
                    <td>#${payment.pedido_id}</td>
                    <td>${payment.nombre_usuario || 'N/A'}</td>
                    <td><strong>$${parseFloat(payment.monto).toLocaleString('es-CO')}</strong></td>
                    <td>${payment.banco_origen || 'N/A'}</td>
                    <td>${formatDate(payment.fecha_transferencia)}</td>
                    <td><span class="status-badge status-${payment.estado}">${payment.estado}</span></td>
                    <td>
                        <div class="action-buttons">
                            <button class="btn btn-view" onclick="viewPayment(${payment.id})">
                                <i data-lucide="eye"></i> Ver
                            </button>
                            ${payment.estado === 'pendiente' || payment.estado === 'verificando' ? `
                                <button class="btn btn-approve" onclick="approvePayment(${payment.id})">
                                    <i data-lucide="check"></i> Aprobar
                                </button>
                                <button class="btn btn-reject" onclick="rejectPayment(${payment.id})">
                                    <i data-lucide="x"></i> Rechazar
                                </button>
                            ` : ''}
                        </div>
                    </td>
                </tr>
            `).join('');

            tbody.innerHTML = html;
            lucide.createIcons();
        }

        function updateStats(payments) {
            const today = new Date().toISOString().split('T')[0];

            const pending = payments.filter(p => p.estado === 'pendiente' || p.estado === 'verificando').length;
            const approved = payments.filter(p => p.estado === 'aprobado' && p.fecha_verificacion && p.fecha_verificacion.startsWith(today)).length;
            const rejected = payments.filter(p => p.estado === 'rechazado').length;
            const totalToday = payments
                .filter(p => p.estado === 'aprobado' && p.fecha_verificacion && p.fecha_verificacion.startsWith(today))
                .reduce((sum, p) => sum + parseFloat(p.monto), 0);

            document.getElementById('statPending').textContent = pending;
            document.getElementById('statApproved').textContent = approved;
            document.getElementById('statRejected').textContent = rejected;
            document.getElementById('statTotal').textContent = '$' + totalToday.toLocaleString('es-CO');
        }

        function formatDate(dateString) {
            if (!dateString) return 'N/A';
            const date = new Date(dateString);
            return date.toLocaleDateString('es-CO', {
                year: 'numeric',
                month: 'short',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        }

        // Filtros
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                this.classList.add('active');

                currentFilter = this.dataset.filter;
                const filtered = currentFilter === 'all' ?
                    allPayments :
                    allPayments.filter(p => p.estado === currentFilter);

                displayPayments(filtered);
            });
        });

        function viewPayment(id) {
            const payment = allPayments.find(p => p.id === id);
            if (!payment) return;

            const modalBody = document.getElementById('modalBody');
            modalBody.innerHTML = `
                <div class="payment-detail">
                    <div class="detail-row">
                        <span class="detail-label">ID de Pago:</span>
                        <span class="detail-value">#${payment.id}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Pedido:</span>
                        <span class="detail-value">#${payment.pedido_id}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Cliente:</span>
                        <span class="detail-value">${payment.nombre_usuario}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Email:</span>
                        <span class="detail-value">${payment.email_usuario || 'N/A'}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Teléfono:</span>
                        <span class="detail-value">${payment.telefono_usuario || 'N/A'}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Monto:</span>
                        <span class="detail-value"><strong>$${parseFloat(payment.monto).toLocaleString('es-CO')}</strong></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Banco Origen:</span>
                        <span class="detail-value">${payment.banco_origen || 'N/A'}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Número de Referencia:</span>
                        <span class="detail-value">${payment.numero_referencia || 'N/A'}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Fecha de Transferencia:</span>
                        <span class="detail-value">${formatDate(payment.fecha_transferencia)}</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Estado:</span>
                        <span class="detail-value"><span class="status-badge status-${payment.estado}">${payment.estado}</span></span>
                    </div>
                </div>

                ${payment.comprobante_url ? `
                    <div>
                        <h3 style="margin-bottom: 12px;">Comprobante de Pago:</h3>
                        <img src="${payment.comprobante_url}" alt="Comprobante" class="receipt-image">
                    </div>
                ` : '<p style="color: #9ca3af;">No se subió comprobante</p>'}

                ${payment.estado === 'pendiente' || payment.estado === 'verificando' ? `
                    <div class="verification-form">
                        <h3 style="margin-bottom: 16px;">Verificar Pago</h3>
                        <div class="form-group">
                            <label>Notas de Verificación:</label>
                            <textarea id="verificationNotes" rows="3" placeholder="Agregar notas sobre la verificación..."></textarea>
                        </div>
                        <div class="modal-actions">
                            <button class="btn btn-approve" onclick="approvePayment(${payment.id})">
                                <i data-lucide="check"></i> Aprobar Pago
                            </button>
                            <button class="btn btn-reject" onclick="rejectPayment(${payment.id})">
                                <i data-lucide="x"></i> Rechazar Pago
                            </button>
                        </div>
                    </div>
                ` : ''}

                ${payment.nota_verificacion ? `
                    <div style="margin-top: 20px; padding: 16px; background: #f9fafb; border-radius: 8px;">
                        <strong>Notas de Verificación:</strong>
                        <p style="margin-top: 8px;">${payment.nota_verificacion}</p>
                    </div>
                ` : ''}
            `;

            document.getElementById('paymentModal').classList.add('active');
            lucide.createIcons();
        }

        function closeModal() {
            document.getElementById('paymentModal').classList.remove('active');
        }

        async function approvePayment(id) {
            const notes = document.getElementById('verificationNotes')?.value || '';

            if (!confirm('¿Estás seguro de aprobar este pago?')) return;

            try {
                const response = await fetch('/flash3/flash/api/pagos/pagos_transferencia_api.php', {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        pago_id: id,
                        aprobar: true,
                        notas: notes
                    })
                });

                const result = await response.json();

                if (result.success) {
                    alert('✅ Pago aprobado exitosamente');
                    closeModal();
                    loadPayments();
                } else {
                    alert('❌ Error: ' + result.error);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('❌ Error al aprobar el pago');
            }
        }

        async function rejectPayment(id) {
            const notes = document.getElementById('verificationNotes')?.value || '';

            if (!notes) {
                alert('Por favor ingresa una razón para el rechazo');
                return;
            }

            if (!confirm('¿Estás seguro de rechazar este pago?')) return;

            try {
                const response = await fetch('/flash3/flash/api/pagos/pagos_transferencia_api.php', {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        pago_id: id,
                        aprobar: false,
                        notas: notes
                    })
                });

                const result = await response.json();

                if (result.success) {
                    alert('✅ Pago rechazado');
                    closeModal();
                    loadPayments();
                } else {
                    alert('❌ Error: ' + result.error);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('❌ Error al rechazar el pago');
            }
        }

        // Cargar pagos al iniciar
        loadPayments();

        // Actualizar cada 30 segundos
        setInterval(loadPayments, 30000);
    </script>
</body>

</html>