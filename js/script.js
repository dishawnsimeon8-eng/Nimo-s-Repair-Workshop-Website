
document.getElementById("year").textContent = new Date().getFullYear();
document.getElementById("contactBtn").addEventListener("click", function() {
    alert("Thank you for choosing Nimo's Repair Workshop!");
});
const repairImage = document.getElementById("repairImage");

repairImage.addEventListener("mouseover", function() {
    repairImage.style.transform = "scale(1.1)";
    repairImage.style.transition = "0.5s";
});

repairImage.addEventListener("mouseout", function() {
    repairImage.style.transform = "scale(1)";
});
document.addEventListener("DOMContentLoaded", () => {

    const password = document.querySelector("input[name='password']");

    const button = document.createElement("button");
    button.type = "button";
    button.textContent = "Show Password";

    password.parentNode.insertBefore(button, password.nextSibling);

    button.addEventListener("click", () => {
        if (password.type === "password") {
            password.type = "text";
            button.textContent = "Hide Password";
        } else {
            password.type = "password";
            button.textContent = "Show Password";
        }
    });

});

document.addEventListener("DOMContentLoaded", function () {

    const loginForm = document.querySelector(".login-container form");
    const username = document.querySelector('input[name="username"]');
    const password = document.querySelector('input[name="password"]');
    const loginButton = loginForm.querySelector('button[type="submit"]');

    // Create message area
    const message = document.createElement("p");
    message.id = "login-message";
    loginForm.appendChild(message);

    // Username validation
    username.addEventListener("input", function () {
        username.value = username.value.replace(/^\s+/, "");
        message.textContent = "";
    });

    // Password validation
    password.addEventListener("input", function () {
        message.textContent = "";
    });

    // Show / Hide password
    const togglePassword = document.createElement("button");
    togglePassword.type = "button";
    togglePassword.textContent = "Show Password";
    togglePassword.className = "password-toggle";

    password.insertAdjacentElement("afterend", togglePassword);

    togglePassword.addEventListener("click", function () {

        if (password.type === "password") {
            password.type = "text";
            togglePassword.textContent = "Hide Password";
        } else {
            password.type = "password";
            togglePassword.textContent = "Show Password";
        }

    });

    // Login form validation
    loginForm.addEventListener("submit", function (event) {

        if (username.value.trim() === "" ||
            password.value === "") {

            event.preventDefault();

            message.textContent = "Please enter your username and password.";
            message.style.color = "red";

            return;
        }

        // Prevent double submission
        loginButton.disabled = true;
        loginButton.textContent = "Logging in...";

    });

});
