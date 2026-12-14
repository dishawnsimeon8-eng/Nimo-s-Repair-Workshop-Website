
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
document.addEventListener("DOMContentLoaded", function () {

    const form = document.getElementById("loginForm");
    const username = document.getElementById("username");
    const password = document.getElementById("password");
    const button = document.getElementById("loginButton");
    const message = document.getElementById("loginMessage");

    if (!form || !username || !password || !button) {
        console.error("Login form elements are missing.");
        return;
    }

    // Show or hide password
    const toggle = document.createElement("button");
    toggle.type = "button";
    toggle.textContent = "Show Password";

    password.insertAdjacentElement("afterend", toggle);

    toggle.addEventListener("click", function () {
        if (password.type === "password") {
            password.type = "text";
            toggle.textContent = "Hide Password";
        } else {
            password.type = "password";
            toggle.textContent = "Show Password";
        }
    });

    // Form validation
    form.addEventListener("submit", function (event) {

        if (username.value.trim() === "" ||
            password.value.trim() === "") {

            event.preventDefault();

            if (message) {
                message.textContent =
                    "Please enter your username and password.";
                message.style.color = "red";
            }

            return;
        }

        button.disabled = true;
        button.textContent = "Logging in...";
    });

});
