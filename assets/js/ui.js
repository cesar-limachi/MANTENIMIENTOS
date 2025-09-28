/**
 * Funciones de Interfaz de Usuario
 * Sistema de Mantenimiento de Flotas
 */

class UIManager {
    constructor() {
        this.currentTab = 'vehicles';
        this.vehicles = [];
        this.maintenances = [];
        this.alerts = [];
    }

    /**
     * Muestra una pestaña específica
     * @param {string} tabName - Nombre de la pestaña
     */
    showTab(tabName) {
        // Ocultar todas las pestañas
        document.querySelectorAll('.tab-content').forEach(tab => {
            tab.classList.remove('active');
        });
        
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('active');
        });

        // Mostrar la pestaña seleccionada
        document.getElementById(`${tabName}-tab`).classList.add('active');
        document.querySelector(`[onclick="showTab('${tabName}')"]`).classList.add('active');
        
        this.currentTab = tabName;

        // Cargar datos específicos de la pestaña
        this.loadTabData(tabName);
    }

    /**
     * Carga los datos específicos de cada pestaña
     * @param {string} tabName - Nombre de la pestaña
     */
    async loadTabData(tabName) {
        try {
            switch (tabName) {
                case 'vehicles':
                    await this.loadVehicles();
                    break;
                case 'maintenances':
                    await this.loadMaintenances();
                    break;
                case 'alerts':
                    await this.loadAlerts();
                    break;
                case 'stats':
                    await this.loadStats();
                    break;
            }
        } catch (error) {
            this.showToast('Error al cargar datos: ' + error.message, 'error');
        }
    }

    /**
     * Carga y muestra los vehículos
     */
    async loadVehicles() {
        this.showLoading();
        try {
            const response = await api.getVehicles();
            this.vehicles = response.data;
            this.renderVehicles();
            this.populateVehicleSelects();
        } catch (error) {
            this.showToast('Error al cargar vehículos: ' + error.message, 'error');
        } finally {
            this.hideLoading();
        }
    }

    /**
     * Renderiza la lista de vehículos
     */
    renderVehicles() {
        const container = document.getElementById('vehicles-grid');
        
        if (this.vehicles.length === 0) {
            container.innerHTML = `
                <div class="empty-state">
                    <i class="fas fa-car" style="font-size: 3rem; color: var(--text-muted); margin-bottom: 1rem;"></i>
                    <h3>No hay vehículos registrados</h3>
                    <p>Comienza registrando tu primer vehículo</p>
                </div>
            `;
            return;
        }

        container.innerHTML = this.vehicles.map(vehicle => `
            <div class="vehicle-card">
                <div class="vehicle-header">
                    <div class="vehicle-plate">${vehicle.plate}</div>
                </div>
                <div class="vehicle-info">
                    <h3>${vehicle.brand} ${vehicle.model}</h3>
                    <div class="vehicle-details">
                        <div class="vehicle-detail">
                            <label>Año</label>
                            <span>${vehicle.year}</span>
                        </div>
                        <div class="vehicle-detail">
                            <label>Kilometraje</label>
                            <span>${vehicle.mileage.toLocaleString()} km</span>
                        </div>
                        <div class="vehicle-detail">
                            <label>Mantenimientos</label>
                            <span>${vehicle.maintenance_count || 0}</span>
                        </div>
                        <div class="vehicle-detail">
                            <label>Último Mantenimiento</label>
                            <span>${vehicle.last_maintenance_date ? this.formatDate(vehicle.last_maintenance_date) : 'Nunca'}</span>
                        </div>
                    </div>
                </div>
                <div class="vehicle-actions">
                    <button class="btn btn-primary" onclick="viewVehicleMaintenances(${vehicle.id})">
                        <i class="fas fa-wrench"></i> Ver Mantenimientos
                    </button>
                    <button class="btn btn-secondary" onclick="showEditVehicleModal(${vehicle.id})">
                        <i class="fas fa-edit"></i> Editar
                    </button>
                    <button class="btn btn-danger" onclick="deleteVehicle(${vehicle.id})">
                        <i class="fas fa-trash"></i> Eliminar
                    </button>
                </div>
            </div>
        `).join('');
    }

    /**
     * Carga y muestra los mantenimientos
     */
    async loadMaintenances() {
        this.showLoading();
        try {
            const response = await api.getAllMaintenances();
            this.maintenances = response.data;
            this.renderMaintenances();
            this.populateVehicleFilter();
        } catch (error) {
            this.showToast('Error al cargar mantenimientos: ' + error.message, 'error');
        } finally {
            this.hideLoading();
        }
    }

    /**
     * Renderiza la lista de mantenimientos
     */
    renderMaintenances(filteredMaintenances = null) {
        const container = document.getElementById('maintenances-list');
        const maintenances = filteredMaintenances || this.maintenances;
        
        if (maintenances.length === 0) {
            container.innerHTML = `
                <div class="empty-state">
                    <i class="fas fa-wrench" style="font-size: 3rem; color: var(--text-muted); margin-bottom: 1rem;"></i>
                    <h3>No hay mantenimientos registrados</h3>
                    <p>Comienza registrando el primer mantenimiento</p>
                </div>
            `;
            return;
        }

        container.innerHTML = maintenances.map(maintenance => `
            <div class="maintenance-item">
                <div class="maintenance-header">
                    <div class="maintenance-type">${maintenance.type}</div>
                    <div class="maintenance-date">${this.formatDate(maintenance.maintenance_date)}</div>
                </div>
                <div class="maintenance-details">
                    <div class="maintenance-detail">
                        <label>Vehículo</label>
                        <span>${maintenance.plate} - ${maintenance.brand} ${maintenance.model}</span>
                    </div>
                    <div class="maintenance-detail">
                        <label>Kilometraje</label>
                        <span>${maintenance.mileage_at_maintenance.toLocaleString()} km</span>
                    </div>
                    <div class="maintenance-detail">
                        <label>Costo</label>
                        <span>$${parseFloat(maintenance.cost).toFixed(2)}</span>
                    </div>
                    ${maintenance.next_maintenance_date ? `
                    <div class="maintenance-detail">
                        <label>Próximo Mantenimiento</label>
                        <span>${this.formatDate(maintenance.next_maintenance_date)}</span>
                    </div>
                    ` : ''}
                </div>
                ${maintenance.description ? `
                <div class="maintenance-description">
                    ${maintenance.description}
                </div>
                ` : ''}
                <div class="maintenance-actions">
                    <button class="btn btn-secondary btn-sm" onclick="showEditMaintenanceModal(${maintenance.id})">
                        <i class="fas fa-edit"></i> Editar
                    </button>
                    <button class="btn btn-danger btn-sm" onclick="deleteMaintenance(${maintenance.id})">
                        <i class="fas fa-trash"></i> Eliminar
                    </button>
                </div>
            </div>
        `).join('');
    }

    /**
     * Carga y muestra las alertas
     */
    async loadAlerts() {
        this.showLoading();
        try {
            const response = await api.getAlerts();
            this.alerts = response.data;
            this.renderAlerts();
            this.updateAlertsBadge();
        } catch (error) {
            this.showToast('Error al cargar alertas: ' + error.message, 'error');
        } finally {
            this.hideLoading();
        }
    }

    /**
     * Renderiza la lista de alertas
     */
    renderAlerts() {
        const container = document.getElementById('alerts-list');
        
        if (this.alerts.length === 0) {
            container.innerHTML = `
                <div class="empty-state">
                    <i class="fas fa-check-circle" style="font-size: 3rem; color: var(--success-color); margin-bottom: 1rem;"></i>
                    <h3>¡Excelente!</h3>
                    <p>No hay alertas de mantenimiento pendientes</p>
                </div>
            `;
            return;
        }

        container.innerHTML = this.alerts.map(alert => `
            <div class="alert-item ${alert.priority}-priority">
                <div class="alert-header">
                    <div class="alert-vehicle">${alert.plate} - ${alert.brand} ${alert.model}</div>
                    <div class="alert-priority ${alert.priority}">${alert.priority}</div>
                </div>
                <div class="alert-details">
                    <div class="maintenance-detail">
                        <label>Tipo de Mantenimiento</label>
                        <span>${alert.type}</span>
                    </div>
                    ${alert.next_maintenance_date ? `
                    <div class="maintenance-detail">
                        <label>Fecha Programada</label>
                        <span>${this.formatDate(alert.next_maintenance_date)}</span>
                    </div>
                    <div class="maintenance-detail">
                        <label>Días Restantes</label>
                        <span>${alert.days_until_maintenance} días</span>
                    </div>
                    ` : ''}
                    ${alert.next_maintenance_mileage ? `
                    <div class="maintenance-detail">
                        <label>Kilometraje Programado</label>
                        <span>${alert.next_maintenance_mileage.toLocaleString()} km</span>
                    </div>
                    <div class="maintenance-detail">
                        <label>Kilómetros Restantes</label>
                        <span>${alert.miles_until_maintenance.toLocaleString()} km</span>
                    </div>
                    ` : ''}
                </div>
            </div>
        `).join('');
    }

    /**
     * Carga y muestra las estadísticas
     */
    async loadStats() {
        this.showLoading();
        try {
            // Obtener datos para estadísticas
            const vehiclesResponse = await api.getVehicles();
            const maintenancesResponse = await api.getAllMaintenances();
            const alertsResponse = await api.getAlerts();
            
            this.renderStats({
                vehicles: vehiclesResponse.data,
                maintenances: maintenancesResponse.data,
                alerts: alertsResponse.data
            });
        } catch (error) {
            this.showToast('Error al cargar estadísticas: ' + error.message, 'error');
        } finally {
            this.hideLoading();
        }
    }

    /**
     * Renderiza las estadísticas
     */
    renderStats(data) {
        const container = document.getElementById('stats-grid');
        
        // Calcular estadísticas
        const totalVehicles = data.vehicles.length;
        const totalMaintenances = data.maintenances.length;
        const totalAlerts = data.alerts.length;
        const totalCost = data.maintenances.reduce((sum, m) => sum + parseFloat(m.cost), 0);
        const avgMileage = data.vehicles.length > 0 ? 
            data.vehicles.reduce((sum, v) => sum + v.mileage, 0) / data.vehicles.length : 0;
        
        // Mantenimientos por mes (últimos 6 meses)
        const monthlyMaintenances = this.calculateMonthlyMaintenances(data.maintenances);
        
        container.innerHTML = `
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-car"></i></div>
                <div class="stat-value">${totalVehicles}</div>
                <div class="stat-label">Vehículos Registrados</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-wrench"></i></div>
                <div class="stat-value">${totalMaintenances}</div>
                <div class="stat-label">Mantenimientos Realizados</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-bell"></i></div>
                <div class="stat-value">${totalAlerts}</div>
                <div class="stat-label">Alertas Activas</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-dollar-sign"></i></div>
                <div class="stat-value">$${totalCost.toFixed(2)}</div>
                <div class="stat-label">Costo Total</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-tachometer-alt"></i></div>
                <div class="stat-value">${Math.round(avgMileage).toLocaleString()}</div>
                <div class="stat-label">Kilometraje Promedio</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-chart-line"></i></div>
                <div class="stat-value">${monthlyMaintenances}</div>
                <div class="stat-label">Mantenimientos este Mes</div>
            </div>
        `;
    }

    /**
     * Calcula mantenimientos por mes
     */
    calculateMonthlyMaintenances(maintenances) {
        const currentMonth = new Date().getMonth();
        const currentYear = new Date().getFullYear();
        
        return maintenances.filter(m => {
            const maintenanceDate = new Date(m.maintenance_date);
            return maintenanceDate.getMonth() === currentMonth && 
                   maintenanceDate.getFullYear() === currentYear;
        }).length;
    }

    /**
     * Pobla los selects de vehículos
     */
    populateVehicleSelects() {
        const selects = ['maintenance-vehicle'];
        selects.forEach(selectId => {
            const select = document.getElementById(selectId);
            if (select) {
                select.innerHTML = '<option value="">Seleccionar vehículo</option>' +
                    this.vehicles.map(vehicle => 
                        `<option value="${vehicle.id}">${vehicle.plate} - ${vehicle.brand} ${vehicle.model}</option>`
                    ).join('');
            }
        });
    }

    /**
     * Pobla el filtro de vehículos en mantenimientos
     */
    populateVehicleFilter() {
        const select = document.getElementById('vehicle-filter');
        if (select) {
            select.innerHTML = '<option value="">Todos los vehículos</option>' +
                this.vehicles.map(vehicle => 
                    `<option value="${vehicle.id}">${vehicle.plate} - ${vehicle.brand} ${vehicle.model}</option>`
                ).join('');
        }
    }

    /**
     * Actualiza el badge de alertas
     */
    updateAlertsBadge() {
        const badge = document.getElementById('alerts-badge');
        if (badge) {
            badge.textContent = this.alerts.length;
            badge.style.display = this.alerts.length > 0 ? 'inline' : 'none';
        }
    }

    /**
     * Filtra vehículos por búsqueda
     */
    filterVehicles() {
        const searchTerm = document.getElementById('vehicle-search').value.toLowerCase();
        const filteredVehicles = this.vehicles.filter(vehicle => 
            vehicle.plate.toLowerCase().includes(searchTerm) ||
            vehicle.brand.toLowerCase().includes(searchTerm) ||
            vehicle.model.toLowerCase().includes(searchTerm)
        );
        this.renderVehicles(filteredVehicles);
    }

    /**
     * Filtra mantenimientos por vehículo
     */
    filterMaintenances() {
        const vehicleId = document.getElementById('vehicle-filter').value;
        const filteredMaintenances = vehicleId ? 
            this.maintenances.filter(m => m.vehicle_id == vehicleId) : 
            this.maintenances;
        this.renderMaintenances(filteredMaintenances);
    }

    /**
     * Muestra un modal
     */
    showModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.add('show');
            modal.style.display = 'flex';
        }
    }

    /**
     * Cierra un modal
     */
    closeModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.remove('show');
            modal.style.display = 'none';
        }
    }

    /**
     * Muestra el overlay de carga
     */
    showLoading() {
        const overlay = document.getElementById('loading-overlay');
        if (overlay) {
            overlay.classList.add('show');
        }
    }

    /**
     * Oculta el overlay de carga
     */
    hideLoading() {
        const overlay = document.getElementById('loading-overlay');
        if (overlay) {
            overlay.classList.remove('show');
        }
    }

    /**
     * Muestra una notificación toast
     */
    showToast(message, type = 'success') {
        const container = document.getElementById('toast-container');
        const toast = document.createElement('div');
        toast.className = `toast ${type}`;
        toast.innerHTML = `
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <i class="fas fa-${this.getToastIcon(type)}"></i>
                <span>${message}</span>
            </div>
        `;
        
        container.appendChild(toast);
        
        // Auto-remove after 5 seconds
        setTimeout(() => {
            toast.remove();
        }, 5000);
    }

    /**
     * Obtiene el icono para el tipo de toast
     */
    getToastIcon(type) {
        const icons = {
            success: 'check-circle',
            error: 'exclamation-circle',
            warning: 'exclamation-triangle',
            info: 'info-circle'
        };
        return icons[type] || 'info-circle';
    }

    /**
     * Formatea una fecha
     */
    formatDate(dateString) {
        const date = new Date(dateString);
        return date.toLocaleDateString('es-ES', {
            year: 'numeric',
            month: 'short',
            day: 'numeric'
        });
    }

    /**
     * Resetea un formulario
     */
    resetForm(formId) {
        const form = document.getElementById(formId);
        if (form) {
            form.reset();
        }
    }

    async showEditVehicleModal(id) {
        try {
            this.showLoading();
            const response = await api.getVehicleById(id);
            const vehicle = response.data;

            document.getElementById('edit-vehicle-id').value = vehicle.id;
            document.getElementById('edit-vehicle-plate').value = vehicle.plate;
            document.getElementById('edit-vehicle-brand').value = vehicle.brand;
            document.getElementById('edit-vehicle-model').value = vehicle.model;
            document.getElementById('edit-vehicle-year').value = vehicle.year;
            document.getElementById('edit-vehicle-mileage').value = vehicle.mileage;

            this.showModal('edit-vehicle-modal');
        } catch (error) {
            this.showToast('Error al cargar datos del vehículo: ' + error.message, 'error');
        } finally {
            this.hideLoading();
        }
    }

    async showEditMaintenanceModal(id) {
        try {
            this.showLoading();
            const response = await api.getMaintenanceById(id);
            const maintenance = response.data;

            document.getElementById('edit-maintenance-id').value = maintenance.id;
            document.getElementById('edit-maintenance-vehicle-display').value = `${maintenance.plate} - ${maintenance.brand} ${maintenance.model}`;
            document.getElementById('edit-maintenance-type').value = maintenance.type;
            document.getElementById('edit-maintenance-description').value = maintenance.description;
            document.getElementById('edit-maintenance-date').value = maintenance.maintenance_date;
            document.getElementById('edit-maintenance-mileage').value = maintenance.mileage_at_maintenance;
            document.getElementById('edit-next-maintenance-date').value = maintenance.next_maintenance_date;
            document.getElementById('edit-next-maintenance-mileage').value = maintenance.next_maintenance_mileage;
            document.getElementById('edit-maintenance-cost').value = maintenance.cost;

            this.showModal('edit-maintenance-modal');
        } catch (error) {
            this.showToast('Error al cargar datos del mantenimiento: ' + error.message, 'error');
        } finally {
            this.hideLoading();
        }
    }
}

// Instancia global del UI Manager
const ui = new UIManager();