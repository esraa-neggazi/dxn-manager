
<script setup>
import { ref, computed } from 'vue';
import { useForm, usePage } from '@inertiajs/vue3';
import Sidebar from '@/Components/Sidebar.vue';

const props = defineProps({
    products: {
        type: Array,
        default: () => [],
    },
    categories: {
        type: Array,
        default: () => [],
    },
});

const page = usePage();
const currentUser = computed(() => page.props.auth?.user);

const categoryName = (product) => {
    const found = props.categories.find(
        category => String(category.id) === String(product.category_id)
    );

    return found?.name || 'Non définie';
};

const search = ref('');
const selectedCategory = ref('');
const showForm = ref(false);
const editingProduct = ref(null);
const form = useForm({
    name: '',
    category_id: '',
    price: '',
    stock: '',
    description: '',
    image: null,
});


const filteredProducts = computed(() => {
    return props.products.filter(product => {
        const matchesSearch = product.name
            .toLowerCase()
            .includes(search.value.toLowerCase());

        const matchesCategory = !selectedCategory.value ||
            String(
                product.category_id
                ?? props.categories.find(category => category.name === product.category)?.id
            ) === String(selectedCategory.value)

        return matchesSearch && matchesCategory;
    });
});

const imageUrl = (path) => {
    if (!path) return null;

    if (path.startsWith('images/')) {
        return '/' + path;
    }

    return '/storage/' + path;
};

const formatPrice = (price) => {
    return Number(price || 0).toLocaleString('fr-FR') + ' DA';
};

const chooseImage = (event) => {
    form.image = event.target.files[0] || null;
};

const addProduct = () => {
    if (editingProduct.value) {
        form
            .transform(data => ({
                ...data,
                _method: 'put',
            }))
            .post(`/products/${editingProduct.value.id}`, {
                forceFormData: true,
                onSuccess: () => {
                    showForm.value = false;
                    editingProduct.value = null;
                    form.reset();
                },
            });
    } else {
        form.post('/products', {
            forceFormData: true,
            onSuccess: () => {
                showForm.value = false;
                form.reset();
            },
        });
    }
};
const editProduct = (product) => {
    editingProduct.value = product;

    form.name = product.name;
    form.category_id = product.category_id
    || props.categories.find(category => category.name === product.category)?.id
    || '';
    form.price = product.price;
    form.stock = product.stock;
    form.description = product.description || '';
    form.image = null;

    showForm.value = true;
};
const deleteProduct = (product) => {
    const confirmation = confirm(
        `Voulez-vous vraiment supprimer ${product.name} ?`
    );

    if (confirmation) {
        form.delete(`/products/${product.id}`);
    }
};

</script>

<template>
    <div class="products-layout">
        <Sidebar />

        <main class="main-content">
            <header class="topbar">
                <div>
                    <h1>Produits DXN</h1>
                    <p>Gérez votre catalogue de produits.</p>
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
                        <h2>Votre catalogue DXN</h2>
                        <p>Retrouvez et gérez tous vos produits.</p>
                    </div>

                    <button class="add-button" @click="showForm = true">
                        <span>＋</span> Ajouter un produit
                    </button>
                </div>

                <div class="summary-card">
                    <div class="summary-icon">📦</div>
                    <div>
                        <p>Total des produits</p>
                        <strong>{{ products.length }}</strong>
                    </div>
                </div>

                <section class="catalog-section">
                    <div class="catalog-heading">
                        <div>
                            <h3>Liste des produits</h3>
                            <p>Consultez les informations de votre catalogue.</p>
                        </div>
                    </div>

                    <div class="filters">
                        <div class="search-box">
                            <span>⌕</span>
                            <input
                                v-model="search"
                                type="search"
                                placeholder="Rechercher un produit..."
                            >
                        </div>

                        <select v-model="selectedCategory">
                            <option value="">Toutes les catégories</option>
                            <option
                                v-for="category in props.categories"
                                :key="category.id"
                                :value="String(category.id)"
                            >
                                {{ category.name }}
                            </option>
                        </select>
                    </div>

                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>PRODUIT</th>
                                    <th>CATÉGORIE</th>
                                    <th>PRIX</th>
                                    <th>STOCK</th>
                                    <th>DESCRIPTION</th>
                                    <th>ACTIONS</th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr
                                    v-for="product in filteredProducts"
                                    :key="product.id"
                                >
                                    <td>
                                        <div class="product-cell">
                                            <div class="product-image">
                                                <img
                                                    v-if="product.image_path"
                                                    :src="imageUrl(product.image_path)"
                                                    :alt="product.name"
                                                >
                                                <span v-else>📦</span>
                                            </div>
                                            <strong>{{ product.name }}</strong>
                                        </div>
                                    </td>

                                    <td>
                                        <span class="category-badge">
                                            {{ categoryName(product) }}
                                        </span>
                                    </td>

                                    <td class="price">
                                        {{ formatPrice(product.price) }}
                                    </td>

                                    <td>
                                        <span
                                            class="stock-badge"
                                            :class="Number(product.stock) <= 5 ? 'low-stock' : 'available'"
                                        >
                                            {{ product.stock }} unités
                                        </span>
                                    </td>

                                    <td class="description">
                                        {{ product.description || '—' }}
                                    </td>
                                    <td>
                                        <button
                                            type="button"
                                            class="edit-button"
                                            @click="editProduct(product)"
                                        >
                                            ✏️ Modifier
                                        </button>
                                        <button
                                            type="button"
                                            class="delete-button"
                                            @click="deleteProduct(product)"
                                        >
                                            🗑️ Supprimer
                                        </button>
                                    </td>
                                </tr>

                                <tr v-if="filteredProducts.length === 0">
                                    <td colspan="6" class="empty-state">
                                        <span>📦</span>
                                        <strong>Aucun produit trouvé</strong>
                                        <p>Ajoutez votre premier produit ou modifiez votre recherche.</p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="table-footer">
                        {{ filteredProducts.length }} produit(s) affiché(s)
                    </div>
                </section>

                <footer>
                    © 2026 DXN Manager — Gestion commerciale.
                </footer>
            </section>
        </main>

        <!-- FORMULAIRE D'AJOUT -->
        <div v-if="showForm" class="modal-overlay" @click.self="showForm = false">
            <div class="modal">
                <div class="modal-header">
                    <div>
                        <span class="eyebrow">NOUVEAU PRODUIT</span>
                        <h3>{{ editingProduct ? 'Modifier le produit' : 'Ajouter un produit' }}</h3>
                    </div>
                    <button class="close-button" @click="showForm = false">×</button>
                </div>

                <form @submit.prevent="addProduct">
                    <label>Nom du produit *</label>
                    <input v-model="form.name" type="text" placeholder="Ex : DXN Cocozhi">
                    <small v-if="form.errors.name" class="error">{{ form.errors.name }}</small>
                    <label>Catégorie *</label>

                    <select v-model="form.category_id">
                        <option value="">Choisir une catégorie</option>
                        <option
                            v-for="category in props.categories"
                            :key="category.id"
                            :value="category.id"
                        >
                            {{ category.name }}
                        </option>
                    </select>

                    <small v-if="form.errors.category" class="error">
                        {{ form.errors.category }}
                    </small>

                    <div class="form-row">
                        <div>
                            <label>Prix (DA) *</label>
                            <input v-model="form.price" type="number" min="0" step="0.01">
                            <small v-if="form.errors.price" class="error">{{ form.errors.price }}</small>
                        </div>

                        <div>
                            <label>Quantité en stock *</label>
                            <input v-model="form.stock" type="number" min="0">
                            <small v-if="form.errors.stock" class="error">{{ form.errors.stock }}</small>
                        </div>
                    </div>

                    <label>Description</label>
                    <textarea v-model="form.description" rows="3" placeholder="Description du produit..."></textarea>

                    <label>Photo du produit</label>
                    <input type="file" accept="image/*" @change="chooseImage">
                    <small v-if="form.errors.image" class="error">{{ form.errors.image }}</small>

                    <div class="modal-actions">
                        <button type="button" class="cancel-button" @click="showForm = false">
                            Annuler
                        </button>
                        <button type="submit" class="save-button" :disabled="form.processing">
                            {{ form.processing ? 'Enregistrement...' : (editingProduct ? 'Enregistrer les modifications' : 'Enregistrer le produit') }}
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

.products-layout {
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

.summary-card {
    display: flex;
    align-items: center;
    gap: 15px;
    width: 230px;
    padding: 17px 20px;
    margin-bottom: 22px;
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


.modal form select {
    width: 100%;
    padding: 11px;
    border: 1px solid #e1e7e1;
    border-radius: 8px;
    outline-color: #75a77e;
    background: white;
    color: #3c4940;
    font-family: inherit;
    font-size: 13px;
    cursor: pointer;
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

.filters select {
    min-width: 190px;
    padding: 11px;
    border: 1px solid #e5e9e5;
    border-radius: 9px;
    background: white;
    color: #46534a;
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

.product-cell {
    display: flex;
    align-items: center;
    gap: 11px;
}

.product-image {
    width: 48px;
    height: 48px;
    display: grid;
    place-items: center;
    overflow: hidden;
    border-radius: 9px;
    background: #f5f6f1;
    font-size: 20px;
}

.product-image img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

.category-badge,
.stock-badge {
    display: inline-block;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 11px;
}

.category-badge {
    background: #f0f3ec;
    color: #52654e;
}

.available {
    background: #e7f5e8;
    color: #237b39;
}

.low-stock {
    background: #fff0e3;
    color: #bd7027;
}

.price {
    font-weight: 600;
}

.description {
    max-width: 190px;
    overflow: hidden;
    text-overflow: ellipsis;
}

.edit-button {
    padding: 8px 12px;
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

/* Fenêtre d'ajout */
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
    max-width: 520px;
    max-height: 90vh;
    overflow-y: auto;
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

.modal form input:not([type="file"]),
.modal form textarea,
.modal form input[type="file"] {
    width: 100%;
    padding: 11px;
    border: 1px solid #e1e7e1;
    border-radius: 8px;
    outline-color: #75a77e;
    background: white;
    font-family: inherit;
    font-size: 13px;
}

.modal form input[type="file"] {
    font-size: 12px;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 13px;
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

    .filters {
        flex-direction: column;
    }

    .filters select {
        width: 100%;
    }

    .profile-info {
        display: none;
    }

    .catalog-section {
        padding: 14px;
    }
}
</style>
