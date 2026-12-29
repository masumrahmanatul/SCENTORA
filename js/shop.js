if (byId("backLink") && document.referrer.indexOf(window.location.origin + "/") == 0) {
    byId("backLink").onclick = function (event) {
        event.preventDefault();
        window.history.back();
    };
}
if (byId("filters") && window.innerWidth < 721) {
    let sections = byId("filters").querySelectorAll("details");
    for (let i = 0; i < sections.length; i++) {
        sections[i].open = false;
    }
}

if (byId("toggleMenu")) {
    byId("toggleMenu").onclick = function () {
        let open = byId("menu").classList.toggle("open");
        this.setAttribute("aria-expanded", String(open));
        this.textContent = open ? "Close" : "Menu";
    };
}

let compareIds = [];

function syncCompare() {
    let boxes = document.querySelectorAll(".compare-choice");
    for (let i = 0; i < boxes.length; i++) {
        boxes[i].checked = compareIds.indexOf(boxes[i].value) != -1;
    }
    byId("compareBar").hidden = compareIds.length == 0;
    byId("compareNow").disabled = compareIds.length < 2;
    byId("compareTotal").textContent = compareIds.length + " of 3 selected";
}

if (byId("compareBar")) {
    byId("results").addEventListener("change", function (event) {
        let box = event.target;
        if (!box.classList.contains("compare-choice")) {
            return;
        }
        if (box.checked) {
            if (compareIds.length < 3) {
                compareIds.push(box.value);
            } else {
                notifyUser("Choose up to three perfumes.", true);
            }
        } else {
            compareIds.splice(compareIds.indexOf(box.value), 1);
        }
        syncCompare();
    });
    byId("clearCompare").onclick = function () {
        compareIds = [];
        syncCompare();
    };
    byId("compareNow").onclick = function () {
        if (compareIds.length >= 2) {
            window.location.href = "compare.php?items[]=" + compareIds.join("&items[]=");
        }
    };
}

if (byId("buy")) {
    let form = byId("buy");
    function updatePrice() {
        let size = form.querySelector("input[name=size]:checked");
        let qty = form.elements["quantity"];
        let total = Number(size.dataset.price) * Number(qty.value);
        let stock = Number(size.dataset.stock);
        qty.max = Math.max(1, Math.min(stock, 999));
        byId("price").textContent = "BDT " + total.toLocaleString("en-US", {maximumFractionDigits:2});
        byId("stock").textContent = stock ? stock + " in stock" : "Out of stock";
        byId("buyButton").disabled = stock < 1;
    }
    form.oninput = updatePrice;
    updatePrice();
}

if (byId("noteForm")) {
    let form = byId("noteForm");
    let search = byId("findNotes");
    search.oninput = function () {
        let labels = form.querySelectorAll(".notes label");
        for (let i=0; i<labels.length; i++) {
            labels[i].hidden = labels[i].textContent.toLowerCase().indexOf(search.value.toLowerCase()) == -1;
        }
    };
    byId("clearNotes").onclick = function () {
        let boxes = form.querySelectorAll("input[type=checkbox]");
        for (let i=0; i<boxes.length; i++) {
            boxes[i].checked = false;
        }
        search.value = "";
        search.oninput();
        updateForm(form);
    };
    if (byId("saveNotes")) {
        byId("saveNotes").onclick = function () {
            request("preferences.php", "POST", new FormData(form), function (reply) {
                notifyUser(reply.message);
            }, function (message) {
                notifyUser(message, true);
            });
        };
    }
}

window.addEventListener("pageshow", function (event) {
    if (event.persisted) {
        window.location.reload();
    }
});

if (byId("runChecks")) {
    byId("runChecks").onclick = function () {
        let pages = [
            ["Home", "home.php", "hero-copy"],
            ["Shop", "browse.php", "to compare"],
            ["Decants", "browse.php?format=Decant", "to compare"],
            ["Scent quiz", "quiz.php?family=Woody&season=Winter&occasion=Office&projection=Strong&budget=50000", "Your fragrance matches"],
            ["Notes", "suggest.php?match=1", "Choose a note"],
            ["Compare", "compare.php", "Select two or three"],
            ["Feed", "feed.php", "stories"]
        ];
        let output = byId("checkResult");
        output.textContent = "";
        for (let i=0; i<pages.length; i++) {
            let item = document.createElement("p");
            output.appendChild(item);
            item.textContent = pages[i][0] + " · Checking";
            function fail() {
                item.textContent = pages[i][0] + " · Please check this page";
                item.className = "danger";
            }
            request(pages[i][1], "GET", null, function (html) {
                if (typeof html == "string" && html.indexOf(pages[i][2]) >= 0 && !/Fatal error|Warning:|Parse error/.test(html)) {
                    item.textContent = pages[i][0] + " · Passed";
                } else {
                    fail();
                }
            }, fail);
        }
    };
}
