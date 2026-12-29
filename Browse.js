let mode = localStorage.getItem("browseMode");

function getChecked(name) {
    let boxes = document.getElementsByName(name);
    let chosen = [];
    for (let i = 0; i < boxes.length; i++) {
        if (boxes[i].checked == true) {
            chosen.push(boxes[i].value);
        }
    }
    return chosen;
}

function needsSwap(a, b, sort) {
    if (sort == "low") {
        return a.price > b.price;
    }
    else if (sort == "high") {
        return a.price < b.price;
    }
    else if (sort == "rating") {
        return a.rating < b.rating;
    }
    return a.id < b.id;
}

function applyFilters() {
    let text = document.getElementById("search").value.toLowerCase();
    let brands = getChecked("brand");
    let families = getChecked("family");
    let genders = getChecked("gender");
    let seasons = getChecked("season");
    let min = document.getElementById("minPrice").value;
    let max = document.getElementById("maxPrice").value;
    let sort = document.getElementById("sort").value;

    let list = [];
    for (let i = 0; i < perfumes.length; i++) {
        let p = perfumes[i];
        let ok = true;
        if (text != "") {
            let words = p.name + " " + p.brand + " " + getNotes(p).join(" ");
            if (words.toLowerCase().indexOf(text) == -1) {
                ok = false;
            }
        }
        if (brands.length > 0 && inList(brands, p.brand) == false) {
            ok = false;
        }
        if (families.length > 0 && inList(families, p.family) == false) {
            ok = false;
        }
        if (genders.length > 0) {
            let genderMatch = inList(genders, p.gender);
            if (p.gender == "Unisex" &&
                (inList(genders, "Men") || inList(genders, "Women"))) {
                genderMatch = true;
            }
            if (genderMatch == false) {
                ok = false;
            }
        }
        if (seasons.length > 0 && inList(seasons, p.season) == false) {
            ok = false;
        }
        if (min != "" && p.price < Number(min)) {
            ok = false;
        }
        if (max != "" && p.price > Number(max)) {
            ok = false;
        }
        if (ok == true) {
            list.push(p);
        }
    }

    for (let i = 0; i < list.length - 1; i++) {
        for (let j = 0; j < list.length - i - 1; j++) {
            if (needsSwap(list[j], list[j + 1], sort) == true) {
                let temp = list[j];
                list[j] = list[j + 1];
                list[j + 1] = temp;
            }
        }
    }

    showPerfumes(list);
}

function showPerfumes(list) {
    document.getElementById("count").innerHTML = list.length + " perfumes found";
    if (list.length == 0) {
        document.getElementById("output").innerHTML =
            "No perfumes match your filters.";
        return;
    }

    let compare = getList("compareList");
    let result = "<table class=\"productGrid\"><tr>";
    for (let i = 0; i < list.length; i++) {
        let p = list[i];
        if (i > 0 && i % 3 == 0) {
            result += "</tr><tr>";
        }
        let checked = "";
        if (inList(compare, p.id) == true) {
            checked = "checked";
        }
        result += "<td>";
        result += "<img class=\"photo\" src=\"" + p.image + "\" alt=\"" + p.name + "\">";
        result += "<h3>" + p.name + "</h3>";
        result += "<span class=\"small\">" + p.family + " / " + p.season + "</span><br><br>";
        if (mode == "decant") {
            result += "<b>Decants from BDT " + p.d3 + "</b><br><br>";
        }
        else {
            result += "<b>BDT " + p.price + "</b><br><br>";
        }
        result += "<label><input type=\"checkbox\" " + checked + " onchange=\"toggleCompare(" + p.id + ", this)\"> Compare</label><br><br>";
        result += "<button onclick=\"viewPerfume(" + p.id + ")\">View</button>";
        result += "</td>";
    }
    //Empty cells are added so that the last row stays complete.
    while (list.length % 3 != 0) {
        result += "<td></td>";
        list.push(null);
    }
    result += "</tr></table>";
    document.getElementById("output").innerHTML = result;
}

function toggleCompare(id, box) {
    let compare = getList("compareList");
    if (box.checked == true) {
        if (compare.length == 3) {
            alert("You can compare up to 3 perfumes.");
            box.checked = false;
            return;
        }
        compare.push(id);
    }
    else {
        let newList = [];
        for (let i = 0; i < compare.length; i++) {
            if (compare[i] != id) {
                newList.push(compare[i]);
            }
        }
        compare = newList;
    }
    saveList("compareList", compare);
    updateCompareBar();
}

function updateCompareBar() {
    let compare = getList("compareList");
    document.getElementById("compareText").innerHTML =
        compare.length + " perfumes selected ";
    if (compare.length >= 2) {
        document.getElementById("compareButton").disabled = false;
    }
    else {
        document.getElementById("compareButton").disabled = true;
    }
}

function goCompare() {
    window.location.href = "Compare.html";
}

function clearFilters() {
    let names = ["brand", "family", "gender", "season"];
    for (let i = 0; i < names.length; i++) {
        let boxes = document.getElementsByName(names[i]);
        for (let j = 0; j < boxes.length; j++) {
            boxes[j].checked = false;
        }
    }
    document.getElementById("search").value = "";
    document.getElementById("minPrice").value = "";
    document.getElementById("maxPrice").value = "";
    document.getElementById("sort").value = "newest";
    applyFilters();
}

if (mode == "decant") {
    document.getElementById("pageTitle").innerHTML = "Decants - Try Before You Buy";
}
applyFilters();
updateCompareBar();
