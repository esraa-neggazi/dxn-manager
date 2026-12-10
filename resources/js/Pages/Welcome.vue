<template>
    <main class="welcome">
        <section class="welcome-card">
            <div class="logo">S</div>

            <p class="subtitle">GESTION INTELLIGENTE DES STOCKS</p>

            <h1>Bienvenue sur StockFlow</h1>

            <p class="description">
                Gérez vos produits, suivez vos stocks et
                simplifiez la gestion de votre activité.
            </p>

            <div class="status">
                <span class="status-dot"></span>
                Votre plateforme est en préparation
            </div>
        </section>
    </main>
</template>

<style scoped>
.welcome {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 30px;
    background: #f4f6fb;
    font-family: Arial, sans-serif;
}

.welcome-card {
    max-width: 650px;
    width: 100%;
    padding: 60px 40px;
    text-align: center;
    background: white;
    border-radius: 20px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.06);
}

.logo {
    width: 65px;
    height: 65px;
    margin: 0 auto 30px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 16px;
    background: #2563eb;
    color: white;
    font-size: 32px;
    font-weight: bold;
}

.subtitle {
    color: #2563eb;
    font-size: 12px;
    font-weight: bold;
    letter-spacing: 2px;
}

h1 {
    margin: 18px 0;
    color: #172033;
    font-size: 36px;
}

.description {
    color: #64748b;
    line-height: 1.8;
}

.status {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    margin-top: 30px;
    padding: 12px 18px;
    border-radius: 30px;
    background: #eff6ff;
    color: #2563eb;
    font-size: 13px;
}

.status-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #2563eb;
}
</style>