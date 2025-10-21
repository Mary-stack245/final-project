// app.js
document.addEventListener('DOMContentLoaded', () => {
    const seats = document.querySelectorAll('.seat');
    const selectedCount = document.getElementById('selected-count');
    const reserveBtn = document.getElementById('reserve-btn');
    let selectedSeats = [];

    seats.forEach(seat => {
        if (!seat.classList.contains('taken')) {
            seat.addEventListener('click', () => {
                const seatId = seat.dataset.seatId;
                if (seat.classList.contains('selected')) {
                    seat.classList.remove('selected');
                    selectedSeats = selectedSeats.filter(id => id != seatId);
                } else {
                    seat.classList.add('selected');
                    selectedSeats.push(seatId);
                }
                selectedCount.textContent = selectedSeats.length;
            });
        }
    });

    reserveBtn.addEventListener('click', () => {
        if (selectedSeats.length === 0) {
            alert('Please select at least one seat.');
            return;
        }

        fetch(window.location.href, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'seat_ids[]=' + selectedSeats.join('&seat_ids[]=')
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                location.reload();
            } else {
                alert(data.message);
            }
        })
        .catch(err => alert('Error: ' + err));
    });
});
