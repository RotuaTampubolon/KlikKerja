// Menu utama di layar kecil.
const tombolMenu = document.querySelector('[data-menu-toggle]');
const menu = document.querySelector('[data-menu]');

tombolMenu?.addEventListener('click', () => {
    const terbuka = tombolMenu.getAttribute('aria-expanded') === 'true';
    tombolMenu.setAttribute('aria-expanded', String(!terbuka));
    menu.classList.toggle('hidden', terbuka);
});

// Menu Admin di HP bisa digeser: pastikan menu halaman ini langsung terlihat.
const menuAdmin = document.querySelector('[data-admin-menu]');
const menuAktif = menuAdmin?.querySelector('[aria-current="page"]');
if (menuAktif) {
    menuAdmin.scrollLeft = menuAktif.offsetLeft - (menuAdmin.clientWidth - menuAktif.offsetWidth) / 2;
}

// Menu akun: tutup saat menekan di luar atau tombol Escape.
const menuAkun = document.querySelector('[data-account]');
document.addEventListener('click', (e) => {
    if (menuAkun?.open && !menuAkun.contains(e.target)) menuAkun.open = false;
});
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && menuAkun?.open) {
        menuAkun.open = false;
        menuAkun.querySelector('summary').focus();
    }
});

// Grafik di Dashboard Admin: tampilkan angka hari yang ditunjuk kursor atau disentuh.
const grafik = document.querySelector('[data-grafik]');
if (grafik) {
    const harian = JSON.parse(grafik.dataset.grafik);
    const bidang = grafik.querySelector('[data-grafik-bidang]');
    const garis = grafik.querySelector('[data-grafik-garis]');
    const info = grafik.querySelector('[data-grafik-info]');

    const tunjuk = (e) => {
        const kotak = bidang.getBoundingClientRect();
        const posisi = Math.min(1, Math.max(0, (e.clientX - kotak.left) / kotak.width));
        const i = Math.round(posisi * (harian.length - 1));
        const x = (i / (harian.length - 1)) * kotak.width;

        info.textContent = `${harian[i].label}: ${harian[i].lamaran} lamaran, ${harian[i].lowongan} lowongan`;
        garis.hidden = info.hidden = false;
        garis.style.left = `${x}px`;
        // Kotak angka tidak boleh keluar dari bidang grafik.
        info.style.left = `${Math.min(Math.max(0, x - info.offsetWidth / 2), Math.max(0, kotak.width - info.offsetWidth))}px`;
    };

    bidang.addEventListener('pointermove', tunjuk);
    bidang.addEventListener('pointerdown', tunjuk);
    bidang.addEventListener('pointerleave', () => {
        garis.hidden = info.hidden = true;
    });
}
