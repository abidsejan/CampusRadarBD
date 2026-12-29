// Accounts: suspend or activate an account with AJAX.

let toggleButtons = document.querySelectorAll(".toggle-button");

for (let i = 0; i < toggleButtons.length; i++) {
    toggleButtons[i].addEventListener("click", function () {
        let button = toggleButtons[i];
        let newStatus = button.dataset.status === "active" ? "suspended" : "active";
        if (newStatus === "suspended" && !confirm("Suspend this account? The user will not be able to log in.")) {
            return;
        }
        postJSON("../Controller/admin-accounts.php", {action: "set_status", id: button.dataset.id, status: newStatus},
            function (answer) {
                button.dataset.status = answer.status;
                button.textContent = answer.status === "active" ? "Suspend" : "Activate";
                let cell = button.closest("tr").querySelector(".status-cell");
                cell.innerHTML = "";
                let badge = document.createElement("span");
                badge.className = "badge " + (answer.status === "active" ? "green" : "red");
                badge.textContent = answer.status === "active" ? "Active" : "Suspended";
                cell.appendChild(badge);
            },
            function (message) { alert(message); });
    });
}

// The drop-down lists filter as soon as they change.
let accountForm = document.getElementById("filterForm");
document.getElementById("role").addEventListener("change", function () { accountForm.submit(); });
document.getElementById("status").addEventListener("change", function () { accountForm.submit(); });
