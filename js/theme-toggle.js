const toggle = document.getElementById("theme-toggle");
const icon = toggle.querySelector(".theme-icon");

function applyTheme(theme) {
  document.documentElement.setAttribute("data-theme", theme);
  localStorage.setItem("theme", theme);
  icon.textContent = theme === "dark" ? "☀️" : "🌙";
}

// Set correct icon on load
const current = document.documentElement.getAttribute("data-theme") || "light";
icon.textContent = current === "dark" ? "☀️" : "🌙";

toggle.addEventListener("click", () => {
  const current = document.documentElement.getAttribute("data-theme");
  applyTheme(current === "dark" ? "light" : "dark");
});
