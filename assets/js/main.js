/**
 * Funciones principales del sistema
 * Sistema de Mantenimiento de Flotas
 */

// Variables globales
let currentVehicleId = null;
let maintenanceTypes = [];

/**
 * Inicialización del sistema
 */
document.addEventListener('DOMContentLoaded', function() {
    // Cargar datos iniciales
    loadInitialData();
    
    // Configurar fecha actual en formularios
    setCurrentDate();
    
    // Configurar event listeners
    setupEventListeners();
});

/**
 * Carga los datos iniciales del sistema
 */
async function loadInitialData() {
    try {
        ui.showLoading();
        
        // Cargar vehículos, alertas y tipos de mantenimiento en paralelo
        await Promise.all([
            ui.loadVehicles(),
            ui.loadAlerts(),
            loadMaintenanceTypes()
        ]);
        
        ui.showToast('Sistema cargado correctamente', 'success');
    } catch (error) {
        ui.showToast('Error al cargar datos iniciales: ' + error.message, 'error');
    } finally {
        ui.hideLoading();
    }
}

/**
 * Configura autocompletado en vivo del tipo de mantenimiento
 */
function setupMaintenanceTypeAutocomplete(inputId, datalistId) {
    const input = document.getElementById(inputId);
    if (!input) return;

    // Evitar registrar múltiples listeners
    if (input._autocompleteBound) return;
    input._autocompleteBound = true;

    input.addEventListener('input', async function() {
        const term = input.value.trim();
        try {
            const resp = await api.getMaintenanceTypes(term || null);
            maintenanceTypes = resp.data || [];
            loadMaintenanceTypesIntoDatalist(datalistId);
        } catch (e) {
            console.error('Error buscando tipos de mantenimiento:', e);
        }
    });
}

/**
 * Configura los event listeners
 */
function setupEventListeners() {
    // Cerrar modales al hacer clic fuera
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('modal')) {
            const modalId = e.target.id;
            ui.closeModal(modalId);
        }
    });
    
    // Cerrar modales con tecla Escape
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('.modal.show').forEach(modal => {
                ui.closeModal(modal.id);
            });
        }
    });
    
    // Auto-completar kilometraje del vehículo en formulario de mantenimiento
    document.getElementById('maintenance-vehicle')?.addEventListener('change', function() {
        const vehicleId = this.value;
        if (vehicleId) {
            const vehicle = ui.vehicles.find(v => v.id == vehicleId);
            if (vehicle) {
                document.getElementById('maintenance-mileage').value = vehicle.mileage;
            }
        }
    });
}

/**
 * Establece la fecha actual en los campos de fecha
 */
function setCurrentDate() {
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('maintenance-date').value = today;
}

/**
 * Muestra una pestaña específica
 */
function showTab(tabName) {
    ui.showTab(tabName);
}

/**
 * Muestra el modal para agregar vehículo
 */
function showAddVehicleModal() {
    ui.resetForm('add-vehicle-form');
    ui.showModal('add-vehicle-modal');
}

/**
 * Muestra el modal para agregar mantenimiento
 */
async function showAddMaintenanceModal() {
    ui.resetForm('add-maintenance-form');
    setCurrentDate();
    
    // Asegurar que los tipos de mantenimiento estén cargados
    if (maintenanceTypes.length === 0) {
        await loadMaintenanceTypes();
    }
    
    loadMaintenanceTypesIntoDatalist('maintenance-types-list');
    // Configurar autocompletado en vivo para tipos
    setupMaintenanceTypeAutocomplete('maintenance-type', 'maintenance-types-list');
    ui.showModal('add-maintenance-modal');
}

/**
 * Cierra un modal
 */
function closeModal(modalId) {
    ui.closeModal(modalId);
}

/**
 * Agrega un nuevo vehículo
 */
async function addVehicle(event) {
    event.preventDefault();
    
    const formData = new FormData(event.target);
    const plate = formData.get('plate').toUpperCase().trim();
    
    // Debug: mostrar la placa que se está validando
    console.log('Placa a validar:', plate, 'Longitud:', plate.length);
    
    // Validar formato de placa antes de enviar
    if (!validatePlate(plate)) {
        console.log('Validación de placa falló para:', plate);
        ui.showToast('La placa debe tener el formato ABC-123 (3 caracteres alfanuméricos, guión, 3 números)', 'error');
        return;
    }
    console.log('Placa validada correctamente:', plate);
    
    const vehicleData = {
        plate: plate,
        brand: formData.get('brand').trim(),
        model: formData.get('model').trim(),
        year: parseInt(formData.get('year')),
        mileage: parseInt(formData.get('mileage')) || 0
    };
    
    try {
        ui.showLoading();
        const response = await api.createVehicle(vehicleData);
        
        ui.showToast('Vehículo registrado correctamente', 'success');
        ui.closeModal('add-vehicle-modal');
        
        // Recargar datos
        await ui.loadVehicles();
        await ui.loadAlerts();
        
    } catch (error) {
        ui.showToast('Error al registrar vehículo: ' + error.message, 'error');
    } finally {
        ui.hideLoading();
    }
}

/**
 * Agrega un nuevo mantenimiento
 */
async function addMaintenance(event) {
    event.preventDefault();
    
    const formData = new FormData(event.target);
    const maintenanceData = {
        vehicle_id: parseInt(formData.get('vehicle_id')),
        type: formData.get('type'),
        description: formData.get('description'),
        maintenance_date: formData.get('maintenance_date'),
        mileage_at_maintenance: parseInt(formData.get('mileage_at_maintenance')),
        next_maintenance_date: formData.get('next_maintenance_date') || null,
        next_maintenance_mileage: formData.get('next_maintenance_mileage') ? 
            parseInt(formData.get('next_maintenance_mileage')) : null,
        cost: parseFloat(formData.get('cost')) || 0
    };
    
    try {
        ui.showLoading();
        const response = await api.createMaintenance(maintenanceData);
        
        ui.showToast('Mantenimiento registrado correctamente', 'success');
        ui.closeModal('add-maintenance-modal');
        
        // Recargar datos
        await ui.loadVehicles();
        await ui.loadMaintenances();
        await ui.loadAlerts();
        
    } catch (error) {
        ui.showToast('Error al registrar mantenimiento: ' + error.message, 'error');
    } finally {
        ui.hideLoading();
    }
}

/**
 * Filtra vehículos por búsqueda
 */
function filterVehicles() {
    ui.filterVehicles();
}

/**
 * Filtra mantenimientos por vehículo
 */
function filterMaintenances() {
    ui.filterMaintenances();
}

/**
 * Ve los mantenimientos de un vehículo específico
 */
async function viewVehicleMaintenances(vehicleId) {
    try {
        ui.showLoading();
        
        // Cambiar a la pestaña de mantenimientos
        ui.showTab('maintenances');
        
        // Filtrar por el vehículo seleccionado
        document.getElementById('vehicle-filter').value = vehicleId;
        ui.filterMaintenances();
        
        ui.showToast('Mostrando mantenimientos del vehículo seleccionado', 'info');
        
    } catch (error) {
        ui.showToast('Error al cargar mantenimientos: ' + error.message, 'error');
    } finally {
        ui.hideLoading();
    }
}

/**
 * Valida el formato de placa
 */
function validatePlate(plate) {
    // Acepta formato ABC-123 o A1B-234 (3 caracteres alfanuméricos, guión, 3 números)
    const plateRegex = /^[A-Z0-9]{3}-[0-9]{3}$/;
    return plateRegex.test(plate);
}

/**
 * Formatea la placa automáticamente
 */
function formatPlate(input) {
    let value = input.value.toUpperCase().replace(/[^A-Z0-9]/g, '');
    
    if (value.length >= 3) {
        value = value.substring(0, 3) + '-' + value.substring(3, 6);
    }
    
    input.value = value;
    
    // Validar formato en tiempo real
    if (value.length === 7) {
        const isValid = /^[A-Z0-9]{3}-[0-9]{3}$/.test(value);
        input.style.borderColor = isValid ? '#28a745' : '#dc3545';
    } else {
        input.style.borderColor = '';
    }
}

/**
 * Calcula automáticamente la próxima fecha de mantenimiento
 */
function calculateNextMaintenanceDate() {
    const maintenanceDate = document.getElementById('maintenance-date').value;
    const maintenanceType = document.getElementById('maintenance-type').value.toLowerCase();
    
    if (!maintenanceDate) return;
    
    const date = new Date(maintenanceDate);
    let nextDate = new Date(date);
    
    // Calcular próxima fecha basada en el tipo de mantenimiento
    if (maintenanceType.includes('aceite') || maintenanceType.includes('oil')) {
        nextDate.setMonth(nextDate.getMonth() + 6); // 6 meses
    } else if (maintenanceType.includes('freno') || maintenanceType.includes('brake')) {
        nextDate.setMonth(nextDate.getMonth() + 12); // 12 meses
    } else if (maintenanceType.includes('general') || maintenanceType.includes('preventivo')) {
        nextDate.setMonth(nextDate.getMonth() + 12); // 12 meses
    } else {
        nextDate.setMonth(nextDate.getMonth() + 6); // Default: 6 meses
    }
    
    document.getElementById('next-maintenance-date').value = nextDate.toISOString().split('T')[0];
}

/**
 * Calcula automáticamente el próximo kilometraje de mantenimiento
 */
function calculateNextMaintenanceMileage() {
    const currentMileage = parseInt(document.getElementById('maintenance-mileage').value) || 0;
    const maintenanceType = document.getElementById('maintenance-type').value.toLowerCase();
    
    let nextMileage = currentMileage;
    
    // Calcular próximo kilometraje basado en el tipo de mantenimiento
    if (maintenanceType.includes('aceite') || maintenanceType.includes('oil')) {
        nextMileage += 10000; // 10,000 km
    } else if (maintenanceType.includes('freno') || maintenanceType.includes('brake')) {
        nextMileage += 20000; // 20,000 km
    } else if (maintenanceType.includes('general') || maintenanceType.includes('preventivo')) {
        nextMileage += 30000; // 30,000 km
    } else {
        nextMileage += 10000; // Default: 10,000 km
    }
    
    document.getElementById('next-maintenance-mileage').value = nextMileage;
}

/**
 * Exporta datos a CSV (función básica)
 */
function exportToCSV(data, filename) {
    if (!data || data.length === 0) {
        ui.showToast('No hay datos para exportar', 'warning');
        return;
    }
    
    const headers = Object.keys(data[0]);
    const csvContent = [
        headers.join(','),
        ...data.map(row => headers.map(header => `"${row[header] || ''}"`).join(','))
    ].join('\n');
    
    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);
    
    link.setAttribute('href', url);
    link.setAttribute('download', filename);
    link.style.visibility = 'hidden';
    
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    
    ui.showToast('Datos exportados correctamente', 'success');
}

/**
 * Carga los tipos de mantenimiento desde la API
 */
async function loadMaintenanceTypes() {
    try {
        const response = await api.getMaintenanceTypes();
        maintenanceTypes = response.data || [];
        console.log('Tipos de mantenimiento cargados:', maintenanceTypes);
    } catch (error) {
        console.error('Error al cargar tipos de mantenimiento:', error);
        maintenanceTypes = [];
    }
}

/**
 * Carga los tipos de mantenimiento en un datalist
 */
function loadMaintenanceTypesIntoDatalist(datalistId) {
    const datalist = document.getElementById(datalistId);
    if (!datalist) {
        console.error('Datalist no encontrado:', datalistId);
        return;
    }
    
    console.log('Cargando tipos en datalist:', datalistId, 'Tipos disponibles:', maintenanceTypes.length);
    
    datalist.innerHTML = '';
    
    maintenanceTypes.forEach(type => {
        const option = document.createElement('option');
        option.value = type.name;
        option.textContent = type.name + (type.usage_count > 0 ? ` (usado ${type.usage_count} veces)` : '');
        datalist.appendChild(option);
    });
    
    console.log('Opciones agregadas al datalist:', datalist.children.length);
}

/**
 * Refresca todos los datos del sistema
 */
async function refreshData() {
    try {
        ui.showLoading();
        
        await Promise.all([
            ui.loadVehicles(),
            ui.loadMaintenances(),
            ui.loadAlerts(),
            loadMaintenanceTypes()
        ]);
        
        ui.showToast('Datos actualizados correctamente', 'success');
    } catch (error) {
        ui.showToast('Error al actualizar datos: ' + error.message, 'error');
    } finally {
        ui.hideLoading();
    }
}

function showEditVehicleModal(id) {
    ui.showEditVehicleModal(id);
}

async function showEditMaintenanceModal(id) {
    // Asegurar que los tipos de mantenimiento estén cargados
    if (maintenanceTypes.length === 0) {
        await loadMaintenanceTypes();
    }
    
    loadMaintenanceTypesIntoDatalist('edit-maintenance-types-list');
    // Configurar autocompletado en vivo para tipos en edición
    setupMaintenanceTypeAutocomplete('edit-maintenance-type', 'edit-maintenance-types-list');
    ui.showEditMaintenanceModal(id);
}

async function updateVehicle(event) {
    event.preventDefault();
    const formData = new FormData(event.target);
    const plate = formData.get('plate').toUpperCase();
    
    // Validar formato de placa antes de enviar
    if (!validatePlate(plate)) {
        ui.showToast('La placa debe tener el formato ABC-123 (3 letras, guión, 3 números)', 'error');
        return;
    }
    
    const vehicleData = {
        id: parseInt(formData.get('id')),
        plate: plate,
        brand: formData.get('brand'),
        model: formData.get('model'),
        year: parseInt(formData.get('year')),
        mileage: parseInt(formData.get('mileage')) || 0
    };

    try {
        ui.showLoading();
        await api.updateVehicle(vehicleData.id, vehicleData);
        ui.showToast('Vehículo actualizado correctamente', 'success');
        ui.closeModal('edit-vehicle-modal');
        await ui.loadVehicles();
        await ui.loadAlerts();
    } catch (error) {
        ui.showToast('Error al actualizar vehículo: ' + error.message, 'error');
    } finally {
        ui.hideLoading();
    }
}

async function updateMaintenance(event) {
    event.preventDefault();
    const formData = new FormData(event.target);
    const maintenanceData = {
        id: parseInt(formData.get('id')),
        type: formData.get('type'),
        description: formData.get('description'),
        maintenance_date: formData.get('maintenance_date'),
        mileage_at_maintenance: parseInt(formData.get('mileage_at_maintenance')),
        next_maintenance_date: formData.get('next_maintenance_date') || null,
        next_maintenance_mileage: formData.get('next_maintenance_mileage') ? 
            parseInt(formData.get('next_maintenance_mileage')) : null,
        cost: parseFloat(formData.get('cost')) || 0
    };

    try {
        ui.showLoading();
        await api.updateMaintenance(maintenanceData.id, maintenanceData);
        ui.showToast('Mantenimiento actualizado correctamente', 'success');
        ui.closeModal('edit-maintenance-modal');
        await ui.loadMaintenances();
        await ui.loadAlerts();
    } catch (error) {
        ui.showToast('Error al actualizar mantenimiento: ' + error.message, 'error');
    } finally {
        ui.hideLoading();
    }
}

async function deleteVehicle(id) {
    if (confirm('¿Está seguro de que desea eliminar este vehículo? Esta acción no se puede deshacer.')) {
        try {
            ui.showLoading();
            await api.deleteVehicle(id);
            ui.showToast('Vehículo eliminado correctamente', 'success');
            await ui.loadVehicles();
            await ui.loadAlerts();
        } catch (error) {
            ui.showToast('Error al eliminar vehículo: ' + error.message, 'error');
        } finally {
            ui.hideLoading();
        }
    }
}

async function deleteMaintenance(id) {
    if (confirm('¿Está seguro de que desea eliminar este mantenimiento? Esta acción no se puede deshacer.')) {
        try {
            ui.showLoading();
            await api.deleteMaintenance(id);
            ui.showToast('Mantenimiento eliminado correctamente', 'success');
            await ui.loadMaintenances();
            await ui.loadAlerts();
        } catch (error) {
            ui.showToast('Error al eliminar mantenimiento: ' + error.message, 'error');
        } finally {
            ui.hideLoading();
        }
    }
}

/**
 * Maneja errores globales
 */
window.addEventListener('error', function(e) {
    console.error('Error global:', e.error);
    ui.showToast('Ha ocurrido un error inesperado', 'error');
});

/**
 * Maneja promesas rechazadas no capturadas
 */
window.addEventListener('unhandledrejection', function(e) {
    console.error('Promesa rechazada:', e.reason);
    ui.showToast('Error en operación asíncrona', 'error');
});