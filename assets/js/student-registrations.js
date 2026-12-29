// My registrations: ask before a registration is cancelled.

let cancelForms = document.querySelectorAll(".cancel-form");

for (let i = 0; i < cancelForms.length; i++) {
    cancelForms[i].addEventListener("submit", function (event) {
        if (!confirm("Cancel this registration?")) {
            event.preventDefault();
        }
    });
}
