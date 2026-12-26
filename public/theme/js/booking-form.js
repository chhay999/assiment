/**
 * Shows availability and the total price while the customer fills in the
 * booking form. The server repeats every check when the form is submitted.
 */
(function () {
    'use strict';

    const form = document.getElementById('booking-form');
    const message = document.getElementById('availability');
    const checkIn = form.elements.check_in_date;
    const checkOut = form.elements.check_out_date;
    const guests = form.elements.guests;
    let pendingRequest = null;

    function show(type, text) {
        message.className = 'alert alert-' + type + ' mb-0';
        message.textContent = text;
    }

    function keepCheckOutAfterCheckIn() {
        if (!checkIn.value) {
            return;
        }

        const nextDay = new Date(checkIn.value + 'T00:00:00Z');
        nextDay.setUTCDate(nextDay.getUTCDate() + 1);
        checkOut.min = nextDay.toISOString().slice(0, 10);

        if (checkOut.value && checkOut.value < checkOut.min) {
            checkOut.value = checkOut.min;
        }
    }

    async function checkAvailability() {
        if (pendingRequest) {
            pendingRequest.abort();
        }

        if (!checkIn.value || !checkOut.value || !guests.value) {
            show('info', 'Choose your dates to see availability and the total price.');
            return;
        }

        const request = new AbortController();
        pendingRequest = request;
        const query = new URLSearchParams({
            check_in_date: checkIn.value,
            check_out_date: checkOut.value,
            guests: guests.value,
        });

        try {
            const response = await fetch(form.dataset.availabilityUrl + '?' + query, {
                headers: { Accept: 'application/json' },
                signal: request.signal,
            });
            const result = await response.json();

            if (response.status === 422) {
                show('danger', Object.values(result.errors).flat().join(' '));
            } else if (!response.ok) {
                throw new Error('Unexpected status ' + response.status);
            } else if (result.available) {
                show('success', 'Available. ' + result.nights + ' night(s), total $' + result.total_price + '.');
            } else {
                show('danger', 'This room is already booked for some of these dates. Please choose other dates.');
            }
        } catch (error) {
            if (error.name !== 'AbortError') {
                show('warning', 'Availability could not be checked right now. It will be checked when you send the request.');
            }
        }
    }

    form.addEventListener('change', function () {
        keepCheckOutAfterCheckIn();
        checkAvailability();
    });

    keepCheckOutAfterCheckIn();
    checkAvailability();
})();
