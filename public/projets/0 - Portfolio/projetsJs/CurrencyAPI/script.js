document.getElementById("convertir").addEventListener("click", function () {
  var montantEuros = document.getElementById("euros");
  var valeurSaisie = document.getElementById("valeur");
  var montantDollars = document.getElementById("dollars");
  let error = document.getElementById("error");
  const apiKey = "a7896ba7ab839c2276c9c4f19131aedd";
  const URL = `https://api.exchangeratesapi.io/latest?base=EUR&symbols=USD&access_key=${apiKey}`;

  if (valeurSaisie.value === "") {
    error.innerHTML = "Veuillez rentrer une valeur";
  } else {
    error.innerHTML = "";
  }

  montantEuros.value = valeurSaisie.value;

  fetch(URL)
    .then((response) => response.json())
    .then((data) => {
      let taux = data.rates.USD;
      let montantConverti = montantEuros.value * taux;

      montantDollars.value = montantConverti.toFixed(2);
    });

    // a transformer en async function
    // Mettre tout les fichier en zip téléchargeables
    // mettre des commentaires pour explique le code en gros, les fonctionalités générales
});
