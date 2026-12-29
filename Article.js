let id = localStorage.getItem("selectedArticle");
if (id == null) {
    id = 1;
}
let article = findArticle(id);

function showArticle() {
    document.title = "SCENTORA - " + article.title;
    document.getElementById("articleCategory").innerHTML = article.category.toUpperCase();
    document.getElementById("articleTitle").innerHTML = article.title;
    document.getElementById("articleDate").innerHTML = article.date;
    document.getElementById("articleBody").innerHTML = article.body;
}

function nextArticle() {
    let next = Number(article.id) + 1;
    if (next > articles.length) {
        next = 1;
    }
    viewArticle(next);
}

showArticle();
