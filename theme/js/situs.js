(() => {
  const semua = (s) => [...document.querySelectorAll(s)];

  // menu ponsel
  const tombol = document.querySelector('.menu-tombol');
  const menu = document.querySelector('.menu');
  const bukaMenu = (buka) => {
    menu.classList.toggle('buka', buka);
    tombol.setAttribute('aria-expanded', buka);
    tombol.textContent = buka ? 'Tutup' : 'Menu';
  };
  tombol.addEventListener('click', () => bukaMenu(!menu.classList.contains('buka')));

  // menu tarik-turun: tutup saat klik di luar atau Esc
  const tutupLaci = () => semua('.menu details[open]').forEach((d) => { d.open = false; });
  document.addEventListener('click', (e) => { if (!e.target.closest('.menu details')) tutupLaci(); });
  document.addEventListener('keydown', (e) => {
    if (e.key !== 'Escape') return;
    const laci = document.querySelector('.menu details[open]');
    tutupLaci();
    if (laci && laci.contains(document.activeElement)) laci.querySelector('summary').focus();
    if (menu.classList.contains('buka')) { bukaMenu(false); tombol.focus(); }
  });

  // lihat foto
  const lihat = document.querySelector('dialog.lihat');
  if (lihat) {
    const foto = semua('.foto-kisi a');
    let ke = 0;
    const tampil = (i) => {
      ke = (i + foto.length) % foto.length;
      lihat.querySelector('img').src = foto[ke].href;
      lihat.querySelector('img').alt = lihat.querySelector('p').textContent = foto[ke].querySelector('img').alt;
    };
    foto.forEach((a, i) => a.addEventListener('click', (e) => { e.preventDefault(); tampil(i); lihat.showModal(); }));
    lihat.addEventListener('click', (e) => {
      if (e.target === lihat) lihat.close();
      if (e.target.dataset.geser) tampil(ke + Number(e.target.dataset.geser));
    });
    lihat.addEventListener('keydown', (e) => {
      if (e.key === 'ArrowRight') tampil(ke + 1);
      if (e.key === 'ArrowLeft') tampil(ke - 1);
    });
  }
})();
