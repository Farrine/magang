function showNotif(message) {
    const notif = document.getElementById("notif");
    notif.textContent = message;
    notif.classList.add("show");

    setTimeout(() => {
        notif.classList.remove("show"); 
    }, 3000);
}

function downloadData() {
    const dummyLink = document.createElement('a');
    dummyLink.href = 'data.csv';
    dummyLink.download = 'data.csv';
    dummyLink.click();

    showNotif(); 
}