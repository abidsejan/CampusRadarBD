// Register page: check the fields, show the organization box, check the email by AJAX.

function validateRegister() {
    let fullname = document.getElementById("fullname").value.trim();
    let email = document.getElementById("email").value.trim();
    let type = document.getElementById("type").value;
    let orgname = document.getElementById("orgname").value.trim();
    let school = document.getElementById("school").value.trim();
    let password = document.getElementById("password").value;
    let errors = [];

    if (fullname.length < 2) errors.push("Please enter your full name.");
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) errors.push("Please enter a valid email address.");
    if (type === "") errors.push("Please choose Student or Organizer.");
    if (type === "organizer" && orgname.length < 3) errors.push("Please enter your organization name.");
    if (school.length < 2) errors.push("Please enter your school or university.");
    if (password.length < 8) errors.push("Password needs at least 8 characters.");

    document.getElementById("jsErrors").textContent = errors.join(" ");
    return errors.length === 0;
}

// Only organizers need to type an organization name.
document.getElementById("type").addEventListener("change", function () {
    let box = document.getElementById("orgBox");
    box.classList.toggle("hidden", this.value !== "organizer");
});

// AJAX: tell the visitor early if the email already has an account.
let emailInput = document.getElementById("email");
let emailMessage = document.getElementById("emailMessage");
let emailRequest = 0;

emailInput.addEventListener("input", function () {
    emailRequest++;
    emailMessage.textContent = "";
});

emailInput.addEventListener("blur", function () {
    let value = emailInput.value.trim();
    let current = ++emailRequest;
    if (!isEmail(value)) return;
    requestJSON("../Controller/register.php?action=check_email&email=" + encodeURIComponent(value),
        function (data) {
            if (current !== emailRequest) return;
            emailMessage.textContent = data.exists ? "This email already has an account." : "Email is available.";
            emailMessage.className = "hint " + (data.exists ? "bad" : "good");
        },
        function () {
            if (current === emailRequest) emailMessage.textContent = "";
        });
});
