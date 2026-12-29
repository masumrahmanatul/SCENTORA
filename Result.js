function showResults() {
    let quiz = localStorage.getItem("quiz");
    if (quiz == null) {
        document.getElementById("answers").innerHTML =
            "You have not taken the quiz yet.";
        return;
    }
    quiz = JSON.parse(quiz);

    document.getElementById("answers").innerHTML =
        "Scent type: " + quiz.scent + " | Occasion: " + quiz.occasion +
        " | Strength: " + quiz.intensity + " | Season: " + quiz.season +
        " | Budget: BDT " + quiz.budget;

    //A short tip for the climate of Bangladesh.
    let tip = "";
    if (quiz.season == "Summer") {
        tip = "Summer is hot and humid. Light citrus and aquatic scents stay fresh and do not feel heavy.";
    }
    else if (quiz.season == "Monsoon") {
        tip = "Monsoon air is full of moisture. Soft florals and light woods stay pleasant and do not feel sticky.";
    }
    else {
        tip = "Cooler weather suits heavier scents. Amber, oud and vanilla last longer and project well.";
    }
    document.getElementById("tip").innerHTML = tip;

    //Every answer that matches a perfume adds 20 to its score.
    let list = [];
    for (let i = 0; i < perfumes.length; i++) {
        let p = perfumes[i];
        let score = 0;
        if (p.family == quiz.scent) {
            score = score + 20;
        }
        if (p.occasion == quiz.occasion) {
            score = score + 20;
        }
        if (p.projection == quiz.intensity) {
            score = score + 20;
        }
        if (p.season == quiz.season) {
            score = score + 20;
        }
        if (p.price <= Number(quiz.budget)) {
            score = score + 20;
        }
        list.push({ perfume: p, score: score });
    }

    //Sort from the highest score to the lowest.
    for (let i = 0; i < list.length - 1; i++) {
        for (let j = 0; j < list.length - i - 1; j++) {
            if (list[j].score < list[j + 1].score) {
                let temp = list[j];
                list[j] = list[j + 1];
                list[j + 1] = temp;
            }
        }
    }

    let result = "<table>";
    result += "<tr><th>PERFUME</th><th>SCENT FAMILY</th><th>SEASON</th><th>PRICE</th><th>MATCH</th><th></th></tr>";
    for (let i = 0; i < 5; i++) {
        let p = list[i].perfume;
        result += "<tr>";
        result += "<td>" + p.name + "</td>";
        result += "<td>" + p.family + "</td>";
        result += "<td>" + p.season + "</td>";
        result += "<td>BDT " + p.price + "</td>";
        result += "<td><b>" + list[i].score + "%</b></td>";
        result += "<td><button onclick=\"viewPerfume(" + p.id + ")\">View</button></td>";
        result += "</tr>";
    }
    result += "</table>";
    document.getElementById("output").innerHTML = result;
}

showResults();
