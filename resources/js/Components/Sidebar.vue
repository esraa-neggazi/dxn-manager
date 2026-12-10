<script setup>
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();

const icons = {
    box: ['M21 8l-9-5-9 5v8l9 5 9-5V8z', 'M3 8l9 5 9-5', 'M12 13v8'],
    list: ['M8 6h13', 'M8 12h13', 'M8 18h13', 'M3 6h.01', 'M3 12h.01', 'M3 18h.01'],
    cart: ['M6 6h15l-1.5 9h-12z', 'M6 6L5 3H2', 'M9 20h.01', 'M18 20h.01'],
    download: ['M12 3v11', 'M7 10l5 5 5-5', 'M4 15v4a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-4'],
    users: ['M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2', 'M10 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8z', 'M21 21v-2a4 4 0 0 0-3-3.9', 'M16 3.1a4 4 0 0 1 0 7.8'],
    chart: ['M4 20V10', 'M10 20V4', 'M16 20v-7', 'M22 20H2'],
    history: ['M3 12a9 9 0 1 0 3-6.7', 'M3 4v5h5', 'M12 7v5l3 2'],
};

const menuItems = [
    { icon: 'dashboard', label: 'Tableau de bord', href: '/dashboard' },
    { icon: 'box', label: 'Produits DXN', href: '/products' },
    { icon: 'list', label: 'Catégories', href: '/categories' },
    { icon: 'cart', label: 'Ventes', href: '/sales' },
    { icon: 'download', label: 'Approvisionnement', href: '/supplies' },
    { icon: 'users', label: 'Clients', href: '/clients' },
    { icon: 'chart', label: 'Rapports', href: '/reports' },
    { icon: 'history', label: 'Historique', href: '/history' },
];

const isActive = (href) => page.url === href || page.url.startsWith(href + '/');
</script>

<template>
    <aside class="sidebar">

        <!-- LOGO + NOM -->
        <div class="brand">
            <img class="brand-logo" src="/images/dxn-logo.png" alt="DXN">
            <h2>DXN Manager</h2>
            <small>Gestion commerciale</small>
        </div>

        <p class="menu-title">MENU PRINCIPAL</p>

        <!-- NAVIGATION -->
        <nav class="navigation">
            <Link
                v-for="item in menuItems"
                :key="item.href"
                :href="item.href"
                class="nav-item"
                :class="{ active: isActive(item.href) }"
            >
                <!-- Icône tableau de bord : 4 carrés pleins -->
                <svg v-if="item.icon === 'dashboard'" class="nav-icon dashboard-icon" viewBox="0 0 24 24">
                    <rect x="3" y="3" width="8" height="8" rx="1.6" />
                    <rect x="13" y="3" width="8" height="8" rx="1.6" />
                    <rect x="3" y="13" width="8" height="8" rx="1.6" />
                    <rect x="13" y="13" width="8" height="8" rx="1.6" />
                </svg>

                <!-- Autres icônes : contour -->
                <svg v-else class="nav-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <path v-for="(d, i) in icons[item.icon]" :key="i" :d="d" />
                </svg>

                <span>{{ item.label }}</span>
            </Link>
        </nav>

        <!-- FEUILLES DECORATIVES -->
        <svg class="sidebar-leaves" viewBox="0 0 220 150" fill="none" aria-hidden="true">
            <!-- tige -->
            <path d="M110 150 C110 118 108 96 104 72" stroke="#8fb88f" stroke-width="3" stroke-linecap="round" />
            <path d="M108 112 C96 104 84 98 70 96" stroke="#8fb88f" stroke-width="2.5" stroke-linecap="round" />
            <path d="M109 100 C122 92 134 86 148 84" stroke="#8fb88f" stroke-width="2.5" stroke-linecap="round" />

            <!-- grande feuille gauche -->
            <path d="M104 72 C74 66 52 44 48 14 C80 14 102 38 104 72 Z" fill="#9cc79c" />
            <path d="M104 72 C90 52 72 32 48 14" stroke="#c9e0c9" stroke-width="1.5" />

            <!-- grande feuille droite -->
            <path d="M104 72 C128 60 150 38 156 8 C124 12 104 40 104 72 Z" fill="#b2d4b2" />
            <path d="M104 72 C120 50 138 28 156 8" stroke="#dcecdc" stroke-width="1.5" />

            <!-- feuille moyenne gauche -->
            <path d="M70 96 C52 98 36 88 28 70 C48 66 64 76 70 96 Z" fill="#a9cfa9" />

            <!-- feuille moyenne droite -->
            <path d="M148 84 C166 84 182 72 190 52 C170 50 152 62 148 84 Z" fill="#a4cba4" />

            <!-- petite feuille centrale -->
            <path d="M104 72 C98 54 100 38 108 24 C116 40 114 58 104 72 Z" fill="#87b987" />
        </svg>

        <!-- PIED DE SIDEBAR -->
        <div class="sidebar-footer">
            <span class="footer-dot"></span>
            <span>Gestion de votre<br>activité DXN</span>
        </div>

    </aside>
</template>

<style scoped>
* { box-sizing: border-box; }

.sidebar {
    width: 260px;
    min-height: 100vh;
    flex-shrink: 0;
    background: #ffffff;
    padding: 22px 16px 20px;
    display: flex;
    flex-direction: column;
    border-right: 1px solid #ecebe7;
    position: relative;
    overflow: hidden;
    font-family: 'Inter', Arial, sans-serif;
}

/* LOGO + NOM */
.brand {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    margin-bottom: 26px;
    position: relative;
    z-index: 1;
}

.brand-logo {
    width: 62px;
    height: auto;
    margin-bottom: 10px;
    object-fit: contain;
}

.brand h2 {
    margin: 0 0 3px;
    font-size: 18px;
    font-weight: 700;
    color: #1f2d25;
}

.brand small {
    font-size: 11px;
    color: #7f8982;
}

/* TITRE MENU */
.menu-title {
    margin: 0 0 12px 8px;
    font-size: 9.5px;
    letter-spacing: 0.6px;
    color: #9aa0a5;
    position: relative;
    z-index: 1;
}

/* NAVIGATION */
.navigation {
    display: flex;
    flex-direction: column;
    gap: 5px;
    position: relative;
    z-index: 1;
}

.nav-item {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 12px 12px;
    border-radius: 9px;
    border-left: 4px solid transparent;
    color: #3a444d;
    font-size: 12.5px;
    text-decoration: none;
    transition: background 0.2s ease, color 0.2s ease;
}

.nav-icon {
    width: 18px;
    height: 18px;
    flex-shrink: 0;
    color: #4d5861;
}

.nav-item:not(.active):hover {
    background: #f7f7f3;
    color: #245638;
}

.nav-item.active {
    background: #f3f1df;
    border-left-color: #d2a42e;
    color: #245638;
    font-weight: 600;
}

.dashboard-icon {
    fill: #1f6b3a;
    stroke: none;
}

/* FEUILLES */
.sidebar-leaves {
    position: absolute;
    left: 24px;
    bottom: 78px;
    width: 210px;
    height: 145px;
    opacity: 0.32;
    pointer-events: none;
    z-index: 0;
}

/* PIED */
.sidebar-footer {
    margin-top: auto;
    padding: 14px 6px 0;
    display: flex;
    align-items: center;
    gap: 11px;
    font-size: 11.5px;
    line-height: 1.45;
    color: #313b35;
    position: relative;
    z-index: 1;
}

.footer-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #d8aa36;
    flex-shrink: 0;
}

@media (max-width: 800px) {
    .sidebar { width: 220px; }
}

@media (max-width: 650px) {
    .sidebar { display: none; }
}
</style>