// Create / edit event: Save draft needs only a title, Submit needs the full form.

function validateEvent(event) {
    let draft = event.submitter && event.submitter.id === "saveDraft";
    document.getElementById("intent").value = draft ? "draft" : "submit";

    let title = document.getElementById("title").value.trim();
    let host = document.getElementById("host").value;
    let category = document.getElementById("category").value;
    let description = document.getElementById("description").value.trim();
    let contact = document.getElementById("contact").value.trim();
    let start = document.getElementById("start_date").value;
    let end = document.getElementById("end_date").value;
    let location = document.getElementById("location").value;
    let deadline = document.getElementById("deadline").value;
    let fee = document.getElementById("fee").value.trim();
    let errors = [];

    if (host === "") errors.push("Please select a host organization.");
    if (contact !== "" && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(contact)) errors.push("Please enter a valid contact email.");
    if (fee !== "" && (isNaN(fee) || Number(fee) < 0)) errors.push("The fee must be a number (0 for free).");

    if (draft) {
        if (title.length < 3) errors.push("Add an event title to save a draft.");
    } else {
        if (title.length < 5) errors.push("Event title needs at least 5 characters.");
        if (category === "") errors.push("Please choose an event category.");
        if (description.length < 20) errors.push("Description needs at least 20 characters.");
        if (start === "" || end === "") errors.push("Choose the start and end dates.");
        if (start !== "" && end !== "" && end < start) errors.push("The end date cannot be before the start date.");
        if (location === "") errors.push("Please choose a location.");
        if (deadline === "") errors.push("Choose the registration deadline.");
        if (deadline !== "" && end !== "" && deadline > end) errors.push("The deadline must be on or before the end date.");
    }

    document.getElementById("jsErrors").textContent = errors.join(" ");
    return errors.length === 0;
}
