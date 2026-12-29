// Event details: save button (AJAX), check the registration and report forms.

let saveButton = document.getElementById("saveButton");
saveButton.addEventListener("click", function () {
    postJSON("../Controller/student-event.php", {action: "toggle_save", event_id: saveButton.dataset.event},
        function (answer) {
            saveButton.innerHTML = answer.saved ? "&#9733; Saved" : "&#9734; Save event";
        },
        function (message) { alert(message); });
});

// The registration form only exists while registration is open.
function validateRegistration() {
    let segment = document.getElementById("segment");
    let errors = [];

    if (segment && segment.value === "") {
        errors.push("Please choose a segment.");
    }

    document.getElementById("jsErrors").textContent = errors.join(" ");
    return errors.length === 0;
}

function validateReport() {
    let reason = document.getElementById("reason").value;
    let details = document.getElementById("details").value;
    let errors = [];

    if (reason === "") errors.push("Please choose a reason.");
    if (details.length > 500) errors.push("Details can have at most 500 characters.");

    document.getElementById("reportErrors").textContent = errors.join(" ");
    return errors.length === 0;
}
