/**
 * main.js - Interaksi navbar bersama: hamburger, dropdown, dan tema gelap/terang.
 */
(function () {
    'use strict';

    var html = document.documentElement;

    // ---------- Tema gelap / terang (disimpan di localStorage) ----------
    var tombolTema = document.getElementById('themeToggle');

    function setTema(tema) {
        html.setAttribute('data-theme', tema);
        try { localStorage.setItem('portal-theme', tema); } catch (err) { /* abaikan */ }
        // Modul dapat mendengarkan event ini untuk menyesuaikan tampilannya
        document.dispatchEvent(new CustomEvent('portal:tema', { detail: { tema: tema } }));
    }

    if (tombolTema) {
        tombolTema.addEventListener('click', function () {
            var sekarang = html.getAttribute('data-theme') === 'light' ? 'light' : 'dark';
            setTema(sekarang === 'light' ? 'dark' : 'light');
        });
    }

    // ---------- Hamburger (mobile) ----------
    var hamburger = document.getElementById('hamburger');
    var menu = document.getElementById('menuUtama');

    if (hamburger && menu) {
        hamburger.addEventListener('click', function () {
            var buka = !menu.classList.contains('terbuka');
            menu.classList.toggle('terbuka', buka);
            hamburger.classList.toggle('aktif', buka);
            hamburger.setAttribute('aria-expanded', buka ? 'true' : 'false');
        });
    }

    // ---------- Dropdown daftar tugas ----------
    var dropdown = document.getElementById('dropdownTugas');
    var toggle = document.getElementById('dropdownToggle');

    function tutupDropdown() {
        if (!dropdown) return;
        dropdown.classList.remove('terbuka');
        if (toggle) toggle.setAttribute('aria-expanded', 'false');
    }

    if (dropdown && toggle) {
        toggle.addEventListener('click', function (ev) {
            ev.stopPropagation();
            var buka = !dropdown.classList.contains('terbuka');
            dropdown.classList.toggle('terbuka', buka);
            toggle.setAttribute('aria-expanded', buka ? 'true' : 'false');
        });

        // Klik di luar dropdown menutupnya
        document.addEventListener('click', function (ev) {
            if (!dropdown.contains(ev.target)) tutupDropdown();
        });
    }

    // Tombol Escape menutup dropdown dan menu mobile
    document.addEventListener('keydown', function (ev) {
        if (ev.key !== 'Escape') return;
        tutupDropdown();
        if (menu && hamburger && menu.classList.contains('terbuka')) {
            menu.classList.remove('terbuka');
            hamburger.classList.remove('aktif');
            hamburger.setAttribute('aria-expanded', 'false');
        }
    });
})();
