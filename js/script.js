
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

    const form = document.querySelector("form");
    const username = document.querySelector("input[name='username']");
    const password = document.querySelector("input[name='password']");

    form.addEventListener("submit", (event) => {

        if (username.value.trim().length < 3) {
            alert("Username must be at least 3 characters long.");
            event.preventDefault();
            return;
        }

        if (password.value.length < 6) {
            alert("Password must be at least 6 characters long.");
            event.preventDefault();
            return;
        }

        alert("Login successful!");
    });

});
