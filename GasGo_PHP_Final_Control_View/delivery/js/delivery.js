// GasGo Delivery Partner Registration Validation
document.getElementById("registrationForm").addEventListener("submit", function(event) {
    var name = document.getElementById("fullname").value.trim();
    var deliveryId = document.getElementById("deliveryid").value.trim();
    var phone = document.getElementById("phone").value.trim();
    var vehicle = document.getElementById("vehicle").value;
    var area = document.getElementById("area").value.trim();
    var password = document.getElementById("password").value;
    var confirm = document.getElementById("confirm-password").value;
    var message = document.getElementById("message");
    var namePattern = /^[A-Za-z ]+$/;
    var idPattern = /^DVP[0-9]{3}$/;
    var phonePattern = /^01[0-9]{9}$/;

    if (!namePattern.test(name)) {
        event.preventDefault();
        message.innerHTML = "Name should contain letters and spaces only.";
    }
    else if (!idPattern.test(deliveryId)) {
        event.preventDefault();
        message.innerHTML = "Delivery Partner ID must look like DVP001.";
    }
    else if (!phonePattern.test(phone)) {
        event.preventDefault();
        message.innerHTML = "Phone number must contain 11 digits and start with 01.";
    }
    else if (vehicle == "") {
        event.preventDefault();
        message.innerHTML = "Please select your vehicle type.";
    }
    else if (area == "") {
        event.preventDefault();
        message.innerHTML = "Please enter your service area.";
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