// GasGo Seller Registration Validation
document.getElementById("registrationForm").addEventListener("submit", function(event) {
    var shop = document.getElementById("shopname").value.trim();
    var sellerId = document.getElementById("sellerid").value.trim();
    var license = document.getElementById("license").value.trim();
    var area = document.getElementById("area").value.trim();
    var opening = document.getElementById("opening").value.trim();
    var closing = document.getElementById("closing").value.trim();
    var email = document.getElementById("email").value.trim();
    var phone = document.getElementById("phone").value.trim();
    var password = document.getElementById("password").value;
    var confirm = document.getElementById("confirm-password").value;
    var message = document.getElementById("message");
    var idPattern = /^SEL[0-9]{3}$/;
    var timePattern = /^([01][0-9]|2[0-3]):[0-5][0-9]$/;

    if (shop == "") {
        event.preventDefault();
        message.innerHTML = "Business or shop name cannot be empty.";
    }
    else if (!idPattern.test(sellerId)) {
        event.preventDefault();
        message.innerHTML = "Seller ID must look like SEL001.";
    }
    else if (license == "") {
        event.preventDefault();
        message.innerHTML = "Please enter your trade license number.";
    }
    else if (area == "") {
        event.preventDefault();
        message.innerHTML = "Please enter your service area.";
    }
    else if (!timePattern.test(opening) || !timePattern.test(closing) || opening >= closing) {
        event.preventDefault();
        message.innerHTML = "Enter valid opening and closing times. Closing must be later.";
    }
    else if (password.length < 8 || password != confirm) {
        event.preventDefault();
        message.innerHTML = "Password must have 8 characters and both passwords must match.";
    }
    else {
        message.innerHTML = "";
    }
});