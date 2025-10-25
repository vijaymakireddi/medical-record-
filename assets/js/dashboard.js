// Dashboard Page Functionality

document.addEventListener('DOMContentLoaded', async () => {
    await loadDashboardStats();
});

async function loadDashboardStats() {
    try {
        const response = await api.get(API_CONFIG.ENDPOINTS.DASHBOARD);
        
        if (response && response.success) {
            const stats = response.data;
            
            // Update stat cards
            document.getElementById('totalPatients').textContent = stats.total_patients || 0;
            document.getElementById('todayAppointments').textContent = stats.today_appointments || 0;
            document.getElementById('totalRecords').textContent = stats.total_records || 0;
            document.getElementById('pendingLabs').textContent = stats.pending_labs || 0;
            
            // Load upcoming appointments
            loadUpcomingAppointments(stats.upcoming_appointments || []);
            
            // Load recent patients
            loadRecentPatients(stats.recent_patients || []);
        }
    } catch (error) {
        console.error('Error loading dashboard stats:', error);
    }
}

function loadUpcomingAppointments(appointments) {
    const tbody = document.querySelector('#upcomingAppointmentsTable tbody');
    tbody.innerHTML = '';
    
    if (appointments.length === 0) {
        tbody.innerHTML = '<tr><td colspan="4" style="text-align: center;">No upcoming appointments</td></tr>';
        return;
    }
    
    appointments.forEach(appointment => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${appointment.patient_name}</td>
            <td>${appointment.doctor_name}</td>
            <td>${formatDateTime(appointment.appointment_date)}</td>
            <td><span class="badge badge-${getStatusColor(appointment.status)}">${appointment.status}</span></td>
        `;
        tbody.appendChild(row);
    });
}

function loadRecentPatients(patients) {
    const container = document.getElementById('recentPatientsList');
    container.innerHTML = '';
    
    if (patients.length === 0) {
        container.innerHTML = '<p style="text-align: center; color: #6b7280;">No recent patients</p>';
        return;
    }
    
    patients.forEach(patient => {
        const initials = `${patient.first_name.charAt(0)}${patient.last_name.charAt(0)}`;
        const patientItem = document.createElement('div');
        patientItem.className = 'patient-item';
        patientItem.innerHTML = `
            <div class="patient-avatar">${initials}</div>
            <div class="patient-details">
                <h4>${patient.first_name} ${patient.last_name}</h4>
                <p>${patient.phone || 'No phone'} • ${patient.email || 'No email'}</p>
            </div>
        `;
        container.appendChild(patientItem);
    });
}

function getStatusColor(status) {
    const statusColors = {
        'scheduled': 'info',
        'completed': 'success',
        'cancelled': 'danger',
        'no-show': 'warning'
    };
    return statusColors[status] || 'info';
}
