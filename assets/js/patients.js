// Patients Page Functionality

let currentPage = 1;
let currentSearch = '';

document.addEventListener('DOMContentLoaded', () => {
    loadPatients();
    initializeEventListeners();
});

function initializeEventListeners() {
    // Add patient button
    document.getElementById('addPatientBtn').addEventListener('click', () => {
        openPatientModal();
    });
    
    // Close modal buttons
    document.getElementById('closeModal').addEventListener('click', closePatientModal);
    document.getElementById('cancelBtn').addEventListener('click', closePatientModal);
    
    // Search functionality
    const searchInput = document.getElementById('searchPatients');
    searchInput.addEventListener('input', debounce((e) => {
        currentSearch = e.target.value;
        currentPage = 1;
        loadPatients();
    }, 500));
    
    // Patient form submission
    document.getElementById('patientForm').addEventListener('submit', handlePatientSubmit);
    
    // Click outside modal to close
    document.getElementById('patientModal').addEventListener('click', (e) => {
        if (e.target.id === 'patientModal') {
            closePatientModal();
        }
    });
}

async function loadPatients() {
    try {
        const response = await api.get(API_CONFIG.ENDPOINTS.PATIENTS, {
            page: currentPage,
            limit: 10,
            search: currentSearch
        });
        
        if (response && response.success) {
            displayPatients(response.data);
            displayPagination(response.pagination);
        }
    } catch (error) {
        console.error('Error loading patients:', error);
    }
}

function displayPatients(patients) {
    const tbody = document.querySelector('#patientsTable tbody');
    tbody.innerHTML = '';
    
    if (patients.length === 0) {
        tbody.innerHTML = '<tr><td colspan="8" style="text-align: center;">No patients found</td></tr>';
        return;
    }
    
    patients.forEach(patient => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${patient.patient_id}</td>
            <td>${patient.first_name} ${patient.last_name}</td>
            <td>${formatDate(patient.date_of_birth)}</td>
            <td>${patient.gender}</td>
            <td><span class="badge badge-info">${patient.blood_type || 'N/A'}</span></td>
            <td>${patient.phone || 'N/A'}</td>
            <td>${patient.email || 'N/A'}</td>
            <td>
                <button class="action-btn edit" onclick="editPatient(${patient.patient_id})" title="Edit">
                    <i class="fas fa-edit"></i>
                </button>
                <button class="action-btn delete" onclick="deletePatient(${patient.patient_id})" title="Delete">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        `;
        tbody.appendChild(row);
    });
}

function displayPagination(pagination) {
    const container = document.getElementById('pagination');
    container.innerHTML = '';
    
    if (pagination.pages <= 1) return;
    
    for (let i = 1; i <= pagination.pages; i++) {
        const btn = document.createElement('button');
        btn.className = 'page-btn' + (i === currentPage ? ' active' : '');
        btn.textContent = i;
        btn.addEventListener('click', () => {
            currentPage = i;
            loadPatients();
        });
        container.appendChild(btn);
    }
}

function openPatientModal(patient = null) {
    const modal = document.getElementById('patientModal');
    const form = document.getElementById('patientForm');
    const title = document.getElementById('modalTitle');
    
    form.reset();
    
    if (patient) {
        title.innerHTML = '<i class="fas fa-user-edit"></i> Edit Patient';
        document.getElementById('patientId').value = patient.patient_id;
        document.getElementById('firstName').value = patient.first_name;
        document.getElementById('lastName').value = patient.last_name;
        document.getElementById('dateOfBirth').value = patient.date_of_birth;
        document.getElementById('gender').value = patient.gender;
        document.getElementById('bloodType').value = patient.blood_type || '';
        document.getElementById('phone').value = patient.phone || '';
        document.getElementById('email').value = patient.email || '';
        document.getElementById('address').value = patient.address || '';
        document.getElementById('emergencyContactName').value = patient.emergency_contact_name || '';
        document.getElementById('emergencyContactPhone').value = patient.emergency_contact_phone || '';
    } else {
        title.innerHTML = '<i class="fas fa-user-plus"></i> Add New Patient';
        document.getElementById('patientId').value = '';
    }
    
    modal.classList.add('active');
}

function closePatientModal() {
    const modal = document.getElementById('patientModal');
    modal.classList.remove('active');
}

async function handlePatientSubmit(e) {
    e.preventDefault();
    
    const form = e.target;
    if (!validateForm(form)) {
        showNotification('Please fill in all required fields', 'error');
        return;
    }
    
    const formData = getFormData(form);
    const patientId = document.getElementById('patientId').value;
    
    try {
        let response;
        if (patientId) {
            formData.patient_id = patientId;
            response = await api.put(API_CONFIG.ENDPOINTS.PATIENTS, formData);
        } else {
            response = await api.post(API_CONFIG.ENDPOINTS.PATIENTS, formData);
        }
        
        if (response && response.success) {
            showNotification(response.message, 'success');
            closePatientModal();
            loadPatients();
        } else {
            showNotification(response.message || 'Operation failed', 'error');
        }
    } catch (error) {
        console.error('Error saving patient:', error);
    }
}

async function editPatient(patientId) {
    try {
        const response = await api.get(API_CONFIG.ENDPOINTS.PATIENTS, { id: patientId });
        
        if (response && response.success) {
            openPatientModal(response.data);
        }
    } catch (error) {
        console.error('Error loading patient:', error);
    }
}

async function deletePatient(patientId) {
    if (!confirmAction('Are you sure you want to delete this patient? This action cannot be undone.')) {
        return;
    }
    
    try {
        const response = await api.delete(API_CONFIG.ENDPOINTS.PATIENTS, { id: patientId });
        
        if (response && response.success) {
            showNotification(response.message, 'success');
            loadPatients();
        } else {
            showNotification(response.message || 'Delete failed', 'error');
        }
    } catch (error) {
        console.error('Error deleting patient:', error);
    }
}

// Debounce helper function
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}
