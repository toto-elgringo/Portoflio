// LOADING PAGE
window.addEventListener('load', function () {
  setTimeout(function () {
    document.querySelector('.load-container').style.opacity = '0';
    setTimeout(function () {
      document.querySelector('.load-container').style.display = 'none';
      document.querySelector('.fade-in').style.opacity = '1';
    }, 500); // par defaut 1000
  }, 250); // par défaut 1000 ou 2000
});







// GESTION DU NAV UNDERLINE SELON LA SECTION
const sections = document.querySelectorAll('section[id]')

window.addEventListener('scroll', scrollActive)

function scrollActive() {
  const scrollY = window.pageYOffset

  sections.forEach(current => {
    const sectionHeight = current.offsetHeight
    const sectionTop = current.offsetTop - 50;
    sectionId = current.getAttribute('id')

    if (scrollY > sectionTop && scrollY <= sectionTop + sectionHeight) {
      document.querySelector('.navMenu a[href*=' + sectionId + ']').classList.add('active')
    } else {
      document.querySelector('.navMenu a[href*=' + sectionId + ']').classList.remove('active')
    }
  })
}










// GESTION DU BURGER MENU
const hamMenu = document.querySelector(".ham-menu");

const offScreenMenu = document.querySelector(".off-screen-menu");

hamMenu.addEventListener("click", () => {
  hamMenu.classList.toggle("active");
  offScreenMenu.classList.toggle("active");
})














// GESTION DES COOKIES
window.axeptioSettings = {
  clientId: "67c1842b75e32a86221e4a65",
  cookiesVersion: "portfolio-en-EU",
  googleConsentMode: {
    default: {
      analytics_storage: "denied",
      ad_storage: "denied",
      ad_user_data: "denied",
      ad_personalization: "denied",
      wait_for_update: 500
    }
  }
};

(function (d, s) {
  var t = d.getElementsByTagName(s)[0], e = d.createElement(s);
  e.async = true; e.src = "//static.axept.io/sdk.js";
  t.parentNode.insertBefore(e, t);
})(document, "script");













































// AFFICHAGE DES POPUPS
const popupsProjects = [
  // Projects
  {
    button: 'showPopup1',
    popup: 'popup1',
    close: 'closePopup1'
  },
  {
    button: 'showPopup2',
    popup: 'popup2',
    close: 'closePopup2'
  },
  {
    button: 'showPopup3',
    popup: 'popup3',
    close: 'closePopup3'
  },
  {
    button: 'showPopup4',
    popup: 'popup4',
    close: 'closePopup4'
  },
  {
    button: 'showPopup5',
    popup: 'popup5',
    close: 'closePopup5'
  },
  {
    button: 'showPopup6',
    popup: 'popup6',
    close: 'closePopup6'
  },
  {
    button: 'showPopup7',
    popup: 'popup7',
    close: 'closePopup7'
  },
  {
    button: 'showPopup8',
    popup: 'popup8',
    close: 'closePopup8'
  },
  {
    button: 'showPopup9',
    popup: 'popup9',
    close: 'closePopup9'
  },
  {
    button: 'showPopup10',
    popup: 'popup10',
    close: 'closePopup10'
  },
];

const overlay2 = document.getElementById('overlay2');

popupsProjects.forEach(({
  button,
  popup,
  close
}) => {
  const showButton = document.getElementById(button);
  const popElement = document.getElementById(popup);
  const closeButton = document.getElementById(close);

  showButton.addEventListener('click', () => {
    popElement.classList.add('active');
    overlay2.classList.add('active');
  });

  closeButton.addEventListener('click', () => {
    popElement.classList.remove('active');
    overlay2.classList.remove('active');
  });
});

overlay2.addEventListener('click', () => {
  document.querySelectorAll('.popup').forEach(popup => popup.classList.remove('active'));
  overlay2.classList.remove('active');
});










