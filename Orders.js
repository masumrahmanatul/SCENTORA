// Sample order records are used for the front-end demonstration.
// New demo orders are saved in this browser until the backend is added.
let sampleOrders = [
    {
        id: "SC-1042", date: "20 Nov 2026", total: 3350, status: "Delivered",
        items: [{ name: "Khamrah", type: "Full bottle", size: "100 ml", qty: 1, price: 3250 }]
    },
    {
        id: "SC-1037", date: "16 Nov 2026", total: 4470, status: "Shipped",
        items: [{ name: "Club de Nuit Intense Man EDT", type: "Full bottle", size: "105 ml", qty: 1, price: 4000 },
                { name: "Hawas Ice", type: "Decant", size: "5 ml", qty: 1, price: 370 }]
    },
    {
        id: "SC-1028", date: "12 Nov 2026", total: 690, status: "Processing",
        items: [{ name: "Island Dreams", type: "Decant", size: "10 ml", qty: 1, price: 590 }]
    },
    {
        id: "SC-1019", date: "05 Nov 2026", total: 2550, status: "Delivered",
        items: [{ name: "Terra", type: "Full bottle", size: "100 ml", qty: 1, price: 2450 }]
    }
];

let orders = getList("orders");
if (orders.length == 0) {
    orders = sampleOrders;
    document.getElementById("ordersNote").innerHTML =
        "Sample orders are displayed for the front-end preview. Your placed demo orders will appear here.";
}

function showOrders() {
    if (orders.length == 0) {
        document.getElementById("orderList").innerHTML =
            "You have not placed any orders yet.<br><br><button onclick='goShop()'>Start Shopping</button>";
        return;
    }

    let result = "<table><tr><th>ORDER</th><th>DATE</th><th>ITEMS</th><th>TOTAL</th><th>STATUS</th><th></th></tr>";
    for (let i = orders.length - 1; i >= 0; i--) {
        let itemCount = 0;
        for (let j = 0; j < orders[i].items.length; j++) {
            itemCount = itemCount + Number(orders[i].items[j].qty);
        }
        result += "<tr>";
        result += "<td>#" + orders[i].id + "</td>";
        result += "<td>" + orders[i].date + "</td>";
        result += "<td>" + itemCount + " item(s)</td>";
        result += "<td>BDT " + orders[i].total + "</td>";
        result += "<td>" + orders[i].status + "</td>";
        result += "<td><button onclick='viewOrder(" + i + ")'>View</button></td>";
        result += "</tr>";
    }
    result += "</table>";
    document.getElementById("orderList").innerHTML = result;
    viewOrder(orders.length - 1);
}

function viewOrder(index) {
    let order = orders[index];
    let result = "<h3>Order #" + order.id + "</h3>";
    result += "<p><b>Order date:</b> " + order.date + "</p>";
    result += "<p><b>Status:</b> " + order.status + "</p>";
    if (order.customer != null) {
        result += "<p><b>Customer:</b> " + order.customer + "<br>";
        result += "<b>Phone:</b> " + order.phone + "<br>";
        result += "<b>Address:</b> " + order.address + "<br>";
        result += "<b>Payment:</b> " + order.payment + "</p>";
    }
    result += "<table><tr><th>ITEM</th><th>TYPE / SIZE</th><th>QTY</th><th>PRICE</th></tr>";
    for (let i = 0; i < order.items.length; i++) {
        let item = order.items[i];
        result += "<tr><td>" + item.name + "</td><td>" + item.type + ", " + item.size +
            "</td><td>" + item.qty + "</td><td>BDT " + (item.price * item.qty) + "</td></tr>";
    }
    result += "</table><br><b>Total: BDT " + order.total + "</b>";

    let steps = ["Placed", "Processing", "Shipped", "Delivered"];
    let active = steps.indexOf(order.status);
    if (active == -1) {
        active = 0;
    }
    result += "<h3>Order Progress</h3><table><tr>";
    for (let i = 0; i < steps.length; i++) {
        let color = "#9B9696";
        if (i <= active) {
            color = "#390002";
        }
        result += "<td style='color:" + color + ";font-weight:bold;'>" + steps[i] + "</td>";
    }
    result += "</tr></table>";
    result += "<button onclick='alert(\"Invoice download will be available in the final-term version.\")'>Download Invoice</button>";
    document.getElementById("orderDetails").innerHTML = result;
}

showOrders();
