document.addEventListener('DOMContentLoaded', function() {
    const viewAppointmentsBtn = document.getElementById('view-appointments');
    const manageAvailabilityBtn = document.getElementById('manage-availability');
    const appointmentsSection = document.getElementById('appointments-section');
    const availabilitySection = document.getElementById('availability-section');
    
    // Sample appointments data - in a real app this would come from an API
    const appointments = [
        {
            id: 1,
            patientName: 'Jean Dupont',
            date: '2023-06-15',
            time: '14:30',
            phone: '0612345678',
            status: 'Confirmé'
        },
        {
            id: 2,
            patientName: 'Marie Martin',
            date: '2023-06-16',
            time: '10:00',
            phone: '0698765432',
            status: 'Confirmé'
        }
    ];
    
    // Sample time slots - in a real app this would come from an API
    const timeSlots = [
        '09:00', '09:30', '10:00', '10:30', '11:00', '11:30',
        '14:00', '14:30', '15:00', '15:30', '16:00', '16:30'
    ];
    
    // Toggle between views
    viewAppointmentsBtn.addEventListener('click', function() {
        appointmentsSection.classList.remove('hidden');
        availabilitySection.classList.add('hidden');
        loadAppointmentsTable();
    });
    
    manageAvailabilityBtn.addEventListener('click', function() {
        availabilitySection.classList.remove('hidden');
        appointmentsSection.classList.add('hidden');
        loadTimeSlots();
    });
    
    // Load appointments table
    function loadAppointmentsTable() {
        const tbody = document.querySelector('#appointments-table tbody');
        tbody.innerHTML = '';
        
        appointments.forEach(appointment => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${appointment.patientName}</td>
                <td>${appointment.date}</td>
                <td>${appointment.time}</td>
                <td>${appointment.phone}</td>
                <td>${appointment.status}</td>
                <td>
                    <button class="btn" data-id="${appointment.id}">Modifier</button>
                </td>
            `;
            tbody.appendChild(row);
        });
    }
    
    // Load time slots for availability management
    function loadTimeSlots() {
        const timeSlotsContainer = document.querySelector('.time-slots');
        timeSlotsContainer.innerHTML = '';
        
        timeSlots.forEach(slot => {
            const slotDiv = document.createElement('div');
            slotDiv.className = 'time-slot';
            slotDiv.innerHTML = `
                <input type="checkbox" id="slot-${slot}" name="slots" value="${slot}" checked>
                <label for="slot-${slot}">${slot}</label>
            `;
            timeSlotsContainer.appendChild(slotDiv);
        });
    }
    
    // Form submission for availability
    const availabilityForm = document.getElementById('availability-form');
    availabilityForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        const date = document.getElementById('available-date').value;
        const selectedSlots = Array.from(document.querySelectorAll('input[name="slots"]:checked'))
                                  .map(slot => slot.value);
        
        // In a real app, this would call an API to save the doctor's availability
        console.log('Disponibilités enregistrées pour le', date, ':', selectedSlots);
        alert('Disponibilités enregistrées avec succès!');
    });
    
    // Show appointments by default
    loadAppointmentsTable();
    appointmentsSection.classList.remove('hidden');
});