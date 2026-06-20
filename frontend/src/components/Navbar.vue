<template>
  <nav class="navbar">
    <div class="container nav-inner">
      <router-link to="/" class="nav-brand">🛒 ShopVue</router-link>
      <div class="nav-links">
        <router-link to="/">Home</router-link>
        <router-link to="/products">Products</router-link>
        <template v-if="isAuth">
          <router-link to="/wishlist">❤️ Wishlist</router-link>
          <router-link to="/cart">
            🛒 Cart <span v-if="cartCount" class="cart-badge">{{ cartCount }}</span>
          </router-link>
          <router-link to="/orders">Orders</router-link>
          <div class="dropdown">
            <button class="btn btn-sm btn-outline">{{ user?.name }} ▾</button>
            <div class="dropdown-menu">
              <router-link to="/profile">Profile</router-link>
              <a href="#" @click.prevent="handleLogout">Logout</a>
            </div>
          </div>
        </template>
        <template v-else>
          <router-link to="/login" class="btn btn-outline btn-sm">Login</router-link>
          <router-link to="/register" class="btn btn-primary btn-sm">Register</router-link>
        </template>
      </div>
    </div>
  </nav>
</template>

<script setup>
import { computed } from 'vue'
import { useStore } from 'vuex'
import { useRouter } from 'vue-router'

const store     = useStore()
const router    = useRouter()
const isAuth    = computed(() => store.getters.isAuthenticated)
const user      = computed(() => store.getters.currentUser)
const cartCount = computed(() => store.getters.cartCount)

const handleLogout = async () => {
  await store.dispatch('logout')
  router.push('/login')
}
</script>

<style scoped>
.navbar { background: #fff; box-shadow: 0 1px 3px rgba(0,0,0,.1); position: sticky; top: 0; z-index: 100; }
.nav-inner { display: flex; align-items: center; justify-content: space-between; height: 64px; }
.nav-brand { font-size: 1.4rem; font-weight: 700; color: var(--primary); text-decoration: none; }
.nav-links { display: flex; align-items: center; gap: 16px; }
.nav-links a { color: var(--text); text-decoration: none; font-weight: 500; }
.nav-links a:hover, .nav-links a.router-link-active { color: var(--primary); }
.cart-badge { background: var(--danger); color: #fff; border-radius: 50%; padding: 1px 6px; font-size: .7rem; margin-left: 2px; }
.dropdown { position: relative; }
.dropdown-menu { display: none; position: absolute; right: 0; top: 110%; background: white; box-shadow: var(--shadow-lg); border-radius: var(--radius); min-width: 140px; padding: 8px 0; z-index: 200; }
.dropdown:hover .dropdown-menu { display: block; }
.dropdown-menu a { display: block; padding: 8px 16px; color: var(--text); text-decoration: none; }
.dropdown-menu a:hover { background: var(--bg); }
</style>