<script setup>
import { computed } from 'vue';
import AppLayout from '@/Pages/AppLayout.vue';

const props = defineProps({
    stats: {
        type: Object,
        default: () => ({
            productsCount: 128,
            stockValue: 245000,
            monthlySales: 48,
            lowStockCount: 8,
        }),
    },
    recentMovements: {
        type: Array,
        default: () => [
            { id: 1, product: 'DXN Lingzhi Coffee 3 in 1', type: 'Vente', quantity: -2, date: '10/12/2026', image: '/images/products/lingzhi-coffee.png' },
            { id: 2, product: 'DXN Spirulina', type: 'Approvisionnement', quantity: 10, date: '09/12/2026', image: '/images/products/spirulina.png' },
            { id: 3, product: 'DXN Cocozhi', type: 'Vente', quantity: -3, date: '09/12/2026', image: '/images/products/cocozhi.png' },
        ],
    },
    periodLabel: { type: String, default: 'Décembre 2026' },
});

/* Icônes SVG (tracés 24x24, style "ligne") */
const icons = {
    dashboard: ['M3 3h7v7H3z', 'M14 3h7v7h-7z', 'M14 14h7v7h-7z', 'M3 14h7v7H3z'],
    box: ['M21 8l-9-5-9 5v8l9 5 9-5V8z', 'M3 8l9 5 9-5', 'M12 13v8'],
    tag: ['M20.6 13.4l-7.2 7.2a2 2 0 0 1-2.8 0L3 13V3h10l7.6 7.6a2 2 0 0 1 0 2.8z', 'M7.5 7.5h.01'],
    cart: ['M6 6h15l-1.5 9h-12z', 'M6 6L5 3H2', 'M9 20h.01', 'M18 20h.01'],
    download: ['M12 3v12', 'M7 10l5 5 5-5', 'M4 20h16'],
    users: ['M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2', 'M10 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8z', 'M21 21v-2a4 4 0 0 0-3-3.9', 'M16 3.1a4 4 0 0 1 0 7.8'],
    chart: ['M4 20V10', 'M10 20V4', 'M16 20v-7', 'M22 20H2'],
    clock: ['M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18z', 'M12 7v5l3 2'],
    coins: ['M12 8c4.4 0 8-1.3 8-3s-3.6-3-8-3-8 1.3-8 3 3.6 3 8 3z', 'M4 5v5c0 1.7 3.6 3 8 3s8-1.3 8-3V5', 'M4 10v5c0 1.7 3.6 3 8 3s8-1.3 8-3v-5'],
    warning: ['M10.3 3.9L1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0z', 'M12 9v4', 'M12 17h.01'],
    bell: ['M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9z', 'M13.7 21a2 2 0 0 1-3.4 0'],
    calendar: ['M3 5h18v16H3z', 'M16 3v4', 'M8 3v4', 'M3 10h18'],
    chevron: ['M6 9l6 6 6-6'],
    arrow: ['M5 12h14', 'M13 6l6 6-6 6'],
};

const menuItems = [
    { icon: 'dashboard', label: 'Tableau de bord', href: '/dashboard' },
    { icon: 'box', label: 'Produits DXN', href: '/products' },
    { icon: 'tag', label: 'Catégories', href: '/categories' },
    { icon: 'cart', label: 'Ventes', href: '/sales' },
    { icon: 'download', label: 'Approvisionnement', href: '/supplies' },
    { icon: 'users', label: 'Clients', href: '/clients' },
    { icon: 'chart', label: 'Rapports', href: '/reports' },
    { icon: 'clock', label: 'Historique', href: '/history' },
];


const statistics = computed(() => [
    {
        title: 'Produits disponibles',
        value: props.stats.totalProducts,
        icon: 'box',
        color: 'green'
    },
    {
        title: 'Valeur du stock',
        value: Number(props.stats.stockValue || 0).toLocaleString('fr-FR') + ' DA',
        icon: 'coins',
        color: 'blue'
    },
    {
        title: 'Ventes du mois',
        value: '—',
        icon: 'cart',
        color: 'purple'
    },
    {
        title: 'Stock faible',
        value: String(props.stats.lowStock).padStart(2, '0'),
        icon: 'warning',
        color: 'orange'
    },
]);


const formattedMovements = computed(() =>
    props.recentMovements.map((movement, index) => ({
        ...movement,
        id: movement.id ?? index,
        isSale: movement.type === 'Vente',
        formattedQuantity: Number(movement.quantity) > 0 ? '+' + movement.quantity : String(movement.quantity),
    }))
);

const hideImage = (e) => { e.target.style.visibility = 'hidden'; };
</script>


<template>
    <AppLayout
        title="Tableau de bord"
        subtitle="Bienvenue dans votre espace de gestion DXN."
    >
        <!-- BANNIERE -->
        <div class="welcome-banner">
            <div class="welcome-text">
                <span class="welcome-label">ESPACE DE GESTION DXN</span>
                <h2>Bienvenue sur DXN Manager 👋</h2>
                <p>Gérez vos produits, vos ventes et votre stock depuis un seul espace.</p>
            </div>

            <img
                class="banner-image"
                src="/images/dxn-banner.png"
                alt="Produits DXN"
                @error="hideImage"
            >
        </div>

        <!-- TITRE -->
        <div class="section-title">
            <div>
                <h3>Vue générale</h3>
                <p>Suivez les indicateurs de votre activité.</p>
            </div>

            <div class="period-label">
                <svg class="small-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path v-for="(d, i) in icons.calendar" :key="i" :d="d" />
                </svg>
                {{ periodLabel }}
                <svg class="small-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path :d="icons.chevron[0]" />
                </svg>
            </div>
        </div>

        <!-- STATISTIQUES -->
        <div class="statistics">
            <div v-for="stat in statistics" :key="stat.title" class="stat-card" :class="stat.color">
                <div class="stat-content">
                    <div class="stat-icon">
                        <svg viewBox="0 0 24 24" fill="currentColor">
                            <template v-if="stat.icon === 'box'">
                                <path d="M12 2l9 4.5-9 4.5-9-4.5zM2 8l9 4.5V22l-9-4.5zM22 8l-9 4.5V22l9-4.5z" />
                                <path d="M7 4.5l9 4.5v4" fill="none" stroke="#dcefe0" stroke-width="1.5" />
                            </template>

                            <template v-else-if="stat.icon === 'coins'">
                                <ellipse cx="15" cy="5" rx="7" ry="3" />
                                <path d="M8 7c2 3 12 3 14 0v3c-2 3-12 3-14 0zM8 12c2 3 12 3 14 0v3c-2 3-12 3-14 0z" />
                                <ellipse cx="8" cy="14" rx="6" ry="2.5" />
                                <path d="M2 16c2 2.7 10 2.7 12 0v3c-2 3-10 3-12 0z" />
                            </template>

                            <template v-else-if="stat.icon === 'cart'">
                                <path d="M1 2h4l1 3h17l-3 10H7L4 4H1z" />
                                <circle cx="9" cy="20" r="2" />
                                <circle cx="18" cy="20" r="2" />
                            </template>

                            <template v-else>
                                <path d="M10.3 3.5a2 2 0 0 1 3.4 0l9 15a2 2 0 0 1-1.7 3H3a2 2 0 0 1-1.7-3z" />
                                <path d="M12 9v5M12 17.5h.01" stroke="#fff" stroke-width="2.4" stroke-linecap="round" />
                            </template>
                        </svg>
                    </div>

                    <div class="stat-information">
                        <p>{{ stat.title }}</p>
                        <h2>{{ stat.value }}</h2>
                    </div>
                </div>

                <div class="stat-bottom">
                    <span class="stat-arrow">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path v-for="(d, i) in icons.arrow" :key="i" :d="d" />
                        </svg>
                    </span>
                </div>
            </div>
        </div>

        <!-- MOUVEMENTS -->
        <section class="table-section">
            <div class="section-heading">
                <div class="table-title">
                    <span class="title-decoration"></span>
                    <div>
                        <h3>Derniers mouvements</h3>
                        <p>Suivi des entrées et des ventes de produits DXN.</p>
                    </div>
                </div>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th>Opération</th>
                            <th>Quantité</th>
                            <th>Date</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr v-for="movement in formattedMovements" :key="movement.id">
                            <td class="product-name">
                                <span class="product-icon">
                                    <img
                                        v-if="movement.image"
                                        :src="movement.image"
                                        :alt="movement.product"
                                        @error="hideImage"
                                    >
                                </span>
                                {{ movement.product }}
                            </td>

                            <td>
                                <span
                                    class="movement-type"
                                    :class="movement.isSale ? 'sale' : 'supply'"
                                >
                                    {{ movement.type }}
                                </span>
                            </td>

                            <td
                                class="quantity"
                                :class="movement.isSale ? 'negative' : 'positive'"
                            >
                                {{ movement.formattedQuantity }}
                            </td>

                            <td class="date-cell">{{ movement.date }}</td>
                        </tr>

                        <tr v-if="formattedMovements.length === 0">
                            <td colspan="4" class="empty-state">
                                Aucun mouvement enregistré pour le moment.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>
    </AppLayout>
</template>



<style scoped>
* {
    box-sizing: border-box;
}

/* BANNIERE */
.welcome-banner {
    min-height: 165px;
    background: linear-gradient(90deg, #fbf6e8, #fcf8ec 55%, #f8f5e6);
    border: 1px solid #eee5ce;
    border-radius: 16px;
    padding: 20px 28px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: relative;
    overflow: hidden;
    margin-bottom: 28px;
}

.welcome-text {
    position: relative;
    z-index: 1;
}

.welcome-label {
    display: inline-block;
    background: #dba92f;
    color: #fff;
    padding: 5px 13px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.6px;
}

.welcome-banner h2 {
    margin: 12px 0 8px;
    font-size: 26px;
    color: #151a17;
}

.welcome-banner p {
    color: #333b35;
    font-size: 14px;
    margin: 0;
    line-height: 1.5;
    max-width: 330px;
}

.banner-image {
    position: absolute;
    right: 0;
    top: 0;
    width: 58%;
    max-width: 580px;
    height: 100%;
    object-fit: cover;
    object-position: center;
    -webkit-mask-image: linear-gradient(90deg, transparent, #000 18%);
    mask-image: linear-gradient(90deg, transparent, #000 18%);
}

/* SECTION TITLE */
.section-title {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 18px;
}

.section-title h3 {
    margin: 0 0 6px;
    font-size: 19px;
    color: #27352d;
}

.section-title p {
    margin: 0;
    color: #67746b;
    font-size: 13px;
}

.period-label {
    display: flex;
    align-items: center;
    gap: 10px;
    background: #fff;
    border: 1px solid #e9e9e5;
    padding: 11px 14px;
    border-radius: 25px;
    font-size: 12px;
    color: #3d4841;
}

.small-icon {
    width: 15px;
    height: 15px;
}

/* STATISTIQUES */
.statistics {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 17px;
    margin-bottom: 24px;
}

.stat-card {
    min-height: 125px;
    background: #fff;
    padding: 20px;
    border-radius: 16px;
    border: 1px solid #e9ece8;
    position: relative;
    overflow: hidden;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 7px 20px rgba(40, 55, 45, 0.07);
}

.stat-card.green {
    background: #fff;
    --wave: #e8f3e9;
}

.stat-card.blue {
    background: #fff;
    --wave: #e5f0fe;
}

.stat-card.purple {
    background: #fff;
    --wave: #f0e8fd;
}

.stat-card.orange {
    background: #fff;
    --wave: #fdf0dc;
}

.stat-card::after {
    content: '';
    position: absolute;
    left: 0;
    bottom: 0;
    width: 100%;
    height: 65%;
    background: var(--wave);
    -webkit-mask: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 60' preserveAspectRatio='none'%3E%3Cpath d='M0 22C18 18 28 46 48 42S76 4 100 2V60H0Z'/%3E%3C/svg%3E") center / 100% 100% no-repeat;
    mask: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 60' preserveAspectRatio='none'%3E%3Cpath d='M0 22C18 18 28 46 48 42S76 4 100 2V60H0Z'/%3E%3C/svg%3E") center / 100% 100% no-repeat;
}

.stat-content {
    display: flex;
    align-items: center;
    gap: 13px;
    position: relative;
    z-index: 1;
}

.stat-icon {
    width: 65px;
    height: 65px;
    border-radius: 50%;
    display: grid;
    place-items: center;
    flex-shrink: 0;
}

.stat-icon svg {
    width: 34px;
    height: 34px;
}

.stat-information p {
    margin: 0 0 8px;
    color: #4e5a52;
    font-size: 12px;
}

.stat-information h2 {
    margin: 0;
    font-size: clamp(18px, 1.6vw, 24px);
    color: #202c24;
    font-weight: 700;
    white-space: nowrap !important;
    overflow-wrap: anywhere;
}

.stat-bottom {
    position: absolute;
    right: 15px;
    bottom: 12px;
    z-index: 1;
}

.stat-arrow {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: grid;
    place-items: center;
    background: rgba(255, 255, 255, 0.8);
}

.stat-arrow svg {
    width: 15px;
    height: 15px;
}

.green .stat-icon {
    background: #dcefe0;
    color: #14592f;
}

.green .stat-arrow {
    color: #23613a;
    background: #d5ead9;
}

.blue .stat-icon {
    background: #dcecff;
    color: #0b3d7a;
}

.blue .stat-arrow {
    color: #235c93;
    background: #d3e5fd;
}

.purple .stat-icon {
    background: #e9dcfa;
    color: #3b1e9c;
}

.purple .stat-arrow {
    color: #6844a0;
    background: #e4d6fb;
}

.orange .stat-icon {
    background: #ffe3c6;
    color: #c97a00;
}

.orange .stat-arrow {
    color: #a36a24;
    background: #fbe3bd;
}

/* TABLEAU DES MOUVEMENTS */
.table-section {
    background: #fff;
    padding: 23px;
    border: 1px solid #e9ece8;
    border-radius: 17px;
    box-shadow: 0 3px 12px rgba(40, 55, 45, 0.025);
}

.section-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.table-title {
    display: flex;
    align-items: flex-start;
    gap: 12px;
}

.title-decoration {
    width: 6px;
    height: 32px;
    border-radius: 5px;
    background: #d9a72e;
}

.section-heading h3 {
    margin: 0 0 7px;
    font-size: 18px;
    color: #29372e;
}

.section-heading p {
    color: #748078;
    font-size: 12px;
    margin: 0;
}

.demo-label {
    background: #fbf0d9;
    color: #876326;
    padding: 9px 14px;
    border-radius: 20px;
    font-size: 11px;
}

.table-container {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
    font-size: 13px;
}

th,
td {
    padding: 13px 12px;
    border-bottom: 1px solid #edf0ed;
    white-space: nowrap;
}

th {
    color: #515c55;
    background: #f7f8f6;
    font-weight: 600;
    font-size: 12px;
}

td {
    color: #344139;
}

tbody tr:last-child td {
    border-bottom: none;
}

tbody tr:hover {
    background: #fafbf8;
}

.product-name {
    font-weight: 600;
}

.product-icon {
    display: inline-grid;
    place-items: center;
    width: 30px;
    height: 30px;
    margin-right: 8px;
    background: #f4f5ef;
    border-radius: 7px;
    vertical-align: middle;
    overflow: hidden;
}

.product-icon img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.movement-type {
    display: inline-block;
    padding: 6px 11px;
    border-radius: 20px;
    font-size: 11px;
}

.sale {
    color: #bc3f37;
    background: #ffeded;
}

.supply {
    color: #237b39;
    background: #e7f5e8;
}

.quantity {
    font-weight: 600;
}

.positive {
    color: #23813b;
}

.negative {
    color: #d13d35;
}

.date-cell {
    color: #5d6961;
    font-size: 12px;
}

.empty-state {
    text-align: center;
    color: #929b94;
    padding: 30px;
}

/* RESPONSIVE */
@media (max-width: 1150px) {
    .statistics {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 900px) {
    .banner-image {
        width: 42%;
    }
}

@media (max-width: 650px) {
    .welcome-banner {
        padding: 22px;
        min-height: 170px;
    }

    .welcome-banner h2 {
        font-size: 20px;
    }

    .banner-image {
        display: none;
    }

    .statistics {
        grid-template-columns: 1fr;
    }

    .section-title {
        align-items: flex-start;
        gap: 12px;
    }

    .period-label {
        font-size: 10px;
    }

    .section-heading {
        align-items: flex-start;
        flex-direction: column;
        gap: 12px;
    }

    .table-section {
        padding: 15px;
    }
}
</style>
