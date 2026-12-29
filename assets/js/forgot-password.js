// Forgot password page: check the email address.

function validateForgot() {
    let email = document.getElementById("email").value.trim();
    let errors = [];

    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        errors.push("Please enter a valid email address.");
    }

    document.getElementById("jsErrors").textContent = errors.join(" ");
    return errors.length === 0;
}
