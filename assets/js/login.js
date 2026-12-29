// Login page: check the form before it is sent to the server.

function validateLogin() {
    let email = document.getElementById("email").value.trim();
    let password = document.getElementById("password").value;
    let role = document.getElementById("role").value;
    let errors = [];

    if (email === "" || password === "") {
        errors.push("Please enter your email and password.");
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        errors.push("Please enter a valid email address.");
    }
    if (role === "") {
        errors.push("Please choose Student, Organizer or Admin.");
    }

    document.getElementById("jsErrors").textContent = errors.join(" ");
    return errors.length === 0;
}
