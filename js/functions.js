

//index gombok
    function navigateTo(url) {
    window.location.href = url;
}

let birth_date = document.getElementById('birth_date').value;
//registration-page-modification last_name_mod
document.getElementById('last_name_mod').addEventListener('change', function() {
    const lastNameInput = document.getElementById('last_name');
    const pencilIcon = this.nextElementSibling.querySelector('i');

    // Enable or disable the input field
    lastNameInput.disabled = !this.checked;

    // Change the icon color based on the checkbox state
    if (this.checked) {
        pencilIcon.style.color = '#007bff';
    } else {
        pencilIcon.style.color = 'white';
        lastNameInput.value="";
    }
});

//registration-page-modification first_name_mod
document.getElementById('first_name_mod').addEventListener('change', function() {
    const lastNameInput = document.getElementById('first_name');
    const pencilIcon = this.nextElementSibling.querySelector('i');

    // Enable or disable the input field
    lastNameInput.disabled = !this.checked;

    // Change the icon color based on the checkbox state
    if (this.checked) {
        pencilIcon.style.color = '#007bff';
    } else {
        pencilIcon.style.color = 'white';
        lastNameInput.value = "";
    }
});


//registration-page-modification old_password_mod
document.getElementById('old_password_mod').addEventListener('change', function() {
    const lastNameInput = document.getElementById('password');
    const pencilIcon = this.nextElementSibling.querySelector('i');

    // Enable or disable the input field
    lastNameInput.disabled = !this.checked;

    // Change the icon color based on the checkbox state
    if (this.checked) {
        pencilIcon.style.color = '#007bff';
    } else {
        pencilIcon.style.color = 'white';
        lastNameInput.value = "";
    }
});


// New Password
function toggleNewPasswordFields() {
    const checkbox = document.getElementById('old_password_mod');
    const newPasswordFields = document.getElementById('new-password-fields');

    // Show or hide the new password fields based on checkbox status
    if (checkbox.checked) {
        newPasswordFields.classList.remove('d-none');
    } else {
        newPasswordFields.classList.add('d-none');
        document.getElementById('password').value="";
        document.getElementById('new_password').value="";
        document.getElementById('confirm_new_password').value="";
        document.getElementById('strengthDisp').textContent="";
    }
}



//registration-page-modification phone_number_mod
document.getElementById('phone_number_mod').addEventListener('change', function() {
    const lastNameInput = document.getElementById('phone_number');
    const pencilIcon = this.nextElementSibling.querySelector('i');

    // Enable or disable the input field
    lastNameInput.disabled = !this.checked;

    // Change the icon color based on the checkbox state
    if (this.checked) {
        pencilIcon.style.color = '#007bff';
    } else {
        pencilIcon.style.color = 'white';
        lastNameInput.value="";
    }
});

//registration-page-modification birth_date_mod
document.getElementById('birth_date_mod').addEventListener('change', function() {
    const lastNameInput = document.getElementById('birth_date');
    const pencilIcon = this.nextElementSibling.querySelector('i');

    // Enable or disable the input field
    lastNameInput.disabled = !this.checked;

    // Change the icon color based on the checkbox state
    if (this.checked) {
        pencilIcon.style.color = '#007bff';
    } else {
        pencilIcon.style.color = 'white';
        lastNameInput.value=birth_date;
    }
});
document.addEventListener('DOMContentLoaded', () => {
    const strengthDisp = document.getElementById('strengthDisp');
    const newPasswordField = document.getElementById('new_password');
    const confirmPasswordField = document.getElementById('confirm_new_password');

    // Password strength checker
    let strongPassword = new RegExp('(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9])(?=.{8,})');
    let mediumPassword = new RegExp('((?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9])(?=.{6,}))|((?=.*[a-z])(?=.*[A-Z])(?=.*[^A-Za-z0-9])(?=.{8,}))');

    const strengthChecker = (enteredPassword, strengthBadge) => {
        if (strongPassword.test(enteredPassword)) {
            strengthBadge.style.backgroundColor = "green";
            strengthBadge.textContent = 'Erős';
        } else if (mediumPassword.test(enteredPassword)) {
            strengthBadge.style.backgroundColor = 'orange';
            strengthBadge.textContent = 'Közepes';
        } else {
            strengthBadge.style.backgroundColor = 'red';
            strengthBadge.textContent = 'Gyenge';
        }
    };

    // Check password strength on input
    newPasswordField.addEventListener('input', () => {
        strengthChecker(newPasswordField.value, strengthDisp);
    });

    // Check new password confirmation
    const checkPasswordMatch = () => {
        if (newPasswordField.value !== confirmPasswordField.value) {
            confirmPasswordField.setCustomValidity('Jelszavak nem egyeznek!');
        } else {
            confirmPasswordField.setCustomValidity('');
        }
    };

    newPasswordField.addEventListener('input', checkPasswordMatch);
    confirmPasswordField.addEventListener('input', checkPasswordMatch);

    // Form validation
    const validateField = (value, maxLength, restrictedChars) => {
        if (value.length === 0) {
            return 'A mező nem lehet üres!';
        }
        if (value.length > maxLength) {
            return `A mező nem lehet több mint ${maxLength} karakter!`;
        }
        if (restrictedChars.test(value)) {
            return 'A mező tartalmazhat érvénytelen karaktereket! ( !@#$%^&*(),.?":{}|<> )';
        }
        return '';
    };

    const validateDate = (value) => {
        const today = new Date().toISOString().split('T')[0];
        if (value > today) {
            return 'A születésnap nem lehet a jövőben!';
        }
        return '';
    };
    // Form validation
    document.getElementById('customer-form').addEventListener('submit', (e) => {

        const restrictedChars = /[!@#$%^&*(),.?":{}|<>]/g; // Example restricted characters

        let errorMessage = '';


        if (document.getElementById('first_name_mod').checked) {
            const firstName = document.getElementById('first_name').value;
            errorMessage = validateField(firstName, 40, restrictedChars);
            if (errorMessage) {
                alert(`Keresztnév: ${errorMessage}`);
                e.preventDefault();
                return;
            }
        }

        if (document.getElementById('last_name_mod').checked) {
            const lastName = document.getElementById('last_name').value;
            errorMessage = validateField(lastName, 40, restrictedChars);
            if (errorMessage) {
                alert(`Vezetéknév: ${errorMessage}`);
                e.preventDefault();
                return;
            }
        }

        if (document.getElementById('phone_number_mod').checked) {
            const phoneNumber = document.getElementById('phone_number').value;
            errorMessage = validateField(phoneNumber, 14, restrictedChars);
            if (errorMessage) {
                alert(`Telefonszám: ${errorMessage}`);
                e.preventDefault();
                return;
            }
        }
        if (document.getElementById('old_password_mod').checked) {
            const passwordField = document.getElementById('password').value;
            errorMessage = validateField(passwordField, 255, ' ');
            if (errorMessage) {
                alert(`Régi jelszó: ${errorMessage}`);
                e.preventDefault();
                return;
            }
        }


        if (document.getElementById('birth_date_mod').checked) {
            const birthDate = document.getElementById('birth_date').value;
            errorMessage = validateDate(birthDate);
            if (errorMessage) {
                alert(`Születésnap: ${errorMessage}`);
                e.preventDefault();
                return;
            }
        }

    });

    // Toggle new password fields based on checkbox
    document.getElementById('old_password_mod').addEventListener('change', (e) => {
        document.getElementById('new-password-fields').classList.toggle('d-none', !e.target.checked);
    });
});
