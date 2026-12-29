// Shared AJAX helpers (loaded before the page script).
// Every controller that changes data answers with JSON.

function csrfToken() {
    return document.querySelector('meta[name="csrf"]').content;
}

// GET request that expects JSON.
function requestJSON(url, onSuccess, onError) {
    let xhr = new XMLHttpRequest();
    xhr.open("GET", url, true);
    xhr.onload = function () {
        let data;
        try { data = JSON.parse(xhr.responseText); }
        catch (error) { onError("Unexpected answer."); return; }
        if (xhr.status !== 200) { onError(data.error || "Request failed."); return; }
        onSuccess(data);
    };
    xhr.onerror = function () { onError("Network error."); };
    xhr.send();
}

// POST request that expects JSON. "data" is a plain object, e.g. {event_id: 5}.
function postJSON(url, data, onSuccess, onError) {
    let body = new URLSearchParams();
    body.append("csrf", csrfToken());
    for (let key in data) { body.append(key, data[key]); }
    let xhr = new XMLHttpRequest();
    xhr.open("POST", url, true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhr.onload = function () {
        let answer;
        try { answer = JSON.parse(xhr.responseText); }
        catch (error) { onError("Unexpected answer."); return; }
        if (xhr.status !== 200) { onError(answer.error || "Request failed."); return; }
        onSuccess(answer);
    };
    xhr.onerror = function () { onError("Network error."); };
    xhr.send(body.toString());
}

// Small check used by many forms.
function isEmail(text) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(text);
}
