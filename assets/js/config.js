// API Configuration
const API_CONFIG = {
    BASE_URL: 'http://localhost/medical%20record/api',
    ENDPOINTS: {
        LOGIN: '/auth/login.php',
        LOGOUT: '/auth/logout.php',
        REGISTER: '/auth/register.php',
        CHECK_SESSION: '/auth/check_session.php',
        PATIENTS: '/patients/patients.php',
        RECORDS: '/records/records.php',
        APPOINTMENTS: '/appointments/appointments.php',
        DASHBOARD: '/dashboard/stats.php'
    }
};

// Helper function to get full API URL
function getApiUrl(endpoint) {
    return API_CONFIG.BASE_URL + API_CONFIG.ENDPOINTS[endpoint];
}
