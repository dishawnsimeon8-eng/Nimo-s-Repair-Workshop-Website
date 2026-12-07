
document.getElementById("year").textContent = new Date().getFullYear();
document.getElementById("contactBtn").addEventListener("click", function() {
    alert("Thank you for choosing Nimo's Repair Workshop!");
});
const img = document.getElementById("repairImage");

img.addEventListener("mouseover", function() {
    img.style.transform = "scale(1.1)";
});

img.addEventListener("mouseout", function() {
    img.style.transform = "scale(1)";
});
