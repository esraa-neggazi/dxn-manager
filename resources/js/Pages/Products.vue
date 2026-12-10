
<script setup>
import { ref } from 'vue';

const products = ref([
    {
        id: 1,
        name: 'DXN Lingzhi Coffee 3 in 1',
        category: 'Café',
        price: 1200,
        stock: 25,
    },
    {
        id: 2,
        name: 'DXN Spirulina',
        category: 'Compléments',
        price: 2500,
        stock: 12,
    },
    {
        id: 3,
        name: 'DXN Cocozhi',
        category: 'Boissons',
        price: 1500,
        stock: 8,
    },
]);
</script>

<template>
    <div class="products-page">
        <h1>Gestion des produits DXN</h1>
        <p>Gérez votre catalogue de produits.</p>

        <table>
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Catégorie</th>
                    <th>Prix (DA)</th>
                    <th>Stock</th>
                </tr>
            </thead>

            <tbody>
                <tr v-for="product in products" :key="product.id">
                    <td>{{ product.name }}</td>
                    <td>{{ product.category }}</td>
                    <td>{{ product.price }} DA</td>
                    <td>{{ product.stock }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</template>

<style scoped>
.products-page {
    padding: 30px;
}

h1 {
    font-size: 28px;
    font-weight: bold;
    color: #263238;
}

p {
    color: #777;
    margin-top: 10px;
    margin-bottom: 25px;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: white;
}

th, td {
    padding: 15px;
    text-align: left;
    border-bottom: 1px solid #eee;
}

th {
    background: #f5f5f5;
    color: #333;
}
</style>
