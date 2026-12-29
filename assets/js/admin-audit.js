// Audit log: the action and range filters work as soon as they change.

let auditForm = document.getElementById("filterForm");
document.getElementById("action").addEventListener("change", function () { auditForm.submit(); });
document.getElementById("range").addEventListener("change", function () { auditForm.submit(); });
