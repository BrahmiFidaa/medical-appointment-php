// Set minimum date for date inputs to today
document.addEventListener('DOMContentLoaded', function() {
    const today = new Date().toISOString().split('T')[0];
    const dateInputs = document.querySelectorAll('input[type="date"]');
    
    dateInputs.forEach(input => {
        input.min = today;
    });
    
    // Add event listeners to cancel buttons
    document.querySelectorAll('.cancel-btn').forEach(button => {
        button.addEventListener('click', function() {
            if (confirm('Êtes-vous sûr de vouloir annuler ce rendez-vous?')) {
                const appointmentId = this.getAttribute('data-id');
                cancelAppointment(appointmentId);
            }
        });
    });
});

function cancelAppointment(id) {
    fetch(`api/cancel_appointment.php?id=${id}`, {
        method: 'POST'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Rendez-vous annulé avec succès');
            window.location.reload();
        } else {
            alert('Erreur: ' + (data.message || 'Échec de l\'annulation'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Une erreur est survenue');
    });
}