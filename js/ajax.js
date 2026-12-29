function byId(id) {
    return document.getElementById(id);
}

let noticeTimer;

function notifyUser(message, error, cart) {
    let box = byId("toast");
    box.textContent = message;
    box.className = error ? "toast error" : "toast";
    if (cart) {
        let link = document.createElement("a");
        link.href = "cart.php";
        link.textContent = "View cart →";
        box.appendChild(link);
    }
    box.hidden = false;
    clearTimeout(noticeTimer);
    noticeTimer = setTimeout(function () {
        box.hidden = true;
    }, error ? 7000 : 4000);
}

function request(url, method, data, complete, failed) {
    var xhr = new XMLHttpRequest();

    xhr.onreadystatechange = function()
    {
        if (xhr.readyState != 4 || xhr.status == 0) {
            return;
        }

        var reply = xhr.responseText;
        var type = xhr.getResponseHeader("Content-Type") || "";
        if (type.indexOf("application/json") >= 0) {
            try {
                reply = JSON.parse(reply);
            } catch (err) {
                failed("Unexpected response. Reload the page and try again.");
                return;
            }
            if (reply.redirect) {
                window.location.href = reply.redirect;
                return;
            }
        }
        if (xhr.status != 200) {
            failed(reply.error || "Unable to complete that request. Try again.");
            return;
        }
        complete(reply);
    };
    xhr.onerror = xhr.ontimeout = function () {
        failed("Connection interrupted. Check your store before retrying.");
    };

    xhr.open(method, url, true);
    xhr.setRequestHeader("X-Requested-With", "XMLHttpRequest");
    if (method == "POST" && typeof data == "string") {
        xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
    }
    xhr.timeout = 20000;
    xhr.send(data);
    return xhr;
}

function refreshPagePart(id, html) {
    let part = byId(id);
    if (!part || typeof html != "string") {
        notifyUser("Reload the page to see your changes.", true);
        return;
    }
    part.innerHTML = html;
    if (id == "cartLines") {
        byId("cartCount").textContent = part.querySelector("[data-cart-count]").dataset.cartCount;
    }
    if (id == "reviews") {
        byId("ratingSummary").textContent = byId("currentRating").textContent;
        notifyUser("Reviews updated.");
    }
    if (id == "results") {
        syncCompare();
    }
    if (id == "quizResults") {
        part.scrollIntoView({behavior:"smooth"});
    }
}

function handleReply(reply, form) {
    if (reply.message) {
        notifyUser(reply.message, false, reply.cart);
    }
    if (reply.count !== undefined) {
        byId("cartCount").textContent = reply.count;
    }
    if (reply.saved !== undefined) {
        let button = form.querySelector("button");
        form.elements["save"].value = reply.saved ? "0" : "1";
        button.textContent = reply.saved ? "♥" : "♡";
        button.setAttribute("aria-pressed", String(reply.saved));
        button.setAttribute("aria-label", reply.saved ? "Remove from wishlist" : "Save to wishlist");
        if (byId("wishlist") && !reply.saved) {
            form.closest(".product").remove();
            byId("noWishes").hidden = document.querySelectorAll("#wishlist .product").length > 0;
        }
    }
    if (reply.refresh) {
        updateForm(byId(reply.refresh));
    }
}

function updateForm(form) {
    var method = form.method.toUpperCase();
    var page = form.dataset.search || form.getAttribute("action");
    var url = document.querySelector("base").href + page;
    var target = form.dataset.ajax;
    var fields = new FormData(form);
    var pairs = [];

    fields.forEach(function(value, name) {
        pairs.push(encodeURIComponent(name) + "=" + encodeURIComponent(value));
    });

    var data = pairs.join("&");
    if (method == "GET") {
        url += "?" + data;
        data = null;
    }

    if (form.pending) {
        if (!form.dataset.live) {
            return;
        }
        form.pending.abort();
    }
    form.setAttribute("aria-busy", "true");
    function finish() {
        form.pending = null;
        form.removeAttribute("aria-busy");
    }
    form.pending = request(url, method, data, function (reply) {
        finish();
        if (target == "json") {
            handleReply(reply, form);
        } else {
            refreshPagePart(target, reply);
        }
    }, function (message) {
        finish();
        notifyUser(message, true);
    });
}

document.addEventListener("submit", function (event) {
    let form = event.target;
    if (form.dataset.confirm && !window.confirm(form.dataset.confirm)) {
        event.preventDefault();
        return;
    }
    if (form.dataset.ajax) {
        event.preventDefault();
        clearTimeout(form.timer);
        updateForm(form);
    }
});

document.addEventListener("input", function (event) {
    let field = event.target;
    let form = field.form;
    if (!form || !form.dataset.live || !field.name) {
        return;
    }
    clearTimeout(form.timer);
    form.timer = setTimeout(function () {
        updateForm(form);
    }, field.type == "search" ? 230 : 80);
});

if (byId("registration")) {
    let form = byId("registration");
    let email = form.elements["email"];
    let pending;
    email.addEventListener("input", function () {
        byId("emailStatus").textContent = "";
        if (pending) {
            pending.abort();
        }
    });
    email.addEventListener("blur", function () {
        if (!email.checkValidity() || !email.value) {
            return;
        }
        var data = "email=" + encodeURIComponent(email.value);
        data += "&token=" + encodeURIComponent(form.elements["token"].value);
        pending = request("checkEmail.php", "POST", data, function (reply) {
            byId("emailStatus").textContent = reply.message;
        }, function (message) {
            byId("emailStatus").textContent = message;
        });
    });
}
