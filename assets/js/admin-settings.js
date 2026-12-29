// Platform settings: tell the admin how many switches are on before saving.

function countOn() {
    let names = ["registration", "verification", "expire", "reminders", "review", "online"];
    let count = 0;
    names.forEach(function(name) {
        if (document.getElementById(name).checked) {
            count++;
        }
    });
    return count;
}

document.getElementById("settingsForm").addEventListener("submit", function (event) {
    if (countOn() === 0 && !confirm("All options are off. Save anyway?")) {
        event.preventDefault();
    }
});
