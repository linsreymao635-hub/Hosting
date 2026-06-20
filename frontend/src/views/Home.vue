<template>
  <div>
    <section class="hero">
      <div class="container">
        <h1>Welcome to ShopVue</h1>
        <p>Discover amazing products at great prices</p>
        <router-link to="/products" class="btn btn-lg" style="background:#fff; color:var(--primary)">Shop Now →</router-link>
      </div>
    </section>
    <div class="container" style="padding: 40px 20px;">
      <h2 class="section-title">Shop by Category</h2>
      <div class="category-grid">
        <div v-for="cat in categories" :key="cat.id" class="category-card"
          @click="$router.push(`/products?category=${cat.id}`)">
          <h3>{{ cat.name }}</h3>
          <p>{{ cat.products_count }} products</p>
        </div>
      </div>
      <h2 class="section-title" style="margin-top:40px">Featured Products</h2>
      <div v-if="loading" class="loading-center"><div class="spinner"></div></div>
      <div v-else class="product-grid">
        <ProductCard v-for="p in products" :key="p.id" :product="p" />
      </div>
      <div style="text-align:center; margin-top:28px">
        <router-link to="/products" class="btn btn-outline">View All Products</router-link>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'
import ProductCard from '../components/ProductCard.vue'

const products   = ref([])
const categories = ref([])
const loading    = ref(true)

onMounted(async () => {
  const [p, c] = await Promise.all([
    axios.get('/products?per_page=8'),
    axios.get('/categories')
  ])
  products.value   = p.data.data
  categories.value = c.data
  loading.value    = false
})
</script>

<style scoped>
.hero { background: linear-gradient(135deg, var(--primary) 0%, #7c3aed 100%); color: white; padding: 80px 0; text-align: center; }
.hero h1 { font-size: 3rem; font-weight: 800; margin-bottom: 16px; }
.hero p { font-size: 1.2rem; opacity: .85; margin-bottom: 28px; }
.section-title { font-size: 1.5rem; font-weight: 700; margin-bottom: 20px; }
.category-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 16px; }
.category-card { background: white; border-radius: var(--radius); padding: 20px; text-align: center; cursor: pointer; box-shadow: var(--shadow); border-top: 3px solid var(--primary); transition: transform .2s; }
.category-card:hover { transform: translateY(-3px); }
.category-card h3 { font-weight: 600; margin-bottom: 4px; }
.category-card p { color: var(--text-light); font-size: .85rem; }
</style>