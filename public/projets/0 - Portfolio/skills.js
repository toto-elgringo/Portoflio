// AFFICHAGE DES POPUPS
const popupsSkills = [
    // Skills
    {
      button: 'showPopup99',
      popup: 'popup99',
      close: 'closePopup99'
    },
    {
      button: 'showPopup98',
      popup: 'popup98',
      close: 'closePopup98'
    },
    {
      button: 'showPopup97',
      popup: 'popup97',
      close: 'closePopup97'
    }
  ];
  
  const overlay1 = document.getElementById('overlay1');
  
  popupsSkills.forEach(({
    button,
    popup,
    close
  }) => {
    const showButton = document.getElementById(button);
    const popElement = document.getElementById(popup);
    const closeButton = document.getElementById(close);
  
    showButton.addEventListener('click', () => {
      popElement.classList.add('active');
      overlay1.classList.add('active');
    });
  
    closeButton.addEventListener('click', () => {
      popElement.classList.remove('active');
      overlay1.classList.remove('active');
    });
  });
  
  overlay1.addEventListener('click', () => {
    document.querySelectorAll('.popup').forEach(popup => popup.classList.remove('active'));
    overlay1.classList.remove('active');
  });
  