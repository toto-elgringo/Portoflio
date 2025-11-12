const quiz = [
  {
    question: "Quelle est la capitale de la France ?",
    options: ["Paris", "Lyon", "Marseille", "Nice"],
    answer: "Paris",
  },
  {
    question: "Combien de continents y a-t-il ?",
    options: ["4", "5", "6", "7"],
    answer: "7",
  },
  {
    question: "Quelle est la valeur de PI (approx) ?",
    options: ["2.14", "3.14", "4.14", "5.14"],
    answer: "3.14",
  },
];

let currentQuestion = 0;
let score = 0;

function showQuestion() {
  const q = quiz[currentQuestion];
  document.getElementById("question").innerText = q.question;
  const answersDiv = document.getElementById("answers");
  answersDiv.innerHTML = "";
  document.getElementById("score").innerText = "";
  document.getElementById("restart-btn").style.display = "none";

  q.options.forEach((option) => {
    const btn = document.createElement("button");
    btn.innerText = option;
    btn.className = "btn";
    btn.onclick = () => checkAnswer(option);
    answersDiv.appendChild(btn);
  });
}

function checkAnswer(selected) {
  const correct = quiz[currentQuestion].answer;
  if (selected === correct) {
    score++;
  }
  currentQuestion++;
  if (currentQuestion < quiz.length) {
    showQuestion();
  } else {
    showScore();
  }
}

function showScore() {
  document.getElementById("question").innerText = "Quiz terminé !";
  document.getElementById("answers").innerHTML = "";
  document.getElementById(
    "score"
  ).innerText = `Ton score : ${score} / ${quiz.length}`;
  document.getElementById("restart-btn").style.display = "block";
}

function restartQuiz() {
  currentQuestion = 0;
  score = 0;
  showQuestion();
}

// Lancer le quiz au début
showQuestion();
