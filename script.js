document.addEventListener('DOMContentLoaded', function() {
    // Highlight active menu item
    const currentLocation = location.href;
    const menuItem = document.querySelectorAll('nav a');
    const menuLength = menuItem.length;
    for (let i = 0; i < menuLength; i++) {
        if (menuItem[i].href === currentLocation) {
            menuItem[i].classList.add("active");
        }
    }

    // Form Validation for Register Form
    const regForm = document.forms["regForm"];
    if (regForm) {
        regForm.addEventListener('submit', function(e) {
            let errors = [];
            let username = regForm["username"].value.trim();
            let email = regForm["email"].value.trim();
            let password = regForm["password"].value;
            let fullName = regForm["full_name"].value.trim();

            if (fullName === "") errors.push("Full Name is required.");
            if (username === "") errors.push("Username is required.");
            if (email === "") {
                errors.push("Email is required.");
            } else if (!/\S+@\S+\.\S+/.test(email)) {
                errors.push("Email is invalid.");
            }
            if (password.length < 6) errors.push("Password must be at least 6 characters long.");

            if (errors.length > 0) {
                e.preventDefault(); // Prevent form submission
                alert("Please fix the following errors:\n\n" + errors.join("\n"));
            }
        });
    }

    // Form Validation for Appointment Booking
    const bookForm = document.forms["bookForm"];
    if (bookForm) {
        bookForm.addEventListener('submit', function(e) {
            let errors = [];
            let date = bookForm["date"].value;
            let time = bookForm["time"].value;
            
            if (date === "") errors.push("Please select an appointment date.");
            if (time === "") errors.push("Please select an appointment time.");
            
            // Check if date is in the past
            if (date !== "") {
                const selectedDate = new Date(date);
                const today = new Date();
                today.setHours(0, 0, 0, 0); // reset time to start of day for comparison
                
                if (selectedDate < today) {
                    errors.push("Appointment date cannot be in the past.");
                }
            }

            if (errors.length > 0) {
                e.preventDefault();
                alert("Please fix the following errors:\n\n" + errors.join("\n"));
            }
        });
    }

    // Form Validation for Login Form
    const loginForm = document.forms["loginForm"];
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            let errors = [];
            let username = loginForm["username"].value.trim();
            let password = loginForm["password"].value;

            if (username === "") errors.push("Username is required.");
            if (password === "") errors.push("Password is required.");

            if (errors.length > 0) {
                e.preventDefault();
                alert("Please fix the following errors:\n\n" + errors.join("\n"));
            }
        });
    }
});
