// Organizations: the verification filter works as soon as it changes.

document.getElementById("verification").addEventListener("change", function () {
    document.getElementById("filterForm").submit();
});
