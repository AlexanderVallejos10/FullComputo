// Filtro simple de tablas por texto
document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll("[data-table-filter]").forEach(input => {
        const targetSelector = input.getAttribute("data-table-filter");
        const table = document.querySelector(targetSelector);
        if (!table) return;

        input.addEventListener("keyup", () => {
            const filter = input.value.toLowerCase();
            table.querySelectorAll("tbody tr").forEach(row => {
                const text = row.innerText.toLowerCase();
                row.style.display = text.includes(filter) ? "" : "none";
            });
        });
    });
});
