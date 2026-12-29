// Registrations: change a status with AJAX, choose an event.

let selects = document.querySelectorAll(".status-select");

for (let i = 0; i < selects.length; i++) {
    selects[i].addEventListener("change", function () {
        let select = selects[i];
        postJSON("../Controller/organizer-registrations.php", {action: "set_status", id: select.dataset.id, status: select.value},
            function (answer) {
                let cell = select.closest("tr").querySelector(".status-cell");
                cell.innerHTML = "";
                let badge = document.createElement("span");
                badge.className = "badge " + answer.color;
                badge.textContent = answer.label;
                cell.appendChild(badge);
            },
            function (message) { alert(message); });
    });
}

// Choosing another event reloads the list for that event.
document.getElementById("event").addEventListener("change", function () {
    document.getElementById("filterForm").submit();
});
