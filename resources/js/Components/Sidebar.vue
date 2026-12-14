<script setup>
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();

/* Icônes SVG (tracés 24x24, style "ligne") */
const icons = {
    box: [
        'M12 2.5l8.5 4.5v10L12 21.5 3.5 17V7L12 2.5z',
        'M3.5 7L12 11.5 20.5 7',
        'M12 11.5v10',
    ],
    list: [
        'M9 6h11', 'M9 12h11', 'M9 18h11',
        'M4 6h.8', 'M4 12h.8', 'M4 18h.8',
    ],
    cart: [
        'M2.5 3h2.2l2.4 11.4a2 2 0 0 0 2 1.6h8.8a2 2 0 0 0 2-1.6L21 7H5.4',
        'M9 20.5h.01',
        'M18 20.5h.01',
    ],
    supply: [
        'M8 7V5.5A1.5 1.5 0 0 1 9.5 4h5A1.5 1.5 0 0 1 16 5.5V7',
        'M4.5 7h15A1.5 1.5 0 0 1 21 8.5v10a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 18.5v-10A1.5 1.5 0 0 1 4.5 7z',
        'M9 16v-3', 'M12 16v-5', 'M15 16v-2',
    ],
    users: [
        'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2',
        'M9 3a4 4 0 1 0 0 8 4 4 0 0 0 0-8z',
        'M22 21v-2a4 4 0 0 0-3-3.87',
        'M16 3.13a4 4 0 0 1 0 7.75',
    ],
    report: [
        'M5 3h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2z',
        'M8 17v-4', 'M12 17V8', 'M16 17v-6',
    ],
    history: [
        'M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8',
        'M3 3v5h5',
        'M12 7v5l3.5 2',
    ],
};

const menuItems = [
    { icon: 'dashboard', label: 'Tableau de bord', href: '/dashboard' },
    { icon: 'box', label: 'Produits DXN', href: '/products' },
    { icon: 'list', label: 'Catégories', href: '/categories' },
    { icon: 'cart', label: 'Ventes', href: '/sales' },
    { icon: 'supply', label: 'Approvisionnement', href: '/supplies' },
    { icon: 'users', label: 'Clients', href: '/clients' },
    { icon: 'report', label: 'Rapports', href: '/reports' },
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
                    <rect x="3" y="3" width="8" height="8" rx="1.8" />
                    <rect x="13" y="3" width="8" height="8" rx="1.8" />
                    <rect x="3" y="13" width="8" height="8" rx="1.8" />
                    <rect x="13" y="13" width="8" height="8" rx="1.8" />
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
            <path d="M110 150 C110 118 108 96 104 72" stroke="#8fb88f" stroke-width="3" stroke-linecap="round" />
            <path d="M108 112 C96 104 84 98 70 96" stroke="#8fb88f" stroke-width="2.5" stroke-linecap="round" />
            <path d="M109 100 C122 92 134 86 148 84" stroke="#8fb88f" stroke-width="2.5" stroke-linecap="round" />

            <path d="M104 72 C74 66 52 44 48 14 C80 14 102 38 104 72 Z" fill="#9cc79c" />
            <path d="M104 72 C90 52 72 32 48 14" stroke="#c9e0c9" stroke-width="1.5" />

            <path d="M104 72 C128 60 150 38 156 8 C124 12 104 40 104 72 Z" fill="#b2d4b2" />
            <path d="M104 72 C120 50 138 28 156 8" stroke="#dcecdc" stroke-width="1.5" />

            <path d="M70 96 C52 98 36 88 28 70 C48 66 64 76 70 96 Z" fill="#a9cfa9" />
            <path d="M148 84 C166 84 182 72 190 52 C170 50 152 62 148 84 Z" fill="#a4cba4" />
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
    width: 255px;
    min-height: 100vh;
    flex-shrink: 0;
    background: #ffffff;
    padding: 24px 8px 20px;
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
    align-items: flex-start;
    padding-left: 18px;
    margin-bottom: 26px;
    position: relative;
    z-index: 1;
}

.brand-logo {
    width: 86px;
    height: auto;
    margin-bottom: 8px;
    object-fit: contain;
}

.brand h2 {
    margin: 0 0 3px;
    font-size: 17px;
    font-weight: 700;
    color: #1d2620;
}

.brand small {
    font-size: 12px;
    color: #3c4349;
}

/* TITRE MENU */
.menu-title {
    margin: 0 0 12px 18px;
    font-size: 10px;
    letter-spacing: 0.5px;
    color: #8d949a;
    position: relative;
    z-index: 1;
}

/* NAVIGATION */
.navigation {
    display: flex;
    flex-direction: column;
    gap: 4px;
    position: relative;
    z-index: 1;
}

.nav-item {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 12px 14px;
    border-radius: 14px;
    border-left: 4px solid transparent;
    color: #1f2327;
    font-size: 13px;
    text-decoration: none;
    transition: background 0.2s ease, color 0.2s ease;
}

.nav-icon {
    width: 20px;
    height: 20px;
    flex-shrink: 0;
    color: #2b3035;
}

.nav-item:not(.active):hover {
    background: #f7f7f3;
    color: #245638;
}

.nav-item.active {
    background: #f4efd3;
    border-left-color: #d6a62f;
    color: #1d4d31;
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
    padding: 14px 6px 0 18px;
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