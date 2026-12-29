function showProfile() {
    if (isLoggedIn() == false) {
        document.getElementById("profileBox").style.display = "none";
        document.getElementById("notLoggedIn").innerHTML =
            "<h2>Please log in to see your profile.</h2><button onclick=\"goPage('Auth.html')\">Log In or Register</button>";
        return;
    }
    document.getElementById("notLoggedIn").innerHTML = "";

    let user = JSON.parse(localStorage.getItem("user"));
    document.getElementById("profileInfo").innerHTML =
        "<b>" + user.name + "</b><br>" + user.email + "<br>" + user.phone;

    showPreferences();
    showWishlist();
    showReviews();
}

function editProfile() {
    let user = JSON.parse(localStorage.getItem("user"));
    let name = prompt("Enter your new name:", user.name);
    if (name == null || name == "") {
        return;
    }
    user.name = name;
    localStorage.setItem("user", JSON.stringify(user));
    showProfile();
}

function logout() {
    localStorage.removeItem("loggedIn");
    window.location.href = "Main.html";
}

function showPreferences() {
    let notes = getList("preferences");
    let result = "";
    if (notes.length == 0) {
        result = "You have not saved any notes yet.<br><br>";
    }
    else {
        result = "<b>" + notes.join(" | ") + "</b><br><br>";
        result += "<button onclick=\"clearPreferences()\">Clear</button> ";
    }
    result += "<button onclick=\"goPage('Suggest.html')\">Pick Notes</button>";
    document.getElementById("preferences").innerHTML = result;
}

function clearPreferences() {
    localStorage.removeItem("preferences");
    showPreferences();
}

function showWishlist() {
    let wishlist = getList("wishlist");
    if (wishlist.length == 0) {
        document.getElementById("wishlist").innerHTML = "Your wishlist is empty.";
        return;
    }
    let result = "<table>";
    result += "<tr><th>PERFUME</th><th>SCENT FAMILY</th><th>PRICE</th><th></th><th></th></tr>";
    for (let i = 0; i < wishlist.length; i++) {
        let p = findPerfume(wishlist[i]);
        result += "<tr>";
        result += "<td><b>" + p.name + "</b></td>";
        result += "<td>" + p.family + "</td>";
        result += "<td>BDT " + p.price + "</td>";
        result += "<td><button onclick=\"viewPerfume(" + p.id + ")\">View</button></td>";
        result += "<td><button onclick=\"removeWish(" + p.id + ")\">Remove</button></td>";
        result += "</tr>";
    }
    result += "</table>";
    document.getElementById("wishlist").innerHTML = result;
}

function removeWish(id) {
    let wishlist = getList("wishlist");
    let newList = [];
    for (let i = 0; i < wishlist.length; i++) {
        if (wishlist[i] != id) {
            newList.push(wishlist[i]);
        }
    }
    saveList("wishlist", newList);
    showWishlist();
}

function showReviews() {
    let reviews = getList("reviews");
    if (reviews.length == 0) {
        document.getElementById("reviews").innerHTML = "You have not written any reviews yet.";
        return;
    }
    let result = "<table>";
    result += "<tr><th>PERFUME</th><th>RATING</th><th>REVIEW</th><th></th><th></th></tr>";
    for (let i = 0; i < reviews.length; i++) {
        result += "<tr>";
        result += "<td><b>" + reviews[i].name + "</b></td>";
        result += "<td>" + reviews[i].rating + "/5</td>";
        result += "<td>" + reviews[i].text + "</td>";
        result += "<td><button onclick=\"editReview(" + i + ")\">Edit</button></td>";
        result += "<td><button onclick=\"deleteReview(" + i + ")\">Delete</button></td>";
        result += "</tr>";
    }
    result += "</table>";
    document.getElementById("reviews").innerHTML = result;
}

function editReview(index) {
    let reviews = getList("reviews");
    let text = prompt("Edit your review:", reviews[index].text);
    if (text == null) {
        return;
    }
    if (text.length < 5) {
        alert("Write at least 5 characters.");
        return;
    }
    reviews[index].text = text;
    saveList("reviews", reviews);
    showReviews();
}

function deleteReview(index) {
    let reviews = getList("reviews");
    let newList = [];
    for (let i = 0; i < reviews.length; i++) {
        if (i != index) {
            newList.push(reviews[i]);
        }
    }
    saveList("reviews", newList);
    showReviews();
}

showProfile();
