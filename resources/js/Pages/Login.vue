<script setup>
import { useForm } from '@inertiajs/vue3';

const form = useForm({ email: '', password: '' });

const submit = () => {
    form.post('/login', { onFinish: () => form.reset('password') });
};
</script>

<template>
    <main>
        <form @submit.prevent="submit">
            <h1>DXN Manager</h1>

            <label for="email">Email</label>
            <input id="email" v-model="form.email" type="email" required>

            <label for="password">Mot de passe</label>
            <input id="password" v-model="form.password" type="password" required>

            <p v-if="form.errors.email">{{ form.errors.email }}</p>

            <button type="submit" :disabled="form.processing">Se connecter</button>
        </form>
    </main>
</template>

<style scoped>
main { min-height: 100vh; display: grid; place-items: center; background: #faf9f6; }
form { width: min(360px, 90%); display: grid; gap: 10px; background: #fff; padding: 32px; border: 1px solid #e9ece8; border-radius: 16px; }
h1 { margin: 0 0 12px; text-align: center; font-size: 24px; color: #245638; }
label { font-size: 13px; color: #4e5a52; }
input { padding: 11px; border: 1px solid #dde2dd; border-radius: 10px; }
button { margin-top: 10px; padding: 12px; border: 0; border-radius: 10px; background: #245638; color: #fff; cursor: pointer; }
p { margin: 0; color: #bc3f37; font-size: 13px; }
</style>