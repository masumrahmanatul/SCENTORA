//Shows the three latest articles from the Fragrance Feed on the home page.
function showLatestNews() {
    let result = "<table class=\"cardGrid\"><tr>";
    for (let i = 0; i < 3; i++) {
        result += "<td>";
        result += "<div class=\"picture\"></div><br>";
        result += "<b>" + articles[i].category + "</b><br><br>";
        result += articles[i].title + "<br><br>";
        result += "<button onclick=\"viewArticle(" + articles[i].id + ")\">Read</button>";
        result += "</td>";
    }
    result += "</tr></table>";
    document.getElementById("latestNews").innerHTML = result;
}

showLatestNews();
