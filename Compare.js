function getValue(p, row) {
    if (row == 0) {
        return p.brand;
    }
    else if (row == 1) {
        let value = "";
        for (let i = 0; i < p.bottles.length; i++) {
            if (i > 0) {
                value += " | ";
            }
            value += p.bottles[i].size + ": BDT " + p.bottles[i].price;
        }
        return value;
    }
    else if (row == 2) {
        return "Decants from BDT " + p.d3;
    }
    else if (row == 3) {
        let value = "";
        for (let i = 0; i < p.bottles.length; i++) {
            if (i > 0) {
                value += ", ";
            }
            value += p.bottles[i].size;
        }
        return value + ", 3 ml, 5 ml, 10 ml";
    }
    else if (row == 4) {
        return p.top.join(", ");
    }
    else if (row == 5) {
        return p.heart.join(", ");
    }
    else if (row == 6) {
        return p.base.join(", ");
    }
    else if (row == 7) {
        return p.longevity;
    }
    else if (row == 8) {
        return p.projection;
    }
    else if (row == 9) {
        return p.season;
    }
    return p.occasion;
}

function showComparison() {
    let compare = getList("compareList");
    if (compare.length < 2) {
        document.getElementById("output").innerHTML =
            "Please pick at least 2 perfumes from the collection to compare.";
        return;
    }

    let labels = [
        "Brand", "Price", "Decants", "Sizes", "Top notes", "Heart notes",
        "Base notes", "Longevity", "Projection", "Best season", "Best occasion"
    ];

    let result = "<table><tr><th></th>";
    for (let i = 0; i < compare.length; i++) {
        result += "<th>" + findPerfume(compare[i]).name + "</th>";
    }
    result += "</tr>";

    for (let row = 0; row < labels.length; row++) {
        result += "<tr><td>" + labels[row] + "</td>";
        for (let i = 0; i < compare.length; i++) {
            result += "<td>" + getValue(findPerfume(compare[i]), row) + "</td>";
        }
        result += "</tr>";
    }

    result += "<tr><td></td>";
    for (let i = 0; i < compare.length; i++) {
        result += "<td><button onclick=\"addBottle(" + compare[i] + ")\">Add to Cart</button><br><br>";
        result += "<button onclick=\"viewPerfume(" + compare[i] + ")\">View</button></td>";
    }
    result += "</tr></table>";
    document.getElementById("output").innerHTML = result;
}

function addBottle(id) {
    let p = findPerfume(id);
    addToCart(id, "Full bottle", p.size, p.price, 1);
    alert(p.name + " (" + p.size + ") added to cart");
}

function clearCompare() {
    saveList("compareList", []);
    showComparison();
}

showComparison();
