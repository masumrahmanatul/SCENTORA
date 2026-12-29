function checkEmail(email) {
    if (email.indexOf(" ") != -1 ||
        email.indexOf("@") == -1 ||
        email.charAt(0) == "@" ||
        email.indexOf(".", email.indexOf("@") + 1) == -1) {
        return false;
    }
    return true;
}

function forgotPassword() {
    alert("Password reset will work after the database is added.");
}

function validateLogin() {
    let valid = true;
    let errorIds = ["loginEmailError", "loginPasswordError", "loginMessage"];
    for (let i = 0; i < errorIds.length; i++) {
        document.getElementById(errorIds[i]).innerHTML = "";
    }

    let email = document.getElementById("loginEmail").value;
    let password = document.getElementById("loginPassword").value;

    if (email == "") {
        document.getElementById("loginEmailError").innerHTML =
            "Email cannot be left empty.";
        valid = false;
    }
    else if (checkEmail(email) == false) {
        document.getElementById("loginEmailError").innerHTML =
            "This email does not look right.";
        valid = false;
    }

    if (password == "") {
        document.getElementById("loginPasswordError").innerHTML =
            "Please enter your password.";
        valid = false;
    }

    if (valid == false) {
        return false;
    }

    //Until the database is added, the one registered account is kept in the browser.
    let user = localStorage.getItem("user");
    if (user == null) {
        document.getElementById("loginMessage").innerHTML =
            "No account found. Please register first.";
        return false;
    }
    user = JSON.parse(user);
    if (user.email != email || user.password != password) {
        document.getElementById("loginMessage").innerHTML =
            "Email or password is wrong.";
        return false;
    }

    localStorage.setItem("loggedIn", email);
    alert("Welcome back, " + user.name + "!");
    window.location.href = "Profile.html";
    return false;
}

function validateRegister() {
    let valid = true;
    let errorIds = [
        "nameError", "regEmailError", "phoneError",
        "passwordError", "confirmError"
    ];
    for (let i = 0; i < errorIds.length; i++) {
        document.getElementById(errorIds[i]).innerHTML = "";
    }
    document.getElementById("registerMessage").innerHTML = "";

    let fullName = document.getElementById("fullName").value;
    let email = document.getElementById("regEmail").value;
    let phone = document.getElementById("phone").value;
    let password = document.getElementById("regPassword").value;
    let confirmPassword = document.getElementById("confirmPassword").value;

    let nameLetters = 0;
    let invalidName = false;
    let emptyName = true;
    for (let i = 0; i < fullName.length; i++) {
        let ch = fullName.charAt(i);
        if (ch != " ") {
            emptyName = false;
        }
        if ((ch >= "A" && ch <= "Z") ||
            (ch >= "a" && ch <= "z")) {
            nameLetters++;
        }
        else if (ch != " ") {
            invalidName = true;
        }
    }
    if (emptyName == true) {
        document.getElementById("nameError").innerHTML =
            "Your full name is missing.";
        valid = false;
    }
    else if (nameLetters < 3) {
        document.getElementById("nameError").innerHTML =
            "Full name is too short (minimum 3 letters).";
        valid = false;
    }
    else if (invalidName == true) {
        document.getElementById("nameError").innerHTML =
            "Digits and symbols are not allowed in the full name.";
        valid = false;
    }

    if (email == "") {
        document.getElementById("regEmailError").innerHTML =
            "Email cannot be left empty.";
        valid = false;
    }
    else if (checkEmail(email) == false) {
        document.getElementById("regEmailError").innerHTML =
            "This email does not look right.";
        valid = false;
    }

    let phoneValid = true;
    if (phone.length != 11 ||
        phone.charAt(0) != "0" ||
        phone.charAt(1) != "1" ||
        phone.charAt(2) < "3" ||
        phone.charAt(2) > "9") {
        phoneValid = false;
    }
    for (let i = 0; i < phone.length; i++) {
        let ch = phone.charAt(i);
        if (ch < "0" || ch > "9") {
            phoneValid = false;
        }
    }
    if (phoneValid == false) {
        document.getElementById("phoneError").innerHTML =
            "Enter a valid mobile number (11 digits, starting with 013 to 019).";
        valid = false;
    }

    if (password.length < 8) {
        document.getElementById("passwordError").innerHTML =
            "Use a password of 8 or more characters.";
        valid = false;
    }
    else {
        let capital = false;
        let digit = false;
        for (let i = 0; i < password.length; i++) {
            let ch = password.charAt(i);
            if (ch >= "A" && ch <= "Z") {
                capital = true;
            }
            if (ch >= "0" && ch <= "9") {
                digit = true;
            }
        }
        if (capital == false || digit == false) {
            document.getElementById("passwordError").innerHTML =
                "Password needs at least one capital letter and one digit.";
            valid = false;
        }
    }

    if (confirmPassword != password) {
        document.getElementById("confirmError").innerHTML =
            "The two passwords are not the same.";
        valid = false;
    }

    if (valid == false) {
        return false;
    }

    return true;
}
