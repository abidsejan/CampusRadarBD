// Browse events: AJAX star (save / unsave), live search list, filters.

// Star: save or remove the event without reloading the page.
let stars = document.querySelectorAll(".star");
for (let i = 0; i < stars.length; i++) {
    stars[i].addEventListener("click", function () {
        let star = stars[i];
        postJSON("../Controller/student-browse.php", {action: "toggle_save", event_id: star.dataset.event},
            function (answer) {
                star.innerHTML = answer.saved ? "&#9733;" : "&#9734;";
                star.classList.toggle("on", answer.saved);
            },
            function (message) { alert(message); });
    });
}

// The three drop-down lists filter on the server as soon as they change.
let filterForm = document.getElementById("filterForm");
let selects = filterForm.querySelectorAll("select");
for (let i = 0; i < selects.length; i++) {
    selects[i].addEventListener("change", function () { filterForm.submit(); });
}

// Live search: while typing, show matching events above the cards.
let searchBox = document.getElementById("q");
let results = document.getElementById("liveResults");
let timer;
let requestNumber = 0;

searchBox.addEventListener("input", function () {
    let value = searchBox.value.trim();
    let current = ++requestNumber;
    clearTimeout(timer);
    results.textContent = "";
    if (value === "") return;

    timer = setTimeout(function () {
        requestJSON("../Controller/student-browse.php?action=search&q=" + encodeURIComponent(value),
            function (events) {
                if (current !== requestNumber) return;
                results.textContent = events.length ? "Quick matches:" : "No quick matches.";
                for (let event of events) {
                    let line = document.createElement("p");
                    let link = document.createElement("a");
                    link.href = "student-event.php?id=" + encodeURIComponent(event.id);
                    link.textContent = event.title;
                    line.appendChild(link);
                    line.appendChild(document.createTextNode(" - " + event.org + " (" + event.date + ")"));
                    results.appendChild(line);
                }
            },
            function () {
                if (current === requestNumber) results.textContent = "Search failed.";
            });
    }, 250);
});
