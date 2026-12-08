document.addEventListener("DOMContentLoaded", () => {
    const loginForm = document.getElementById("loginForm");
    const usernameField = document.getElementById("username");
    const passwordField = document.getElementById("password");
    const errorMessage = document.getElementById("errorMessage");

    loginForm.addEventListener("submit", function(event) {
        event.preventDefault();

        const username = usernameField.value.trim();
        const password = passwordField.value.trim();

        if (!username || !password) {
            showError("Please fill in both fields.");
            return;
        }

        if (!validateUsername(username)) {
            showError("Invalid username format.");
            return;
        }

        if (!validatePassword(password)) {
            showError("Password must be at least 6 characters.");
            return;
        }

        errorMessage.style.display = "none";
        alert("Login successful!");
        loginForm.reset();
    });

    function showError(message) {
        errorMessage.textContent = message;
        errorMessage.style.display = "block";
    }

    function validateUsername(username) {
        const usernamePattern = /^[a-zA-Z0-9_]+$/;
        return usernamePattern.test(username);
    }

    function validatePassword(password) {
        return password.length >= 6;
    }
});
