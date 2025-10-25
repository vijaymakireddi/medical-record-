// Medical Records Page Functionality

document.addEventListener('DOMContentLoaded', () => {
    loadRecords();
    loadPatientsList();
    loadDoctorsList();
    initializeEventListeners();
});

function initializeEventListeners() {
    // Add record button
    document.getElementById('addRecordBtn').addEventListener('click', () => {
        openRecordModal();
    });
    
    // Close modal buttons
    document.getElementById('closeModal').addEventListener('click', closeRecordModal);
    document.getElementById('cancelBtn').addEventListener('click', closeRecordModal);
    
    // Record form submission
    document.getElementById('recordForm').addEventListener('submit', handleRecordSubmit);
    
    // Click outside modal to close
    document.getElementById('recordModal').addEventListener('click', (e) => {
        if (e.target.id === 'recordModal') {
            closeRecordModal();
        }
    });
}

async function loadRecords() {
    try {
        const response = await api.get(API_CONFIG.ENDPOINTS.RECORDS, { limit: 50 });
        
        if (response && response.success) {
            displayRecords(response.data);
        }
    } catch (error) {
        console.error('Error loading records:', error);
    }
}

function displayRecords(records) {
    const tbody = document.querySelector('#recordsTable tbody');
    tbody.innerHTML = '';
    
    if (records.length === 0) {
        tbody.innerHTML = '<tr><td colspan="7" style="text-align: center;">No medical records found</td></tr>';
        return;
    }
    
    records.forEach(record => {
        const row = document.createElement('tr');
        row.innerHTML = `
            <td>${record.record_id}</td>
            <td>${record.patient_name}</td>
            <td>${record.doctor_name}</td>
            <td>${formatDateTime(record.visit_date)}</td>
            <td>${truncateText(record.diagnosis, 50)}</td>
            <td>${record.follow_up_date ? formatDate(record.follow_up_date) : 'N/A'}</td>
            <td>
                <button class="action-btn" onclick="viewRecord(${record.record_id})" title="View">
                    <i class="fas fa-eye"></i>
                </button>
                <button class="action-btn edit" onclick="editRecord(${record.record_id})" title="Edit">
                    <i class="fas fa-edit"></i>
                </button>
                <button class="action-btn delete" onclick="deleteRecord(${record.record_id})" title="Delete">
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
    const select = document.getElementById('doctorSelect');
    select.innerHTML = `
        <option value="">Select Doctor</option>
        <option value="2">Dr. John Smith</option>
    `;
}

function openRecordModal(record = null) {
    const modal = document.getElementById('recordModal');
    const form = document.getElementById('recordForm');
    const title = document.getElementById('modalTitle');
    
    form.reset();
    
    if (record) {
        title.innerHTML = '<i class="fas fa-file-medical-alt"></i> Edit Medical Record';
        document.getElementById('recordId').value = record.record_id;
        document.getElementById('patientSelect').value = record.patient_id;
        document.getElementById('doctorSelect').value = record.doctor_id;
        
        // Format datetime for input
        const date = new Date(record.visit_date);
        const formattedDate = date.toISOString().slice(0, 16);
        document.getElementById('visitDate').value = formattedDate;
        
        document.getElementById('symptoms').value = record.symptoms || '';
        document.getElementById('diagnosis').value = record.diagnosis || '';
        document.getElementById('treatment').value = record.treatment || '';
        document.getElementById('prescriptions').value = record.prescriptions || '';
        document.getElementById('notes').value = record.notes || '';
        document.getElementById('followUpDate').value = record.follow_up_date || '';
    } else {
        title.innerHTML = '<i class="fas fa-file-medical"></i> New Medical Record';
        document.getElementById('recordId').value = '';
        
        // Set current datetime
        const now = new Date();
        const formattedDate = now.toISOString().slice(0, 16);
        document.getElementById('visitDate').value = formattedDate;
    }
    
    modal.classList.add('active');
}

function closeRecordModal() {
    const modal = document.getElementById('recordModal');
    modal.classList.remove('active');
}

async function handleRecordSubmit(e) {
    e.preventDefault();
    
    const form = e.target;
    if (!validateForm(form)) {
        showNotification('Please fill in all required fields', 'error');
        return;
    }
    
    const formData = getFormData(form);
    const recordId = document.getElementById('recordId').value;
    
    try {
        let response;
        if (recordId) {
            formData.record_id = recordId;
            response = await api.put(API_CONFIG.ENDPOINTS.RECORDS, formData);
        } else {
            response = await api.post(API_CONFIG.ENDPOINTS.RECORDS, formData);
        }
        
        if (response && response.success) {
            showNotification(response.message, 'success');
            closeRecordModal();
            loadRecords();
        } else {
            showNotification(response.message || 'Operation failed', 'error');
        }
    } catch (error) {
        console.error('Error saving record:', error);
    }
}

async function viewRecord(recordId) {
    try {
        const response = await api.get(API_CONFIG.ENDPOINTS.RECORDS, { id: recordId });
        
        if (response && response.success) {
            const record = response.data;
            alert(`
Medical Record Details:

Patient: ${record.patient_name}
Doctor: ${record.doctor_name}
Visit Date: ${formatDateTime(record.visit_date)}

Symptoms: ${record.symptoms || 'N/A'}

Diagnosis: ${record.diagnosis}

Treatment: ${record.treatment || 'N/A'}

Prescriptions: ${record.prescriptions || 'N/A'}

Notes: ${record.notes || 'N/A'}

Follow-up Date: ${record.follow_up_date ? formatDate(record.follow_up_date) : 'N/A'}
            `);
        }
    } catch (error) {
        console.error('Error viewing record:', error);
    }
}

async function editRecord(recordId) {
    try {
        const response = await api.get(API_CONFIG.ENDPOINTS.RECORDS, { id: recordId });
        
        if (response && response.success) {
            openRecordModal(response.data);
        }
    } catch (error) {
        console.error('Error loading record:', error);
    }
}

async function deleteRecord(recordId) {
    if (!confirmAction('Are you sure you want to delete this medical record? This action cannot be undone.')) {
        return;
    }
    
    try {
        const response = await api.delete(API_CONFIG.ENDPOINTS.RECORDS, { id: recordId });
        
        if (response && response.success) {
            showNotification(response.message, 'success');
            loadRecords();
        } else {
            showNotification(response.message || 'Delete failed', 'error');
        }
    } catch (error) {
        console.error('Error deleting record:', error);
    }
}

function truncateText(text, maxLength) {
    if (!text) return 'N/A';
    if (text.length <= maxLength) return text;
    return text.substring(0, maxLength) + '...';
}
