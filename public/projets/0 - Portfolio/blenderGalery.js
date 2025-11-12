// AFFICHAGE DES POPUPS
const popupsBlender = [
    // Projects
    {
      button: 'showPopup100',
      popup: 'popup100',
      close: 'closePopup100'
    },
    {
      button: 'showPopup101',
      popup: 'popup101',
      close: 'closePopup101'
    },
    {
      button: 'showPopup102',
      popup: 'popup102',
      close: 'closePopup102'
    },
    {
      button: 'showPopup103',
      popup: 'popup103',
      close: 'closePopup103'
    },
    {
      button: 'showPopup104',
      popup: 'popup104',
      close: 'closePopup104'
    },
    {
      button: 'showPopup105',
      popup: 'popup105',
      close: 'closePopup105'
    },
    {
      button: 'showPopup106',
      popup: 'popup106',
      close: 'closePopup106'
    },
    {
      button: 'showPopup107',
      popup: 'popup107',
      close: 'closePopup107'
    },
    {
      button: 'showPopup108',
      popup: 'popup108',
      close: 'closePopup108'
    },
    {
      button: 'showPopup109',
      popup: 'popup109',
      close: 'closePopup109'
    },
    {
      button: 'showPopup110',
      popup: 'popup110',
      close: 'closePopup110'
    },
    {
      button: 'showPopup111',
      popup: 'popup111',
      close: 'closePopup111'
    },
    {
      button: 'showPopup112',
      popup: 'popup112',
      close: 'closePopup112'
    },
    {
      button: 'showPopup113',
      popup: 'popup113',
      close: 'closePopup113'
    },
    {
      button: 'showPopup114',
      popup: 'popup114',
      close: 'closePopup114'
    },
    {
      button: 'showPopup115',
      popup: 'popup115',
      close: 'closePopup115'
    },
    {
      button: 'showPopup116',
      popup: 'popup116',
      close: 'closePopup116'
    },
    {
      button: 'showPopup116',
      popup: 'popup116',
      close: 'closePopup116'
    },
    {
      button: 'showPopup117',
      popup: 'popup117',
      close: 'closePopup117'
    },
    {
      button: 'showPopup118',
      popup: 'popup118',
      close: 'closePopup118'
    },
    {
      button: 'showPopup119',
      popup: 'popup119',
      close: 'closePopup119'
    },
    {
      button: 'showPopup120',
      popup: 'popup120',
      close: 'closePopup120'
    },
    {
      button: 'showPopup121',
      popup: 'popup121',
      close: 'closePopup121'
    }
  ];
  
  const overlay3 = document.getElementById('overlay3');
  
  popupsBlender.forEach(({
    button,
    popup,
    close
  }) => {
    const showButton = document.getElementById(button);
    const popElement = document.getElementById(popup);
    const closeButton = document.getElementById(close);
  
    showButton.addEventListener('click', () => {
      popElement.classList.add('active');
      overlay3.classList.add('active');
    });
  
    closeButton.addEventListener('click', () => {
      popElement.classList.remove('active');
      overlay3.classList.remove('active');
    });
  });
  
  overlay3.addEventListener('click', () => {
    document.querySelectorAll('.popup').forEach(popup => popup.classList.remove('active'));
    overlay3.classList.remove('active');
  });
  
  
  
  
  
  