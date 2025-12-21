document.addEventListener('DOMContentLoaded', function() {
    const specialtySelect = document.getElementById('specialty');
    const doctorSelect = document.getElementById('id_medecin');
    const dateInput = document.getElementById('date_rdv');
    const timeSelect = document.getElementById('heure');
    const form = document.getElementById('appointment-form');
    
    // When specialty changes, fetch doctors for that specialty
    specialtySelect.addEventListener('change', function() {
        const specialty = this.value;
        doctorSelect.innerHTML = '<option value="">-- Sélectionnez un médecin --</option>';
        
        if (specialty) {
            fetch(`api/get_doctors.php?specialty=${encodeURIComponent(specialty)}`)
                .then(response => response.json())
                .then(doctors => {
                    doctorSelect.disabled = false;
                    doctors.forEach(doctor => {
                        const option = document.createElement('option');
                        option.value = doctor.id_medecin;
                        option.textContent = doctor.nom;
                        doctorSelect.appendChild(option);
                    });
                })
                .catch(error => console.error('Error:', error));
        } else {
            doctorSelect.disabled = true;
        }
    });
    
    // When date changes, fetch available times
    dateInput.addEventListener('change', function() {
        if (this.value && doctorSelect.value) {
            fetch(`api/get_available_times.php?doctor=${doctorSelect.value}&date=${this.value}`)
                .then(response => response.json())
                .then(times => {
                    timeSelect.innerHTML = '<option value="">-- Sélectionnez une heure --</option>';
                    timeSelect.disabled = false;
                    
                    times.forEach(time => {
                        const option = document.createElement('option');
                        option.value = time;
                        option.textContent = time;
                        timeSelect.appendChild(option);
                    });
                })
                .catch(error => console.error('Error:', error));
        } else {
            timeSelect.disabled = true;
        }
    });
});