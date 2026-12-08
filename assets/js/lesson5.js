console.log('5-amaliy JavaScript fayli ulandi.');
// 01 Sahifa elementlarini tanlash

const rejimTugmasi = document.querySelector('#rejim-tugmasi');

const saqlashHolati = document.querySelector('#saqlash-holati');

const qaydMaydoni = document.querySelector('#qisqa-qayd');

const belgiHisobi = document.querySelector('#belgi-hisobi');

const saqlashTugmalari = document.querySelectorAll('.save-button');

const portal = {
nom: 'Biologiya va ekologiya',
  saqlangan: 0,
  tungi: false,
  qayd: '',
  hisobMatni: function () {
    return this.nom + ': ' + this.saqlangan + ' ta maqola belgilandi.';
  }
};
// 03 Parametrli funksiya va dastlabki natija

function holatniYoz(matn) {
  saqlashHolati.textContent = matn;
}

holatniYoz(portal.hisobMatni());
// 04 Click hodisasida ko'rinishni almashtirish

function rejimniAlmashtir() {
  portal.tungi = !portal.tungi;
  document.body.classList.toggle('night-mode', portal.tungi);
  rejimTugmasi.setAttribute('aria-pressed', String(portal.tungi));
}

rejimTugmasi.addEventListener('click', rejimniAlmashtir);// 05 Input hodisasida matn uzunligini hisoblash

function qaydniHisobla() {
  portal.qayd = qaydMaydoni.value;
  belgiHisobi.textContent = portal.qayd.length + ' / 80 belgi';
}

qaydMaydoni.addEventListener('input', qaydniHisobla);

qaydniHisobla();
// 06 JavaScript orqali bir martalik animatsiya

const harakatSozlamasi = window.matchMedia(
  '(prefers-reduced-motion: reduce)'
);

function tugmaniJonlantir(tugma) {
  tugma.getAnimations().forEach(function (animatsiya) {
    animatsiya.cancel();
  });

  if (harakatSozlamasi.matches) {
    return;
  }

  tugma.animate(
    [
      { transform: 'scale(1)' },
      { transform: 'scale(1.06)' },
      { transform: 'scale(1)' }
    ],
    { duration: 260, easing: 'ease-out', iterations: 1 }
  );
}
// 07 Uchta tugmaga bir xil ishlovni bog'lash

saqlashTugmalari.forEach(function (tugma) {
  tugma.addEventListener('click', function (hodisa) {
    const bosilganTugma = hodisa.currentTarget;
    const saqlandi = bosilganTugma.classList.toggle('is-saved');
    const kartochka = bosilganTugma.closest('.card');
    kartochka.classList.toggle('saved-card', saqlandi);
    bosilganTugma.setAttribute('aria-pressed', String(saqlandi));

    if (saqlandi) {
      portal.saqlangan = portal.saqlangan + 1;
      bosilganTugma.textContent = 'Belgilangan';
    } else {
      portal.saqlangan = portal.saqlangan - 1;
      bosilganTugma.textContent = 'Belgilash';
    }

    holatniYoz(portal.hisobMatni());
    tugmaniJonlantir(bosilganTugma);
  });
});