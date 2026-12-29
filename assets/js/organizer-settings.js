// Organization settings: check the profile form and the add-member form.

function validateSettings() {
    let org = document.getElementById("org").value.trim();
    let site = document.getElementById("site").value.trim();
    let email = document.getElementById("email").value.trim();
    let social = document.getElementById("social").value.trim();
    let about = document.getElementById("about").value.trim();
    let errors = [];

    if (org.length < 3) errors.push("Organization name needs at least 3 characters.");
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) errors.push("Please enter a valid contact email.");
    if (site !== "" && site.slice(0, 4) !== "http") errors.push("Official website must start with http");
    if (social !== "" && social.slice(0, 4) !== "http") errors.push("Social link must start with http");
    if (about === "") errors.push("Please write a short description.");

    document.getElementById("jsErrors").textContent = errors.join(" ");
    return errors.length === 0;
}

function validateInvite() {
    let email = document.getElementById("invite_email").value.trim();
    let errors = [];

    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) errors.push("Enter the member's email address.");

    document.getElementById("inviteErrors").textContent = errors.join(" ");
    return errors.length === 0;
}

// Ask before a member is removed.
let removeForms = document.querySelectorAll(".remove-member");
for (let i = 0; i < removeForms.length; i++) {
    removeForms[i].addEventListener("submit", function (event) {
        if (!confirm("Remove this member?")) {
            event.preventDefault();
        }
    });
}
