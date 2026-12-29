// Saved events: remove a saved event (AJAX) and sort the list.

let total = document.querySelectorAll(".saved-card .remove-button").length;
let removeButtons = document.querySelectorAll(".remove-button");

for (let i = 0; i < removeButtons.length; i++) {
    removeButtons[i].addEventListener("click", function () {
        let button = removeButtons[i];
        postJSON("../Controller/student-saved.php", {action: "remove", event_id: button.dataset.event},
            function () {
                button.closest(".saved-card").style.display = "none";
                total--;
                document.getElementById("savedCount").textContent =
                    (total < 10 ? "0" : "") + total + " events saved";
            },
            function (message) { alert(message); });
    });
}

// Sort: the server sorts the list, so send the form when the choice changes.
document.getElementById("sort").addEventListener("change", function () {
    document.getElementById("sortForm").submit();
});
