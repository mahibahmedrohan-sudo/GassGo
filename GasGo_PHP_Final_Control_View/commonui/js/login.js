// GasGo Login Form Validation
document.getElementById("loginForm").addEventListener("submit", function(event) {
    var user = document.getElementById("userid").value.trim();
    var password = document.getElementById("password").value;
    var category = document.getElementById("category").value;
    var message = document.getElementById("message");
    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (user == "") {
        event.preventDefault();
        message.innerHTML = "Please enter your email or user ID.";
    }
    else if (user.indexOf("@") != -1 && !emailPattern.test(user)) {
        event.preventDefault();
        message.innerHTML = "Please enter a valid email address.";
    }
    else if (password.length < 6) {
        event.preventDefault();
        message.innerHTML = "Password must contain at least 6 characters.";
    }
    else if (category == "") {
        event.preventDefault();
        message.innerHTML = "Please select your user category.";
    }
    else {
        message.innerHTML = "";
    }
});