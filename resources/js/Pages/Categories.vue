<script setup>
import { ref, computed } from 'vue';
import { useForm, usePage, router } from '@inertiajs/vue3';
import Sidebar from '@/Components/Sidebar.vue';

const props = defineProps({
    categories: {
        type: Array,
        default: () => [],
    },
});

const page = usePage();
const currentUser = computed(() => page.props.auth?.user);

const search = ref('');
const showForm = ref(false);
const editingCategory = ref(null);

const form = useForm({
    name: '',
});

const filteredCategories = computed(() =>
    props.categories.filter(category =>
        category.name.toLowerCase().includes(search.value.toLowerCase())
    )
);

const totalProducts = computed(() =>
    props.categories.reduce((sum, c) => sum + Number(c.products_count || 0), 0)
);

const openCreate = () => {
    editingCategory.value = null;
    form.reset();
    form.clearErrors();
    showForm.value = true;
};

const openEdit = (category) => {
    editingCategory.value = category;
    form.name = category.name;
    form.clearErrors();
    showForm.value = true;
};

const closeForm = () => {
    showForm.value = false;
    editingCategory.value = null;
    form.reset();
    form.clearErrors();
};

const saveCategory = () => {
    const options = { onSuccess: closeForm };

    if (editingCategory.value) {
        form.put(`/categories/${editingCategory.value.id}`, options);
    } else {
        form.post('/categories', options);
    }
};

const deleteCategory = (category) => {
    if (confirm(`Voulez-vous vraiment supprimer la catégorie « ${category.name} » ?`)) {
        router.delete(`/categories/${category.id}`, { preserveScroll: true });
    }
};
</script>

<template>
    <div class="categories-layout">
        <Sidebar />

        <main class="main-content">
            <header class="topbar">
                <div>
                    <h1>Catégories</h1>
                    <p>Organisez vos produits DXN par catégorie.</p>
                </div>

                <div class="profile">
                    <div class="avatar">
                        {{ currentUser?.name?.charAt(0).toUpperCase() || 'U' }}
                    </div>
                    <div class="profile-info">
                        <strong>{{ currentUser?.name || 'Utilisateur' }}</strong>
                        <small>Gestionnaire</small>
                    </div>
                </div>
            </header>

            <section class="content">
                <div class="page-intro">
                    <div>
                        <span class="eyebrow">GESTION COMMERCIALE</span>
                        <h2>Vos catégories DXN</h2>
                        <p>Créez, modifiez et supprimez les catégories de produits.</p>
                    </div>

                    <button class="add-button" @click="openCreate">
                        <span>＋</span> Ajouter une catégorie
                    </button>
                </div>

                <div class="summary-row">
                    <div class="summary-card">
                        <div class="summary-icon">🏷️</div>
                        <div>
                            <p>Total des catégories</p>
                            <strong>{{ categories.length }}</strong>
                        </div>
                    </div>

                    <div class="summary-card">
                        <div class="summary-icon">📦</div>
                        <div>
                            <p>Produits classés</p>
                            <strong>{{ totalProducts }}</strong>
                        </div>
                    </div>
                </div>

                <!-- Message d'erreur (ex : suppression refusée) -->
                <div v-if="page.props.errors?.delete" class="alert-error">
                    {{ page.props.errors.delete }}
                </div>

                <section class="catalog-section">
                    <div class="catalog-heading">
                        <h3>Liste des catégories</h3>
                        <p>Consultez et gérez vos catégories.</p>
                    </div>

                    <div class="filters">
                        <div class="search-box">
                            <span>⌕</span>
                            <input
                                v-model="search"
                                type="search"
                                placeholder="Rechercher une catégorie..."
                            >
                        </div>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>CATÉGORIE</th>
                                    <th>PRODUITS</th>
                                    <th>ACTIONS</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr v-for="category in filteredCategories" :key="category.id">
                                    <td>
                                        <div class="category-cell">
                                            <span class="category-icon">🏷️</span>
                                            <strong>{{ category.name }}</strong>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="count-badge">
                                            {{ category.products_count }} produit(s)
                                        </span>
                                    </td>

                                    <td>
                                        <button type="button" class="edit-button" @click="openEdit(category)">
                                            ✏️ Modifier
                                        </button>
                                        <button type="button" class="delete-button" @click="deleteCategory(category)">
                                            🗑️ Supprimer
                                        </button>
                                    </td>
                                </tr>

                                <tr v-if="filteredCategories.length === 0">
                                    <td colspan="3" class="empty-state">
                                        <span>🏷️</span>
                                        <strong>Aucune catégorie trouvée</strong>
                                        <p>Ajoutez votre première catégorie ou modifiez votre recherche.</p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-footer">
                        {{ filteredCategories.length }} catégorie(s) affichée(s)
                    </div>
                </section>

                <footer>© 2026 DXN Manager — Gestion commerciale.</footer>
            </section>
        </main>

        <!-- FORMULAIRE -->
        <div v-if="showForm" class="modal-overlay" @click.self="closeForm">
            <div class="modal">
                <div class="modal-header">
                    <div>
                        <span class="eyebrow">
                            {{ editingCategory ? 'MODIFICATION' : 'NOUVELLE CATÉGORIE' }}
                        </span>
                        <h3>{{ editingCategory ? 'Modifier la catégorie' : 'Ajouter une catégorie' }}</h3>
                    </div>
                    <button class="close-button" @click="closeForm">×</button>
                </div>

                <form @submit.prevent="saveCategory">
                    <label>Nom de la catégorie *</label>
                    <input v-model="form.name" type="text" placeholder="Ex : Soins personnels" autofocus>
                    <small v-if="form.errors.name" class="error">{{ form.errors.name }}</small>

                    <div class="modal-actions">
                        <button type="button" class="cancel-button" @click="closeForm">
                            Annuler
                        </button>
                        <button type="submit" class="save-button" :disabled="form.processing">
                            {{ form.processing ? 'Enregistrement...' : (editingCategory ? 'Enregistrer les modifications' : 'Enregistrer la catégorie') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<style scoped>
* {
    box-sizing: border-box;
}

.categories-layout {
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

.topbar {
    min-height: 85px;
    padding: 17px 35px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #faf9f6;
}

.topbar h1 {
    margin: 0 0 6px;
    font-size: 25px;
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
}

.profile-info small {
    margin-top: 5px;
    color: #818b84;
    font-size: 11px;
}

.content {
    padding: 15px 35px 30px;
}

.page-intro {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin: 15px 0 25px;
}

.eyebrow {
    color: #9a792c;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1px;
}

.page-intro h2 {
    margin: 8px 0;
    font-size: 25px;
    color: #26352d;
}

.page-intro p,
.catalog-heading p {
    margin: 0;
    color: #7b857d;
    font-size: 13px;
}

.add-button,
.save-button {
    border: none;
    border-radius: 10px;
    padding: 13px 19px;
    background: #245d39;
    color: white;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
}

.add-button:hover,
.save-button:hover {
    background: #19492c;
}

.add-button span {
    font-size: 18px;
    margin-right: 5px;
}

.summary-row {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 22px;
}

.summary-card {
    display: flex;
    align-items: center;
    gap: 15px;
    width: 230px;
    padding: 17px 20px;
    border: 1px solid #e6ece5;
    border-radius: 14px;
    background: linear-gradient(130deg, white, #eaf4eb);
}

.summary-icon {
    width: 46px;
    height: 46px;
    display: grid;
    place-items: center;
    border-radius: 12px;
    background: #dcefe0;
    font-size: 22px;
}

.summary-card p {
    margin: 0 0 5px;
    color: #68736d;
    font-size: 12px;
}

.summary-card strong {
    font-size: 23px;
    color: #245638;
}

.alert-error {
    margin-bottom: 18px;
    padding: 13px 16px;
    border: 1px solid #f0dada;
    border-radius: 10px;
    background: #fff0f0;
    color: #bd3838;
    font-size: 13px;
}

.catalog-section {
    padding: 23px;
    background: white;
    border: 1px solid #e9ece8;
    border-radius: 17px;
    box-shadow: 0 3px 12px rgba(40, 55, 45, 0.025);
}

.catalog-heading h3 {
    margin: 0 0 7px;
    font-size: 18px;
}

.filters {
    display: flex;
    gap: 13px;
    margin: 22px 0;
}

.search-box {
    display: flex;
    align-items: center;
    gap: 10px;
    flex: 1;
    padding: 0 13px;
    border: 1px solid #e5e9e5;
    border-radius: 9px;
}

.search-box span {
    color: #748078;
    font-size: 22px;
}

.search-box input {
    width: 100%;
    border: none;
    outline: none;
    padding: 12px 0;
    font-size: 13px;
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
    padding: 14px 12px;
    border-bottom: 1px solid #edf0ed;
    white-space: nowrap;
}

th {
    background: #f7f8f6;
    color: #647067;
    font-size: 10px;
    letter-spacing: 0.5px;
}

td {
    color: #344139;
}

tbody tr:hover {
    background: #fafbf8;
}

.category-cell {
    display: flex;
    align-items: center;
    gap: 11px;
}

.category-icon {
    width: 40px;
    height: 40px;
    display: grid;
    place-items: center;
    border-radius: 9px;
    background: #f5f6f1;
    font-size: 18px;
}

.count-badge {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 20px;
    background: #f0f3ec;
    color: #52654e;
    font-size: 11px;
}

.edit-button {
    padding: 8px 12px;
    margin-right: 6px;
    border: 1px solid #dce9dd;
    border-radius: 8px;
    background: #edf5ed;
    color: #245d39;
    font-size: 12px;
    cursor: pointer;
}

.edit-button:hover {
    background: #dceedd;
}

.delete-button {
    padding: 8px 12px;
    border: 1px solid #f0dada;
    border-radius: 8px;
    background: #fff0f0;
    color: #bd3838;
    font-size: 12px;
    cursor: pointer;
}

.delete-button:hover {
    background: #ffe0e0;
}

.empty-state {
    padding: 40px 15px;
    text-align: center;
    white-space: normal;
}

.empty-state span,
.empty-state strong {
    display: block;
}

.empty-state span {
    margin-bottom: 10px;
    font-size: 28px;
}

.empty-state p {
    color: #879188;
    font-size: 12px;
}

.table-footer {
    padding-top: 16px;
    color: #849087;
    font-size: 11px;
}

footer {
    padding: 25px 0 10px;
    text-align: center;
    color: #77827a;
    font-size: 11px;
}

/* Fenêtre */
.modal-overlay {
    position: fixed;
    inset: 0;
    z-index: 50;
    display: grid;
    place-items: center;
    padding: 20px;
    background: rgba(25, 38, 29, 0.45);
}

.modal {
    width: 100%;
    max-width: 460px;
    padding: 25px;
    border-radius: 17px;
    background: white;
    box-shadow: 0 15px 50px rgba(0, 0, 0, 0.15);
}

.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 23px;
}

.modal-header h3 {
    margin: 7px 0 0;
    color: #26352d;
    font-size: 21px;
}

.close-button {
    border: none;
    background: none;
    color: #758078;
    font-size: 27px;
    cursor: pointer;
}

.modal form label {
    display: block;
    margin: 14px 0 7px;
    color: #3c4940;
    font-size: 12px;
    font-weight: 600;
}

.modal form input {
    width: 100%;
    padding: 11px;
    border: 1px solid #e1e7e1;
    border-radius: 8px;
    outline-color: #75a77e;
    background: white;
    font-family: inherit;
    font-size: 13px;
}

.error {
    display: block;
    margin-top: 5px;
    color: #c43d35;
    font-size: 11px;
}

.modal-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 25px;
}

.cancel-button {
    padding: 12px 17px;
    border: 1px solid #e1e6e1;
    border-radius: 9px;
    background: white;
    color: #536057;
    cursor: pointer;
}

.save-button:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

@media (max-width: 900px) {
    .content {
        padding: 15px 20px 25px;
    }

    .topbar {
        padding: 17px 20px;
    }
}

@media (max-width: 650px) {
    .page-intro {
        align-items: flex-start;
        flex-direction: column;
    }

    .profile-info {
        display: none;
    }

    .catalog-section {
        padding: 14px;
    }
}
</style>