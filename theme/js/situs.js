(() => {
  const semua = (s) => [...document.querySelectorAll(s)];
  const gerak = document.documentElement.classList.contains('gerak');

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

  // daftar kabar mengikuti panel yang sedang dibaca
  const tautanPanel = semua('.kabar-daftar a');
  if (tautanPanel.length) {
    const pengamat = new IntersectionObserver((isi) => isi.forEach((i) => {
      if (i.isIntersecting) tautanPanel.forEach((a) => a.classList.toggle('kini', a.hash === '#' + i.target.id));
    }), { rootMargin: '-35% 0px -60%' });
    semua('.panel').forEach((p) => pengamat.observe(p));
  }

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

  if (!gerak) return;
  document.documentElement.classList.add('siap');

  // muncul saat digulir
  const penampil = new IntersectionObserver((isi) => isi.forEach((i) => {
    if (i.isIntersecting) { i.target.classList.add('tampak'); penampil.unobserve(i.target); }
  }), { rootMargin: '0px 0px -8%' });
  semua('.akan').forEach((el) => penampil.observe(el));

  // adegan: --p bergerak 0..1 selama bagian itu melewati layar
  const adegan = semua('[data-adegan]');
  let menunggu = false;
  const hitung = () => {
    menunggu = false;
    adegan.forEach((el) => {
      const r = el.getBoundingClientRect();
      const p = Math.min(1, Math.max(0, -r.top / Math.max(1, r.height - innerHeight)));
      el.style.setProperty('--p', p.toFixed(4));
    });
  };
  const minta = () => { if (!menunggu) { menunggu = true; requestAnimationFrame(hitung); } };
  if (adegan.length) {
    addEventListener('scroll', minta, { passive: true });
    addEventListener('resize', minta);
    hitung();
  }

  // coretan pulpen di halaman depan, khusus tetikus
  const kanvas = document.querySelector('.coretan');
  if (kanvas && matchMedia('(hover: hover) and (pointer: fine)').matches) {
    const layar = kanvas.parentElement;
    const pena = kanvas.getContext('2d');
    const siapkan = () => {
      kanvas.width = layar.clientWidth;
      kanvas.height = layar.clientHeight;
      pena.strokeStyle = getComputedStyle(document.documentElement).getPropertyValue('--tinta');
      pena.lineWidth = 3;
      pena.lineCap = pena.lineJoin = 'round';
    };
    siapkan();
    addEventListener('resize', siapkan);
    layar.addEventListener('pointerdown', (e) => {
      if (e.button || e.target.closest('a')) return;
      e.preventDefault();
      const k = kanvas.getBoundingClientRect();
      pena.beginPath();
      pena.moveTo(e.clientX - k.left, e.clientY - k.top);
      const tulis = (m) => { pena.lineTo(m.clientX - k.left, m.clientY - k.top); pena.stroke(); };
      addEventListener('pointermove', tulis);
      addEventListener('pointerup', () => removeEventListener('pointermove', tulis), { once: true });
    });
  }
})();
