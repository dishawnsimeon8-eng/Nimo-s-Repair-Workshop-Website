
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
