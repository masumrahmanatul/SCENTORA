let id = localStorage.getItem("selectedPerfume");
if (id == null) {
    id = 1;
}
let perfume = findPerfume(id);
let sizes = [];

function showPerfume() {
    document.title = "SCENTORA - " + perfume.name;
    document.getElementById("brandName").innerHTML = perfume.brand.toUpperCase();
    document.getElementById("perfumeName").innerHTML = perfume.name;
	document.getElementById("bigPicture").src = perfume.image;
	document.getElementById("bigPicture").alt = perfume.name;
    document.getElementById("about").innerHTML = perfume.about;
    document.getElementById("topNotes").innerHTML = perfume.top.join(", ");
    document.getElementById("heartNotes").innerHTML = perfume.heart.join(", ");
    document.getElementById("baseNotes").innerHTML = perfume.base.join(", ");
    document.getElementById("facts").innerHTML =
        "<b>Scent family:</b> " + perfume.family + " | <b>For:</b> " + perfume.gender +
        " | <b>Best season:</b> " + perfume.season + "<br><br>" +
        "<b>Longevity:</b> " + perfume.longevity + " | <b>Projection:</b> " + perfume.projection +
        " | <b>Rating:</b> " + perfume.rating + " out of 5";

    sizes = [];
    for (let i = 0; i < perfume.bottles.length; i++) {
        sizes.push({ type: "Full bottle", size: perfume.bottles[i].size, price: perfume.bottles[i].price });
    }
    sizes.push({ type: "Decant", size: "3 ml", price: perfume.d3 });
    sizes.push({ type: "Decant", size: "5 ml", price: perfume.d5 });
    sizes.push({ type: "Decant", size: "10 ml", price: perfume.d10 });

    let result = "<b>FULL BOTTLE</b><br>";
    for (let i = 0; i < sizes.length; i++) {
        if (i == 2) {
            result += "<br><b>DECANT</b><br>";
        }
        let checked = "";
        if (i == 0) {
            checked = "checked";
        }
        result += "<input type=\"radio\" name=\"size\" id=\"size" + i + "\" " + checked + " onchange=\"updatePrice()\">";
        result += sizes[i].size + " - BDT " + sizes[i].price + "<br>";
    }
    document.getElementById("sizeOptions").innerHTML = result;
    updatePrice();
    showReviews();
}

function getSelectedSize() {
    for (let i = 0; i < sizes.length; i++) {
        if (document.getElementById("size" + i).checked) {
            return i;
        }
    }
    return 0;
}

function updatePrice() {
    let chosen = sizes[getSelectedSize()];
    let qty = document.getElementById("quantity").value;
    let total = chosen.price * Number(qty);
    document.getElementById("priceText").innerHTML = "BDT " + total;
}

function addThisToCart() {
    let chosen = sizes[getSelectedSize()];
    let qty = document.getElementById("quantity").value;
    addToCart(perfume.id, chosen.type, chosen.size, chosen.price, qty);
    alert("Added to cart");
}

function addToWishlist() {
    if (isLoggedIn() == false) {
        alert("Please log in to use the wishlist.");
        window.location.href = "Auth.php";
        return;
    }
    let wishlist = getList("wishlist");
    if (inList(wishlist, perfume.id) == true) {
        alert("This perfume is already in your wishlist.");
        return;
    }
    wishlist.push(perfume.id);
    saveList("wishlist", wishlist);
    alert("Added to wishlist");
}

function submitReview() {
    document.getElementById("ratingError").innerHTML = "";
    document.getElementById("commentError").innerHTML = "";

    if (isLoggedIn() == false) {
        alert("Please log in to write a review.");
        window.location.href = "Auth.php";
        return;
    }

    let valid = true;
    let rating = document.getElementById("rating").value;
    let comment = document.getElementById("comment").value;

    if (rating == "") {
        document.getElementById("ratingError").innerHTML =
            "Please choose a rating.";
        valid = false;
    }
    if (comment.length < 5) {
        document.getElementById("commentError").innerHTML =
            "Write at least 5 characters.";
        valid = false;
    }
    if (valid == false) {
        return;
    }

    let reviews = getList("reviews");
    reviews.push({ id: perfume.id, name: perfume.name, rating: rating, text: comment });
    saveList("reviews", reviews);
    document.getElementById("rating").value = "";
    document.getElementById("comment").value = "";
    alert("Review added");
    showReviews();
}

function showReviews() {
    let reviews = getList("reviews");
    let result = "";
    for (let i = 0; i < reviews.length; i++) {
        if (reviews[i].id == perfume.id) {
            result += "<b>" + reviews[i].rating + "/5</b> - " + reviews[i].text + "<hr>";
        }
    }
    if (result == "") {
        result = "No reviews yet.";
    }
    document.getElementById("reviewList").innerHTML = result;
}

showPerfume();
