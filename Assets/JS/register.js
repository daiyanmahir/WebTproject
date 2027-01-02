function validateForm() {

    let name = document.getElementById("full_name").value;
    let email = document.getElementById("email").value;
    let phone = document.getElementById("phone").value;
    let password = document.getElementById("password").value;
    let confirm_password = document.getElementById("confirm_password").value;
    let role = document.getElementById("role").value;

    let error = false;

    document.getElementById("nameError").innerHTML = "";
    document.getElementById("emailError").innerHTML = "";
    document.getElementById("phoneError").innerHTML = "";
    document.getElementById("passwordError").innerHTML = "";
    document.getElementById("confirmPasswordError").innerHTML = "";
    document.getElementById("roleError").innerHTML = "";

    if (name == "") {
        document.getElementById("nameError").innerHTML = "Name is required";
        error = true;
    }
    else if (name.length < 3) {
        document.getElementById("nameError").innerHTML = "Name must be at least 3 characters";
        error = true;
    }

    if (email == "") {
        document.getElementById("emailError").innerHTML = "Email is required";
        error = true;
    }
    // Phone validation
    if (phone == "") {
        document.getElementById("phoneError").innerHTML = "Phone number is required";
        error = true;
    }
    else if (phone.length != 11) {
        document.getElementById("phoneError").innerHTML = "Enter a valid phone number";
        error = true;
    }

    if (password == "") {
        document.getElementById("passwordError").innerHTML = "Password is required";
        error = true;
    }
    else if (password.length < 8) {
        document.getElementById("passwordError").innerHTML = "Password must be at least 8 characters";
        error = true;
    }

    // Confirm password validation
    if (confirm_password == "") {
        document.getElementById("confirmPasswordError").innerHTML = "Please confirm your password";
        error = true;
    }
    else if (password !== confirm_password) {
        document.getElementById("confirmPasswordError").innerHTML = "Passwords do not match";
        error = true;
    }

    if (role == "") {
        document.getElementById("roleError").innerHTML = "Please select an account type";
        error = true;
    }

    if (error) {
        return false;
    }

    return true;
}