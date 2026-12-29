// Reports: the severity filter works as soon as it changes.

document.getElementById("severity").addEventListener("change", function () {
    document.getElementById("filterForm").submit();
});
