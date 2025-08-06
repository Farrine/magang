document.getElementById("loginForm").addEventListener("submit", function (e) {
  e.preventDefault();

  const username = document.getElementById("username").value;
  const password = document.getElementById("password").value;

  // Login dummy
  if (username === "admin" && password === "1234" || username === "hr" && password === "5678") {
    alert("Login berhasil!");
    window.location.href = "dashboard.html"; // pindah ke dashboard
  } else {
    alert("Username atau password salah!");
  }
});
