const inputBox = document.getElementById('input-box');
const listContainer = document.getElementById('list-container');

function addTask() {
    if (inputBox.value === '') {
        alert('You must write something');
    }
    else {
        let li = document.createElement('li'); // on crée un élément li
        li.innerHTML = inputBox.value; // on lui donne une valuer
        listContainer.appendChild(li); // et on le rajoute dans la liste

        let span = document.createElement('span');
        span.innerHTML = '\u00d7'; // symbole de croix
        li.appendChild(span);
    }
    inputBox.value = ''; // on clear la valeur de l'input
    saveData();
}

// document.querySelector("button").addEventListener("click", () => {
//   if (inputBox.value === "") {
//     alert("You must write something");
//   } else {
//     let li = document.createElement("li"); // on crée un élément li
//     li.innerHTML = inputBox.value; // on lui donne une valuer
//     listContainer.appendChild(li);

//     let span = document.createElement("span");
//     span.innerHTML = '\u00d7'
//     li.appendChild(span)
//   }

//   inputBox.value = "";
//   saveData()
// })

listContainer.addEventListener("click", (e) => {
    if(e.target.tagName === "LI") {
        e.target.classList.toggle("checked"); // switch entre le checket et le uncheck
        saveData();
    }
    else if(e.target.tagName === "SPAN") {
        e.target.parentElement.remove(); // on supprime l'élément li
        saveData();
    }
})

function saveData() {
    localStorage.setItem("data", listContainer.innerHTML); // on sauvegarde les données HTML du listContainer
}

function showTask() {
    listContainer.innerHTML = localStorage.getItem("data"); // on récupère les données HTML du listContainer et on les affiche
    // car avant elles sont juste sauvegardées mais pas affichées
}

showTask();





























