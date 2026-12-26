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

// Deretan kartu lowongan: tombol kiri/kanan menggeser hampir selebar layar.
document.querySelectorAll('[data-rail]').forEach((rail) => {
    const track = rail.querySelector('[data-rail-track]');
    const controls = rail.querySelector('[data-rail-controls]');
    const prev = rail.querySelector('[data-rail-prev]');
    const next = rail.querySelector('[data-rail-next]');
    const halus = !window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    const geser = (arah) => track.scrollBy({ left: arah * track.clientWidth * 0.85, behavior: halus ? 'smooth' : 'auto' });

    const perbarui = () => {
        const sisa = track.scrollWidth - track.clientWidth;
        const perlu = sisa > 4;
        controls.classList.toggle('hidden', !perlu);
        controls.classList.toggle('flex', perlu);
        prev.disabled = track.scrollLeft < 4;
        next.disabled = track.scrollLeft > sisa - 4;
    };

    prev.addEventListener('click', () => geser(-1));
    next.addEventListener('click', () => geser(1));
    track.addEventListener('scroll', perbarui, { passive: true });
    new ResizeObserver(perbarui).observe(track);
    perbarui();
});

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
