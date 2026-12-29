// Event moderation: filter and sort work as soon as they change, flagging asks first.

let moderationForm = document.getElementById("filterForm");
document.getElementById("status").addEventListener("change", function () { moderationForm.submit(); });
document.getElementById("sort").addEventListener("change", function () { moderationForm.submit(); });

let flagButtons = document.querySelectorAll("#queueTable .danger");
for (let i = 0; i < flagButtons.length; i++) {
    flagButtons[i].addEventListener("click", function (event) {
        if (!confirm("Flag this event? Students will no longer see it.")) {
            event.preventDefault();
        }
    });
}
