function validateQuiz() {
    let valid = true;
    let errorIds = [
        "scentError", "occasionError", "intensityError",
        "seasonError", "budgetError"
    ];
    for (let i = 0; i < errorIds.length; i++) {
        document.getElementById(errorIds[i]).innerHTML = "";
    }

    let scent = document.getElementById("scentType").value;
    let season = document.getElementById("season").value;
    let budget = document.getElementById("budget").value;

    let occasion = "";
    if (document.getElementById("daily").checked) {
        occasion = "Daily";
    }
    else if (document.getElementById("office").checked) {
        occasion = "Office";
    }
    else if (document.getElementById("evening").checked) {
        occasion = "Evening";
    }
    else if (document.getElementById("party").checked) {
        occasion = "Party";
    }

    let intensity = "";
    if (document.getElementById("light").checked) {
        intensity = "Light";
    }
    else if (document.getElementById("moderate").checked) {
        intensity = "Moderate";
    }
    else if (document.getElementById("strong").checked) {
        intensity = "Strong";
    }

    if (scent == "") {
        document.getElementById("scentError").innerHTML =
            "Please choose a scent type.";
        valid = false;
    }
    if (occasion == "") {
        document.getElementById("occasionError").innerHTML =
            "Please choose an occasion.";
        valid = false;
    }
    if (intensity == "") {
        document.getElementById("intensityError").innerHTML =
            "Please choose how strong it should be.";
        valid = false;
    }
    if (season == "") {
        document.getElementById("seasonError").innerHTML =
            "Please choose a season.";
        valid = false;
    }
    if (budget == "" || isNaN(budget) ||
        Number(budget) < 1000 || Number(budget) > 20000) {
        document.getElementById("budgetError").innerHTML =
            "Budget must be a number from 1000 to 20000.";
        valid = false;
    }

    if (valid == false) {
        return false;
    }

    //The answers are saved here so that the Result page can read them.
    let quiz = {
        scent: scent,
        occasion: occasion,
        intensity: intensity,
        season: season,
        budget: budget
    };
    localStorage.setItem("quiz", JSON.stringify(quiz));
    window.location.href = "Result.html";
    return false;
}
