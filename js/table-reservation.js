let date, time, duration, smokingPreference;
document.getElementById('customer-form').addEventListener('submit', function(event) {
    event.preventDefault(); // Prevent form submission



     date = document.getElementById('date').value;
     time = document.getElementById('time-select').value;
     duration = document.getElementById('duration-select').value;
     smokingPreference = document.getElementById('smoking-preference-select').value;

    if (!date || !time || !duration || !smokingPreference) {
        alert('Minden mezőt ki kell tölteni!'); // Alert if any field is empty
        return;
    }

    const now = new Date();
    const today = new Date(now.toDateString());
    const selectedDate = new Date(date);
    const selectedDateTime = new Date(`${date}T${time}`);

    // Check if selectedDate is valid
    if (isNaN(selectedDate.getTime())) {
        alert('Érvénytelen dátumformátum.');
        return;
    }

    // Check if the selected date is in the past
    if (selectedDate < today) {
        alert('A kiválasztott dátum a múltban van.');
        return;
    }

    // If the date is today, check the time
    if (selectedDate.toDateString() === today.toDateString() && selectedDateTime < now) {
        alert('A kiválasztott időpont a múltban van.');
        return;
    }

    const maxEndOfDay = new Date(selectedDate.setHours(24, 0, 0, 0)); // Midnight of the same day
    const maxDuration = (maxEndOfDay - selectedDateTime) / (60 * 60 * 1000); // Duration in hours

    // Check if the selected duration exceeds the maximum allowed
    if (duration > maxDuration) {
        alert('Az időtartam nem haladhatja meg a zárást.');
        return;
    }



    const requestData = {
        date: date,
        time: time,
        duration: duration,
        smokingPreference: smokingPreference
    };

    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'reservation-handler.php', true);
    xhr.setRequestHeader('Content-Type', 'application/json'); // Sending data as JSON

    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4) {
            if (xhr.status === 200) {
                try {
                    const response = JSON.parse(xhr.responseText);
                    console.log("Available Tables:", response);
                    if (response.error) {
                        alert('Hiba: ' + response.error);
                    } else if (response.message) {  // Handle no available tables case
                        alert(response.message);
                    } else {
                        // Display available tables
                        updateAvailableTables(response.availableTables);
                        document.getElementById('section2').scrollIntoView({ behavior: 'smooth' });
                    }
                } catch (e) {
                    console.error('JSON parsing error:', e);
                }
            } else {
                console.error('Request failed with status:', xhr.status);
            }
        }
    };

    xhr.send(JSON.stringify(requestData)); // Send JSON-encoded data
});


function updateAvailableTables(tables) {
    const container = document.getElementById('available-tables-container');
    const submitButton = document.getElementById('submit-button');
    container.innerHTML = ''; // Clear previous content

    if (tables.length === 0) {
        container.innerHTML = '<p>No available tables for the selected criteria.</p>';
        return;
    }

    tables.forEach((table, index) => {
        // Create a wrapper div for each table
        const tableDiv = document.createElement('div');
        tableDiv.className = 'col-sm-7 col-lg-3 mb-4 mx-4';

        // Create the inner content
        tableDiv.innerHTML = `
            <div class="mb-2 overflow-hidden position-relative">
                <input type="checkbox" id="table${table.table_id}" name="selected_tables[]" value="${table.table_id}" class="hidden-checkbox">
                <label class="card-label" for="table${table.table_id}">
                    <div class="card">
                        <img src="images/prob_tab.png" class="card-img-top w-75 mt-4" alt="table-${table.table_id}">
                        <div class="card-body">
                            <h5 class="card-title">Asztal | ${table.table_id}</h5>
                            <p class="card-text">Férőhely: ${table.seating} fő</p>
                            <p class="card-text">${table.description}</p>
                        </div>
                    </div>
                </label>
            </div>
        `;

        // Append the new content to the container
        container.appendChild(tableDiv);
    });
    submitButton.style.display = 'block'; // Show submit button
}

document.getElementById('tables-form').addEventListener('submit', function(event) {
    event.preventDefault(); // Prevent form submission
    document.getElementById('submit-button').style.display = 'none';
    // Gather selected table IDs
    const selectedTables = Array.from(document.querySelectorAll('input[name="selected_tables[]"]:checked'))
        .map(input => input.value);

    if (selectedTables.length === 0) {
        alert('Kérjük, válasszon legalább egy táblázatot.');
        return;
    }

    const requestData = {
        date: date,
        time: time,
        duration: duration,
        smokingPreference: smokingPreference,
        selectedTables: selectedTables,
    };

    const xhr = new XMLHttpRequest();
    xhr.open('POST', 'reservation-process.php', true);
    xhr.setRequestHeader('Content-Type', 'application/json');

    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4 && xhr.status === 200) {
            try {
                const response = JSON.parse(xhr.responseText);
                if (response.error) {
                    alert('Hiba: ' + response.error);
                } else {
                    alert('Sikeres foglalás!');
                    clearFormInputs();
                    clearAvailableTables();
                }
            } catch (e) {
                console.error('JSON parsing error:', e);
            }
        }
    };

    xhr.send(JSON.stringify(requestData));
});
// Function to clear input fields in the customer form
function clearFormInputs() {
    document.getElementById('customer-form').reset();
    date = time = duration = smokingPreference = null; // Reset global variables
}

// Function to clear selected tables
function clearAvailableTables() {
    const container = document.getElementById('available-tables-container');
    container.innerHTML = ''; // Clear the available tables
    document.getElementById('submit-button').style.display = 'none'; // Hide submit button
}

document.getElementById('date').addEventListener('change', clearAvailableTables);
document.getElementById('time-select').addEventListener('change', clearAvailableTables);
document.getElementById('duration-select').addEventListener('change', clearAvailableTables);
document.getElementById('smoking-preference-select').addEventListener('change', clearAvailableTables);
