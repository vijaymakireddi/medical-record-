// Appointments Page Functionality

let currentFilters = {
    status: '',
    date: ''
};

document.addEventListener('DOMContentLoaded', () => {
    loadAppointments();
    loadPatientsList();
    loadDoctorsList();
    initializeEventListeners();
});

function initializeEventListeners() {
    // Add appointment button
    document.getElementById('addAppointmentBtn').addEventListener('click', () => {
        openAppointmentModal();
    });
    
    // Close modal buttons
    document.getElementById('closeModal').addEventListener('click', closeAppointmentModal);
    document.getElementById('cancelBtn').addEventListener('click', closeAppointmentModal);
    
    // Filter button
    document.getElementById('filterBtn').addEventListener('click', () => {
        currentFilters.status = document.getElementById('filterStatus').value;
        currentFilters.date = document.getElementById('filterDate').value;
        loadAppointments();
    });
    
    // Appointment form submission
    document.getElementById('appointmentForm').addEventListener('submit', handleAppointmentSubmit);
    
    // Click outside modal to close
    document.getElementById('appointmentModal').addEventListener('click', (e) => {
        if (e.target.id === 'appointmentModal') {
            closeAppointmentModal();
        }
    });
}

async function loadAppointments() {
    try {
        const response = await api.get(API_CONFIG.ENDPOINTS.APPOINTMENTS, currentFilters);
        
        if (response && response.success) {
            displayAppointments(response.data);
        }
    } catch (error) {
        console.error('Error loading appointments:', error);
    }
}

function displayAppointments(appointments) {
    const tbody = document.querySelector('#appointmentsTable tbody');
    tbody.innerHTML = '';
    
    if (appointments.length === 0) {
        tbody.innerHTML = '<tr><td colspan="8" style="text-align: center;">No appointments found</td></tr>';
        return;
    }
    
    appointments.forEach(appointment => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${appointment.appointment_id}</td>
            <td>${appointment.patient_name}</td>
            <td>${appointment.doctor_name}</td>
            <td>${formatDateTime(appointment.appointment_date)}</td>
            <td>${appointment.duration} min</td>
            <td>${appointment.reason || 'N/A'}</td>
            <td><span class="badge badge-${getStatusColor(appointment.status)}">${appointment.status}</span></td>
            <td>
                <button class="action-btn edit" onclick="editAppointment(${appointment.appointment_id})" title="Edit">
                    <i class="fas fa-edit"></i>
                </button>
                <button class="action-btn delete" onclick="deleteAppointment(${appointment.appointment_id})" title="Delete">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        `;
        tbody.appendChild(row);
    });
}

async function loadPatientsList() {
    try {
        const response = await api.get(API_CONFIG.ENDPOINTS.PATIENTS, { limit: 100 });
        
        if (response && response.success) {
            const select = document.getElementById('patientSelect');
            select.innerHTML = '<option value="">Select Patient</option>';
            
            response.data.forEach(patient => {
                const option = document.createElement('option');
                option.value = patient.patient_id;
                option.textContent = `${patient.first_name} ${patient.last_name}`;
                select.appendChild(option);
            });
        }
    } catch (error) {
        console.error('Error loading patients:', error);
    }
}

async function loadDoctorsList() {
    // For demo purposes, we'll use the doctors from the users table
    const select = document.getElementById('doctorSelect');
    select.innerHTML = `
        <option value="">Select Doctor</option>
        <option value="2">Dr. John Smith</option>
    `;
}

function openAppointmentModal(appointment = null) {
    const modal = document.getElementById('appointmentModal');
    const form = document.getElementById('appointmentForm');
    const title = document.getElementById('modalTitle');
    
    form.reset();
    
    if (appointment) {
        title.innerHTML = '<i class="fas fa-calendar-edit"></i> Edit Appointment';
        document.getElementById('appointmentId').value = appointment.appointment_id;
        document.getElementById('patientSelect').value = appointment.patient_id;
        document.getElementById('doctorSelect').value = appointment.doctor_id;
        
        // Format datetime for input
        const date = new Date(appointment.appointment_date);
        const formattedDate = date.toISOString().slice(0, 16);
        document.getElementById('appointmentDate').value = formattedDate;
        
        document.getElementById('duration').value = appointment.duration;
        document.getElementById('status').value = appointment.status;
        document.getElementById('reason').value = appointment.reason || '';
        document.getElementById('notes').value = appointment.notes || '';
    } else {
        title.innerHTML = '<i class="fas fa-calendar-plus"></i> New Appointment';
        document.getElementById('appointmentId').value = '';
        document.getElementById('status').value = 'scheduled';
    }
    
    modal.classList.add('active');
}

function closeAppointmentModal() {
    const modal = document.getElementById('appointmentModal');
    modal.classList.remove('active');
}

async function handleAppointmentSubmit(e) {
    e.preventDefault();
    
    const form = e.target;
    if (!validateForm(form)) {
        showNotification('Please fill in all required fields', 'error');
        return;
    }
    
    const formData = getFormData(form);
    const appointmentId = document.getElementById('appointmentId').value;
    
    try {
        let response;
        if (appointmentId) {
            formData.appointment_id = appointmentId;
            response = await api.put(API_CONFIG.ENDPOINTS.APPOINTMENTS, formData);
        } else {
            response = await api.post(API_CONFIG.ENDPOINTS.APPOINTMENTS, formData);
        }
        
        if (response && response.success) {
            showNotification(response.message, 'success');
            closeAppointmentModal();
            loadAppointments();
        } else {
            showNotification(response.message || 'Operation failed', 'error');
        }
    } catch (error) {
        console.error('Error saving appointment:', error);
    }
}

async function editAppointment(appointmentId) {
    try {
        const response = await api.get(API_CONFIG.ENDPOINTS.APPOINTMENTS, { id: appointmentId });
        
        if (response && response.success) {
            openAppointmentModal(response.data);
        }
    } catch (error) {
        console.error('Error loading appointment:', error);
    }
}

async function deleteAppointment(appointmentId) {
    if (!confirmAction('Are you sure you want to delete this appointment?')) {
        return;
    }
    
    try {
        const response = await api.delete(API_CONFIG.ENDPOINTS.APPOINTMENTS, { id: appointmentId });
        
        if (response && response.success) {
            showNotification(response.message, 'success');
            loadAppointments();
        } else {
            showNotification(response.message || 'Delete failed', 'error');
        }
    } catch (error) {
        console.error('Error deleting appointment:', error);
    }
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
