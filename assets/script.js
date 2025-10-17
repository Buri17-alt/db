
document.addEventListener("DOMContentLoaded", function () {
    const form = document.getElementById("registerForm");

    form.addEventListener("submit", function (event) {
        let isValid = true;
        let errorMessage = "";

      
        const username = document.getElementById("username").value.trim();
        if (username === "") {
            isValid = false;
            errorMessage += "Username is required.\n";
        } else if (username.length < 3) {
            isValid = false;
            errorMessage += "Username must be at least 3 characters long.\n";
        }

      
        const email = document.getElementById("email").value.trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/; 
        if (email === "") {
            isValid = false;
            errorMessage += "Email is required.\n";
        } else if (!emailRegex.test(email)) {
            isValid = false;
            errorMessage += "Invalid email format.\n";
        }

       
        const password = document.getElementById("password").value;
        if (password === "") {
            isValid = false;
            errorMessage += "Password is required.\n";
        } else if (password.length > 6) {
            isValid = false;
            errorMessage += "Password must be at least 6 characters long.\n";
        }

       
        if (!isValid) {
            event.preventDefault();
            alert(errorMessage);
        }
    });
});