<script setup>
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import Sidebar from '@/Components/Sidebar.vue';

defineProps({
    title: {
        type: String,
        default: '',
    },
    subtitle: {
        type: String,
        default: '',
    },
});

const page = usePage();
const currentUser = computed(() => page.props.auth?.user);
</script>

<template>
    <div class="app-layout">

        <!-- SIDEBAR (une seule fois pour toutes les pages) -->
        <Sidebar />

        <main class="main-content">

            <!-- BARRE DU HAUT -->
            <header class="topbar">
                <div class="page-heading">
                    <h1>{{ title }}</h1>
                    <p v-if="subtitle">{{ subtitle }}</p>
                </div>

                <div class="profile">
                    <div class="avatar">
                        {{ currentUser?.name?.charAt(0).toUpperCase() || 'U' }}
                    </div>

                    <div class="profile-info">
                        <strong>{{ currentUser?.name || 'Utilisateur' }}</strong>
                        <small>Gestionnaire</small>
                    </div>

                    <svg class="profile-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M6 9l6 6 6-6" />
                    </svg>

                    <div class="notification">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                             stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9z" />
                            <path d="M13.7 21a2 2 0 0 1-3.4 0" />
                        </svg>
                        <span class="notification-dot"></span>
                    </div>
                </div>
            </header>

            <!-- CONTENU DE CHAQUE PAGE -->
            <section class="content">
                <slot />

                <footer>
                    © 2026 DXN Manager — Gestion de stock et des ventes.
                </footer>
            </section>

        </main>
    </div>
</template>

<style scoped>
* {
    box-sizing: border-box;
}

.app-layout {
    display: flex;
    min-height: 100vh;
    background: #faf9f6;
    color: #26352d;
    font-family: 'Inter', Arial, sans-serif;
}

.main-content {
    flex: 1;
    min-width: 0;
}

/* BARRE DU HAUT */
.topbar {
    min-height: 95px;
    background: #ffffff;
    padding: 20px 35px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #eeece7;
}

.topbar h1 {
    margin: 0 0 7px;
    font-size: 27px;
    color: #222d26;
}

.topbar p {
    margin: 0;
    color: #68736d;
    font-size: 13px;
}

.profile {
    display: flex;
    align-items: center;
    gap: 12px;
}

.avatar {
    width: 43px;
    height: 43px;
    border-radius: 50%;
    display: grid;
    place-items: center;
    background: #e3efe5;
    color: #245638;
    font-size: 18px;
    font-weight: bold;
}

.profile-info strong,
.profile-info small {
    display: block;
}

.profile-info strong {
    font-size: 13px;
    color: #29352e;
}

.profile-info small {
    margin-top: 5px;
    color: #818b84;
    font-size: 11px;
}

.profile-arrow {
    width: 16px;
    height: 16px;
    color: #778179;
}

.notification {
    position: relative;
    margin-left: 12px;
    width: 24px;
    height: 24px;
    color: #36423a;
}

.notification svg {
    width: 100%;
    height: 100%;
}

.notification-dot {
    position: absolute;
    top: -2px;
    right: -1px;
    width: 9px;
    height: 9px;
    background: #e5483d;
    border: 2px solid #ffffff;
    border-radius: 50%;
}

/* CONTENU */
.content {
    padding: 25px 35px;
}

footer {
    text-align: center;
    color: #77827a;
    font-size: 11px;
    padding: 27px 0 10px;
}

/* RESPONSIVE */
@media (max-width: 1150px) {
    .content {
        padding: 25px;
    }
}

@media (max-width: 800px) {
    .topbar {
        padding: 20px;
    }
}

@media (max-width: 650px) {
    .app-layout {
        flex-direction: column;
    }

    .topbar {
        padding: 18px;
    }

    .topbar h1 {
        font-size: 21px;
    }

    .profile-info,
    .profile-arrow,
    .notification {
        display: none;
    }

    .content {
        padding: 18px;
    }
}
</style>