const logoutButton = document.querySelector(".logout");
const logoutPopup = document.getElementById("logoutPopup");
const cancelBtn = document.getElementById("cancelLogout");
const confirmBtn = document.getElementById("confirmLogout");

logoutButton.addEventListener("click", () => {
    logoutPopup.classList.add("show");
});

cancelBtn.addEventListener("click", () => {
    logoutPopup.classList.remove("show");
});

confirmBtn.addEventListener("click", () => {
    window.location.href = "index.html";
});