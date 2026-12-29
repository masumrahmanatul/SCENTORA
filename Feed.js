function showCategory(category) {
    let list = [];
    for (let i = 0; i < articles.length; i++) {
        if (category == "All" || articles[i].category == category) {
            list.push(articles[i]);
        }
    }

    document.getElementById("categoryName").innerHTML = "Showing: " + category;

    if (list.length == 0) {
        document.getElementById("featured").style.display = "none";
        document.getElementById("output").innerHTML = "No articles in this category yet.";
        return;
    }

    //The first article of the category is shown as the featured one.
    document.getElementById("featured").style.display = "block";
    document.getElementById("featured").innerHTML =
        "<b>FEATURED - " + list[0].category.toUpperCase() + "</b>" +
        "<h2>" + list[0].title + "</h2>" +
        list[0].summary + "<br><br>" +
        "<button onclick=\"viewArticle(" + list[0].id + ")\">Read Article</button>";

    if (list.length == 1) {
        document.getElementById("output").innerHTML = "";
        return;
    }

    let result = "<table class=\"cardGrid\"><tr>";
    for (let i = 1; i < list.length; i++) {
        if (i > 1 && (i - 1) % 3 == 0) {
            result += "</tr><tr>";
        }
        result += "<td>";
        result += "<div class=\"picture\"></div><br>";
        result += "<b>" + list[i].category.toUpperCase() + "</b>";
        result += "<h3>" + list[i].title + "</h3>";
        result += "<span class=\"small\">" + list[i].date + "</span><br><br>";
        result += "<button onclick=\"viewArticle(" + list[i].id + ")\">Read</button>";
        result += "</td>";
    }
    //Empty cells are added so that the last row stays complete.
    let cells = list.length - 1;
    while (cells % 3 != 0) {
        result += "<td></td>";
        cells++;
    }
    result += "</tr></table>";
    document.getElementById("output").innerHTML = result;
}

showCategory("All");
