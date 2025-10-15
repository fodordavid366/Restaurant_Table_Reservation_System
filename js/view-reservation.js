document.addEventListener('DOMContentLoaded', function() {
    // Attach event listeners to cancel buttons
    document.querySelectorAll('.cancel-button').forEach(function(button) {
        button.addEventListener('click', function() {
            const reservationId = this.getAttribute('data-reservation-id');
            if (confirm('Biztosan törölni szeretné ezt a foglalást?')) {
                cancelReservation(reservationId);
            }
        });
    });
});

function cancelReservation(reservationId) {
    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'cancel-reservation.php', true);
    xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4 && xhr.status === 200) {
            alert(xhr.responseText);
            location.reload(); // Reload the page after canceling the reservation
        }
    };
    xhr.send('reservation_id=' + encodeURIComponent(reservationId));
}