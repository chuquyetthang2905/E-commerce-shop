<template>
  <div>
    <!-- Hero Section -->
    <section class="bg-light text-dark text-center py-5">
      <div class="container">
        <h1 class="display-4 fw-bold">Welcome to <span class="text-primary">E-Commerce Shop</span></h1>
        <p class="lead mb-4">Your one-stop destination for the latest and best products.</p>
        <a href="#" class="btn btn-primary btn-lg px-4">Shop Now</a>
      </div>
    </section>

    <!-- Features Section -->
    <section class="py-5">
      <div class="container">
        <div class="row text-center">
          <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
              <div class="card-body">
                <i class="bi bi-truck fs-1 text-primary"></i>
                <h5 class="card-title mt-3">Fast Delivery</h5>
                <p class="card-text">Get your orders delivered quickly to your doorstep.</p>
              </div>
            </div>
          </div>
          <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
              <div class="card-body">
                <i class="bi bi-shield-check fs-1 text-success"></i>
                <h5 class="card-title mt-3">Secure Payment</h5>
                <p class="card-text">We ensure secure payment options for your peace of mind.</p>
              </div>
            </div>
          </div>
          <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
              <div class="card-body">
                <i class="bi bi-star fs-1 text-warning"></i>
                <h5 class="card-title mt-3">Top Rated Products</h5>
                <p class="card-text">Browse items trusted and loved by our customers.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Products Section -->
    <section class="bg-light py-5">
      <div class="container">
        <h2 class="text-center mb-4">Popular Products</h2>
        <div class="row g-4">
          <div v-for="i in 4" :key="i" class="col-sm-6 col-lg-3">
            <div class="card h-100 shadow-sm">
              <img :src="`https://picsum.photos/400/300?random=${i}`" class="card-img-top" alt="Product" />
              <div class="card-body text-center">
                <h5 class="card-title">Product {{ i }}</h5>
                <p class="card-text text-muted">$ {{ (i * 25).toFixed(2) }}</p>
                <a href="#" class="btn btn-outline-primary btn-sm">View Details</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Call to Action -->
    <section class="text-white bg-primary text-center py-5">
      <div class="container">
        <h2 class="fw-bold mb-3">Ready to start shopping?</h2>
        <a href="#" class="btn btn-light btn-lg">Browse Products</a>
      </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center py-3">
      <small>© 2025 E-Commerce Shop. All rights reserved.</small>
    </footer>
  </div>
</template>

<script setup>
</script>

<style scoped>
section {
  scroll-margin-top: 80px;
}
</style>
