// Student profile: check the profile form and the password form.

function validateProfile() {
    let name = document.getElementById("fullname").value.trim();
    let email = document.getElementById("email").value.trim();
    let university = document.getElementById("university").value.trim();
    let errors = [];

    if (name.length < 2) errors.push("Please enter your full name.");
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) errors.push("Please enter a valid email address.");
    if (university.length < 2) errors.push("Please enter your university.");

    document.getElementById("jsErrors").textContent = errors.join(" ");
    return errors.length === 0;
}

function validatePasswordChange() {
    let current = document.getElementById("current").value;
    let newPass = document.getElementById("newpass").value;
    let confirmPass = document.getElementById("confirm").value;
    let errors = [];

    if (current === "") errors.push("Enter your current password.");
    if (newPass.length < 8) errors.push("New password needs at least 8 characters.");
    if (newPass !== confirmPass) errors.push("The new passwords do not match.");

    document.getElementById("passwordErrors").textContent = errors.join(" ");
    return errors.length === 0;
}
