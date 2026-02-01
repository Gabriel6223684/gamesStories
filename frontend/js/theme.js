document.addEventListener("DOMContentLoaded", () => {
    const btnTheme = document.getElementById("toggleTheme");

    if (!btnTheme) {
        console.warn("Botão de tema não encontrado");
        return;
    }

    // carrega tema salvo
    const savedTheme = localStorage.getItem("theme");
    if (savedTheme) {
        document.documentElement.setAttribute("data-theme", savedTheme);
    }

    // clique
    btnTheme.addEventListener("click", () => {
        const currentTheme = document.documentElement.getAttribute("data-theme");

        const newTheme = currentTheme === "dark" ? "light" : "dark";
        document.documentElement.setAttribute("data-theme", newTheme);
        localStorage.setItem("theme", newTheme);
    });
});
