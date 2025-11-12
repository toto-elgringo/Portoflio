const weatherForm = document.querySelector('.weatherForm');
const cityInput = document.querySelector('.cityInput');
const card = document.querySelector('.card');
const apiKey = 'cfbceaa9c7bc34caa61b0c6302b478bc';



weatherForm.addEventListener("click", async event => {
    event.preventDefault(); // empeche le rechargement de la page par le form ors du submit

    const city = cityInput.value;

    if (city) {
        try {
            const weatherData = await getWeatherData(city); // await sert a attendre que la promesse soit resolue
            displayWeatherData(weatherData);
        } catch (error) {
            console.error('Error fetching weather data:', error);
            displayError('Could not fetch weather data');
        }
    } else {
        displayError('Could not fetch weather data');
    }

    getWeatherData(city);
    
})

async function getWeatherData(city) {
    const apiUrl = `https://api.openweathermap.org/data/2.5/weather?q=${city}&appid=${apiKey}`;
    const response = await fetch(apiUrl); // envoi une requete http get a l'url specifiee
    
    if (!response.ok) {
        throw new Error('Could not fetch weather data'); // si réponse n'est pas ok, on lance une erreur
    }

    return await response.json(); // on retourne la reponse en json
}

function displayWeatherData(data) {
    const {
        name: city,
        main: {temp, humidity},
        weather: [{description, id}],
    } = data;

    card.textContent = "";
    card.style.display = 'flex';

    const cityDisplay = document.createElement('h1'); // création des elements du card
    const tempDisplay = document.createElement('p');
    const humidityDisplay = document.createElement('p');
    const descDisplay = document.createElement('p');
    const weatherEmoji = document.createElement('p');
    const errorDisplay = document.createElement('p');

    cityDisplay.textContent = city; // on met les données dans les element créés avant
    tempDisplay.textContent = `${Math.round(temp - 273.15)}°C`; 
    humidityDisplay.textContent = `Humidity: ${humidity}%`;
    descDisplay.textContent = description;
    weatherEmoji.textContent = getWeatherEmoji(id);
    weatherEmoji.style.fontSize = '7.5rem';

    card.appendChild(cityDisplay); // on ajoute les elements au card
    card.appendChild(tempDisplay);
    card.appendChild(humidityDisplay);
    card.appendChild(descDisplay);
    card.appendChild(weatherEmoji);
    card.appendChild(errorDisplay);
}

function getWeatherEmoji(weatherId) {
    switch (true) {
        case weatherId >= 200 && weatherId < 300:
            return '🌩️';
        case weatherId >= 300 && weatherId < 600:
            return '🌧️';
        case weatherId >= 600 && weatherId < 700:
            return '🌨️';
        case weatherId >= 700 && weatherId < 800:
            return '🌫️';
        case weatherId === 800:
            return '☀️';
        case weatherId >= 801 && weatherId < 810:
            return '☀️';
        default:
            return '❓';
    }
}

function displayError(message) {
    const errorDisplay = document.createElement('p');
    errorDisplay.textContent = message;
    errorDisplay.classList.add('errorDisplay');

    card.textContent = '';
    card.style.display = 'flex';
    card.appendChild(errorDisplay);
}




















