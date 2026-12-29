function showMatches() {
    document.getElementById("noteError").innerHTML = "";

    let boxes = document.getElementsByName("note");
    let chosen = [];
    for (let i = 0; i < boxes.length; i++) {
        if (boxes[i].checked == true) {
            chosen.push(boxes[i].value);
        }
    }

    if (chosen.length == 0) {
        document.getElementById("noteError").innerHTML =
            "Please pick at least one note.";
        document.getElementById("output").innerHTML = "";
        return;
    }

    //The chosen notes are kept so that they can be saved as preferences.
    localStorage.setItem("chosenNotes", JSON.stringify(chosen));

    let list = [];
    for (let i = 0; i < perfumes.length; i++) {
        let notes = getNotes(perfumes[i]);
        let matched = [];
        for (let j = 0; j < chosen.length; j++) {
            if (inList(notes, chosen[j]) == true) {
                matched.push(chosen[j]);
            }
        }
        if (matched.length > 0) {
            let percent = Math.round(matched.length / chosen.length * 100);
            list.push({ perfume: perfumes[i], matched: matched, percent: percent });
        }
    }

    if (list.length == 0) {
        document.getElementById("output").innerHTML =
            "No perfume has these notes.";
        return;
    }

    //Sort from the best match to the weakest.
    for (let i = 0; i < list.length - 1; i++) {
        for (let j = 0; j < list.length - i - 1; j++) {
            if (list[j].percent < list[j + 1].percent) {
                let temp = list[j];
                list[j] = list[j + 1];
                list[j + 1] = temp;
            }
        }
    }

    let result = "<table>";
    result += "<tr><th>PERFUME</th><th>MATCHING NOTES</th><th>MATCH</th><th></th></tr>";
    for (let i = 0; i < list.length; i++) {
        result += "<tr>";
        result += "<td><b>" + list[i].perfume.name + "</b><br>" + list[i].perfume.brand + "</td>";
        result += "<td>Matches: " + list[i].matched.join(", ") + "</td>";
        result += "<td><b>" + list[i].percent + "%</b></td>";
        result += "<td><button onclick=\"viewPerfume(" + list[i].perfume.id + ")\">View</button></td>";
        result += "</tr>";
    }
    result += "</table><br>";
    result += "<button onclick=\"savePreferences()\">Save These Notes To My Profile</button>";
    document.getElementById("output").innerHTML = result;
}

function clearNotes() {
    let boxes = document.getElementsByName("note");
    for (let i = 0; i < boxes.length; i++) {
        boxes[i].checked = false;
    }
    document.getElementById("noteError").innerHTML = "";
    document.getElementById("output").innerHTML = "";
}

function savePreferences() {
    if (isLoggedIn() == false) {
        alert("Please log in to save your preferences.");
        window.location.href = "Auth.php";
        return;
    }
    localStorage.setItem("preferences", localStorage.getItem("chosenNotes"));
    alert("Preferences saved.");
}
