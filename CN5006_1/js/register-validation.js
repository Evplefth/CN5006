// Simple form validation for register page
document.addEventListener('DOMContentLoaded', function() {
    
    const form = document.querySelector('form');
    const usernameInput = document.getElementById('username');
    const nameInput = document.getElementById('name');
    const lastnameInput = document.getElementById('lastname');
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    
    // Form submission validation
    form.addEventListener('submit', function(e) {
        let isValid = true;
        let errorMessage = '';
        
        // Check username (minimum 3 characters)
        if (usernameInput.value.trim().length < 3) {
            errorMessage += 'Username must be at least 3 characters.\n';
            isValid = false;
        }
        
        // Check name (minimum 3 characters)
        if (nameInput.value.trim().length < 3) {
            errorMessage += 'First name must be at least 3 characters.\n';
            isValid = false;
        }
        
        // Check lastname (minimum 3 characters)
        if (lastnameInput.value.trim().length < 3) {
            errorMessage += 'Last name must be at least 3 characters.\n';
            isValid = false;
        }
        
        // Check email format
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(emailInput.value)) {
            errorMessage += 'Please enter a valid email address.\n';
            isValid = false;
        }
        
        // Check password (minimum 4 characters)
        if (passwordInput.value.length < 4) {
            errorMessage += 'Password must be at least 4 characters.\n';
            isValid = false;
        }
        
        // If form is invalid, show alert and prevent submission
        if (!isValid) {
            alert(errorMessage);
            e.preventDefault();
        }
    });
    
});