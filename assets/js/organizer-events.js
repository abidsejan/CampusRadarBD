// My events: ask before an event is deleted.

let deleteForms = document.querySelectorAll(".delete-form");

for (let i = 0; i < deleteForms.length; i++) {
    deleteForms[i].addEventListener("submit", function (event) {
        if (!confirm("Delete this event? Its saved copies and registrations will be removed too.")) {
            event.preventDefault();
        }
    });
}
