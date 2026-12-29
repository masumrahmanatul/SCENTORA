//This file holds the functions that are shared by every page.
function goPage(page) {
    window.location.href = page;
}

function goBack() {
    if (window.history.length > 1) {
        window.history.back();
    }
    else {
        window.location.href = "Main.html";
    }
}

function goOrders() {
    window.location.href = "Orders.html";
}

function goShop() {
    localStorage.setItem("browseMode", "bottle");
    window.location.href = "Browse.html";
}

function goDecants() {
    localStorage.setItem("browseMode", "decant");
    window.location.href = "Browse.html";
}

function goAccount() {
    let user = localStorage.getItem("loggedIn");
    if (user == null) {
        window.location.href = "Auth.php";
    }
    else {
        window.location.href = "Profile.html";
    }
}

function isLoggedIn() {
    if (localStorage.getItem("loggedIn") == null) {
        return false;
    }
    return true;
}

function getList(key) {
    let saved = localStorage.getItem(key);
    if (saved == null) {
        return [];
    }
    return JSON.parse(saved);
}

function saveList(key, list) {
    localStorage.setItem(key, JSON.stringify(list));
}

function findPerfume(id) {
    for (let i = 0; i < perfumes.length; i++) {
        if (perfumes[i].id == id) {
            return perfumes[i];
        }
    }
    return null;
}

function findArticle(id) {
    for (let i = 0; i < articles.length; i++) {
        if (articles[i].id == id) {
            return articles[i];
        }
    }
    return null;
}

function getNotes(p) {
    return p.top.concat(p.heart).concat(p.base);
}

function inList(list, item) {
    for (let i = 0; i < list.length; i++) {
        if (list[i] == item) {
            return true;
        }
    }
    return false;
}

function viewPerfume(id) {
    localStorage.setItem("selectedPerfume", id);
    window.location.href = "Detail.html";
}

function viewArticle(id) {
    localStorage.setItem("selectedArticle", id);
    window.location.href = "Article.html";
}

function updateHeader() {
    let cart = getList("cart");
    let count = 0;
    for (let i = 0; i < cart.length; i++) {
        count = count + Number(cart[i].qty);
    }
    document.getElementById("cartButton").innerHTML = "Cart (" + count + ")";
    if (isLoggedIn() == true) {
        document.getElementById("loginButton").innerHTML = "Profile";
    }
    else {
        document.getElementById("loginButton").innerHTML = "Log in";
    }
}

function addToCart(id, type, size, price, qty) {
    let cart = getList("cart");
    let found = false;
    for (let i = 0; i < cart.length; i++) {
        if (cart[i].id == id && cart[i].type == type && cart[i].size == size) {
            cart[i].qty = Number(cart[i].qty) + Number(qty);
            found = true;
        }
    }
    if (found == false) {
        let p = findPerfume(id);
        cart.push({ id: id, name: p.name, type: type, size: size, price: price, qty: Number(qty) });
    }
    saveList("cart", cart);
    updateHeader();
}

updateHeader();
