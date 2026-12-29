//A fixed delivery charge is used until the database and delivery zones are added.
let deliveryFee = 100;

function showCart() {
    let cart = getList("cart");
    if (cart.length == 0) {
        document.getElementById("cartOutput").innerHTML =
            "Your cart is empty.<br><br><button onclick=\"goShop()\">Start Shopping</button>";
        document.getElementById("totalBox").innerHTML = "";
        document.getElementById("orderButton").disabled = true;
        return;
    }

    document.getElementById("orderButton").disabled = false;
    let subtotal = 0;
    let result = "<table>";
    result += "<tr><th>PERFUME</th><th>TYPE AND SIZE</th><th>QUANTITY</th><th>PRICE</th><th></th></tr>";
    for (let i = 0; i < cart.length; i++) {
        let lineTotal = cart[i].price * cart[i].qty;
        subtotal = subtotal + lineTotal;
        result += "<tr>";
        result += "<td><b>" + cart[i].name + "</b></td>";
        result += "<td>" + cart[i].type + ", " + cart[i].size + "</td>";
        result += "<td><select id=\"qty" + i + "\" onchange=\"changeQty(" + i + ")\">";
        for (let q = 1; q <= 5; q++) {
            let selected = "";
            if (q == cart[i].qty) {
                selected = "selected";
            }
            result += "<option value=\"" + q + "\" " + selected + ">" + q + "</option>";
        }
        result += "</select></td>";
        result += "<td>BDT " + lineTotal + "</td>";
        result += "<td><button onclick=\"removeItem(" + i + ")\">Remove</button></td>";
        result += "</tr>";
    }
    result += "</table>";
    document.getElementById("cartOutput").innerHTML = result;

    let total = subtotal + deliveryFee;
    document.getElementById("totalBox").innerHTML =
        "Subtotal: BDT " + subtotal + "<br>" +
        "Delivery: BDT " + deliveryFee + "<br>" +
        "<b>Total: BDT " + total + "</b>";
}

function changeQty(index) {
    let cart = getList("cart");
    cart[index].qty = Number(document.getElementById("qty" + index).value);
    saveList("cart", cart);
    updateHeader();
    showCart();
}

function removeItem(index) {
    let cart = getList("cart");
    let newCart = [];
    for (let i = 0; i < cart.length; i++) {
        if (i != index) {
            newCart.push(cart[i]);
        }
    }
    saveList("cart", newCart);
    updateHeader();
    showCart();
}

function validateCheckout() {
    let valid = true;
    let errorIds = ["nameError", "phoneError", "addressError"];
    for (let i = 0; i < errorIds.length; i++) {
        document.getElementById(errorIds[i]).innerHTML = "";
    }
    document.getElementById("finalMessage").innerHTML = "";

    let fullName = document.getElementById("fullName").value;
    let phone = document.getElementById("phone").value;
    let address = document.getElementById("address").value;

    let emptyName = true;
    for (let i = 0; i < fullName.length; i++) {
        if (fullName.charAt(i) != " ") {
            emptyName = false;
        }
    }
    if (emptyName == true) {
        document.getElementById("nameError").innerHTML =
            "Your full name is missing.";
        valid = false;
    }

    let phoneValid = true;
    if (phone.length != 11 ||
        phone.charAt(0) != "0" ||
        phone.charAt(1) != "1" ||
        phone.charAt(2) < "3" ||
        phone.charAt(2) > "9") {
        phoneValid = false;
    }
    for (let i = 0; i < phone.length; i++) {
        let ch = phone.charAt(i);
        if (ch < "0" || ch > "9") {
            phoneValid = false;
        }
    }
    if (phoneValid == false) {
        document.getElementById("phoneError").innerHTML =
            "Enter a valid mobile number (11 digits, starting with 013 to 019).";
        valid = false;
    }

    if (address.length < 10) {
        document.getElementById("addressError").innerHTML =
            "Please enter your full delivery address.";
        valid = false;
    }

    if (valid == false) {
        return false;
    }

    let payment = "";
    if (document.getElementById("cod").checked) {
        payment = "Cash on delivery";
    }
    else if (document.getElementById("bkash").checked) {
        payment = "bKash";
    }
    else if (document.getElementById("card").checked) {
        payment = "Card";
    }

    let cart = getList("cart");
    let total = deliveryFee;
    for (let i = 0; i < cart.length; i++) {
        total = total + cart[i].price * cart[i].qty;
    }

    // Store the order in this browser for the front-end demonstration only.
    let orders = getList("orders");
    let orderId = "SC-" + (1000 + orders.length + 1);
    let order = {
        id: orderId,
        date: new Date().toLocaleDateString(),
        items: cart,
        total: total,
        status: "Processing",
        customer: fullName,
        phone: phone,
        address: address,
        payment: payment
    };
    orders.push(order);
    saveList("orders", orders);

    document.getElementById("finalMessage").innerHTML =
        "Thank you, " + fullName + "! Your order #" + orderId + " has been placed (" + payment +
        "). Total payable: BDT " + total + ".<br><br>" +
        "<button type=\"button\" onclick=\"goOrders()\">View Order History</button>";

    saveList("cart", []);
    updateHeader();
    document.getElementById("checkoutForm").reset();
    showCart();
    return false;
}

showCart();
