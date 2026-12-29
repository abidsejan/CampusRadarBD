// Reset password page: the new password must be long enough and match.

function validateReset() {
    let newPass = document.getElementById("newpass").value;
    let confirmPass = document.getElementById("confirm").value;
    let errors = [];

    if (newPass.length < 8) errors.push("Password needs at least 8 characters.");
    if (newPass !== confirmPass) errors.push("Passwords do not match.");

    document.getElementById("jsErrors").textContent = errors.join(" ");
    return errors.length === 0;
}
