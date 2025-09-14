/**
 * API Client para Sistema de Mantenimiento de Flotas
 * Manejo de peticiones HTTP y comunicación con el backend
 */

/**
 * API Client para Sistema de Mantenimiento de Flotas
 * Manejo de peticiones HTTP y comunicación con el backend
 */

class FleetAPI {
    constructor() {
        this.baseURL = 'api.php';
    }

    /**
     * Realiza una petición HTTP
     * @param {string} endpoint - Endpoint de la API
     * @param {string} method - Método HTTP
     * @param {Object} data - Datos a enviar
     * @returns {Promise} Respuesta de la API
     */
    async request(endpoint, method = 'GET', data = null, params = {}) {
        try {
            const url = new URL(this.baseURL, window.location.href);
            url.searchParams.set('path', endpoint);

            for (const key in params) {
                url.searchParams.set(key, params[key]);
            }

            const options = {
                method: method,
                headers: {
                    'Content-Type': 'application/json',
                }
            };

            if (data && method !== 'GET') {
                options.body = JSON.stringify(data);
            }

            const response = await fetch(url, options);
            
            const contentType = response.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                const text = await response.text();
                console.error('Respuesta no es JSON:', text);
                throw new Error(`Respuesta no es JSON: ${text.substring(0, 200)}...`);
            }
            
            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.message || `Error ${response.status}: ${response.statusText}`);
            }

            return result;
        } catch (error) {
            console.error('API Error:', error);
            throw error;
        }
    }

    // ... Métodos de vehículos ...
    async getVehicles() {
        return await this.request('vehicles');
    }

    async getVehicleById(id) {
        return await this.request('vehicles', 'GET', null, { id });
    }

    async createVehicle(vehicleData) {
        return await this.request('vehicles', 'POST', vehicleData);
    }

    async updateVehicle(id, vehicleData) {
        return await this.request('vehicle/update', 'POST', { id, ...vehicleData });
    }

    async deleteVehicle(id) {
        return await this.request('vehicle/delete', 'POST', { id });
    }

    // ... Métodos de mantenimientos ...
    async getAllMaintenances() {
        return await this.request('maintenances');
    }

    async getMaintenanceById(id) {
        return await this.request('maintenances', 'GET', null, { id });
    }
    
    async getVehicleMaintenances(vehicleId) {
        return await this.request('vehicles/maintenances', 'GET', null, { vehicle_id: vehicleId });
    }

    async createMaintenance(maintenanceData) {
        return await this.request('maintenances', 'POST', maintenanceData);
    }

    async updateMaintenance(id, maintenanceData) {
        return await this.request('maintenance/update', 'POST', { id, ...maintenanceData });
    }

    async deleteMaintenance(id) {
        return await this.request('maintenance/delete', 'POST', { id });
    }

    // ... Otros métodos ...
    async getAlerts() {
        return await this.request('alerts');
    }

    async getMaintenanceTypes(search = null) {
        const params = search ? { search } : {};
        return await this.request('maintenance-types', 'GET', null, params);
    }
}

// Instancia global de la API
const api = new FleetAPI();
