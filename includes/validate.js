function showRegister() {
    document.getElementById("loginForm").style.display = "none";
    document.getElementById("registerForm").style.display = "block";
}
function showLogin() {
    document.getElementById("registerForm").style.display = "none";
    document.getElementById("loginForm").style.display = "block";
}


// Inline Validation
function validateRegisterForm() {
    let name = document.getElementById("name").value.trim();
    let email = document.getElementById("email").value.trim();
    let password = document.getElementById("password").value.trim();

    let nameError = document.getElementById("nameError");
    let emailError = document.getElementById("emailError");
    let passwordError = document.getElementById("passwordError");

    // Reset previous errors
    nameError.innerText = "";
    emailError.innerText = "";
    passwordError.innerText = "";

    let valid = true;

    // Name validation (only letters & spaces, at least 3 characters)
    let namePattern = /^[A-Za-z ]{3,}$/;
    if (name === "") {
        nameError.innerText = "Name is required.";
        valid = false;
    } else if (!name.match(namePattern)) {
        nameError.innerText = "Enter correct format name (only letters, min 3 chars).";
        valid = false;
    }

    // Email validation
    let emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
    if (email === "") {
        emailError.innerText = "Email is required.";
        valid = false;
    } else if (!email.match(emailPattern)) {
        emailError.innerText = "Enter a valid email address.";
        valid = false;
    }

    // Password validation (min 6, at least one number & one letter)
    let passwordPattern = /^(?=.*[A-Za-z])(?=.*\d).{6,}$/;
    if (password === "") {
        passwordError.innerText = "Password is required.";
        valid = false;
    } else if (!password.match(passwordPattern)) {
        passwordError.innerText = "Password must be at least 6 characters, include letters and numbers.";
        valid = false;
    }

    return valid;

    
}

