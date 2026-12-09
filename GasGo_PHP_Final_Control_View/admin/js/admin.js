// GasGo Admin Registration Validation
document.getElementById("registrationForm").addEventListener("submit", function(event) {
    var name = document.getElementById("fullname").value.trim();
    var adminId = document.getElementById("adminid").value.trim();
    var email = document.getElementById("email").value.trim();
    var phone = document.getElementById("phone").value.trim();
    var password = document.getElementById("password").value;
    var confirm = document.getElementById("confirm").value;
    var department = document.getElementById("department").value;
    var code = document.getElementById("code").value;
    var message = document.getElementById("message");
    var namePattern = /^[A-Za-z ]+$/;
    var idPattern = /^ADM[0-9]{3}$/;
    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    var phonePattern = /^01[0-9]{9}$/;

    if (!namePattern.test(name)) {
        event.preventDefault();
        message.innerHTML = "Admin name should contain letters and spaces only.";
    }
    else if (!idPattern.test(adminId)) {
        event.preventDefault();
        message.innerHTML = "Admin ID must look like ADM001.";
    }
    else if (!emailPattern.test(email)) {
        event.preventDefault();
        message.innerHTML = "Enter a valid email address.";
    }
    else if (!phonePattern.test(phone)) {
        event.preventDefault();
        message.innerHTML = "Phone number must contain 11 digits and start with 01.";
    }
    else if (password.length < 6 || !/[0-9]/.test(password)) {
        event.preventDefault();
        message.innerHTML = "Password must have at least 6 characters and one number.";
    }
    else if (password != confirm) {
        event.preventDefault();
        message.innerHTML = "Passwords do not match.";
    }
    else if (department == "" || code == "") {
        event.preventDefault();
        message.innerHTML = "Select a department and enter the authorization code.";
    }
    else {
        message.innerHTML = "";
    }
});