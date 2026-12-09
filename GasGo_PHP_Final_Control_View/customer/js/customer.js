// GasGo Customer Registration Validation
document.getElementById("registrationForm").addEventListener("submit", function(event) {
    var name = document.getElementById("name").value.trim();
    var phone = document.getElementById("phone").value.trim();
    var email = document.getElementById("email").value.trim();
    var district = document.getElementById("district").value;
    var area = document.getElementById("area").value.trim();
    var address = document.getElementById("address").value.trim();
    var password = document.getElementById("password").value;
    var confirm = document.getElementById("confirm-password").value;
    var message = document.getElementById("message");
    var namePattern = /^[A-Za-z ]+$/;
    var phonePattern = /^01[0-9]{9}$/;
    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!namePattern.test(name)) {
        event.preventDefault();
        message.innerHTML = "Name should contain letters and spaces only.";
    }
    else if (!phonePattern.test(phone)) {
        event.preventDefault();
        message.innerHTML = "Enter an 11-digit phone number starting with 01.";
    }
    else if (!emailPattern.test(email)) {
        event.preventDefault();
        message.innerHTML = "Enter a valid email address.";
    }
    else if (district == "" || area == "" || address == "") {
        event.preventDefault();
        message.innerHTML = "Please select your district and complete your address.";
    }
    else if (password.length < 6 || !/[0-9]/.test(password)) {
        event.preventDefault();
        message.innerHTML = "Password must have at least 6 characters and one number.";
    }
    else if (password != confirm) {
        event.preventDefault();
        message.innerHTML = "Passwords do not match.";
    }
    else {
        message.innerHTML = "";
    }
});