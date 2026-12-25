<script setup lang="ts">
import { Link } from '@inertiajs/vue3'
import { usePage } from '@inertiajs/vue3'
const page = usePage()
//const seller = page.props.seller
const seller = usePage().props.seller

</script>
<template>
<section>

 
<div
    class="banner"
    :style="{
        backgroundImage:
        seller.shop_banner
        ? `url(/banners/${seller.shop_banner})`
        : `url(/img/default-shop-cover.jpg)`
    }"
>
<div class="container banner-content">

      <h1>{{ $t('app.swel') }}{{ seller.slug }}</h1>
            <p>{{ seller.comment || $t('app.Welcome to Lizym')}}</p>
    </div>

    </div>
  </section>
<!-- <p>{{ seller.location || $t('app.Welcome to Lizym')}}</p>
<p>{{ seller.name || $t('app.Welcome to Lizym')}}</p> -->
</template>


<style>

.shop-cover {
    height: 320px;
    border-radius: 24px;

}

.banner::after {
    content: '';
    position: absolute;
    inset: 0;
    background:
    linear-gradient(
        rgba(0,0,0,.2),
        rgba(0,0,0,.65)
    );
}

.banner {
    background-size: cover;
    background-position: center;
    position: relative;
    overflow: hidden;
    padding: 5rem 0;
    text-align: center;
}
.banner-content {
    position: relative;
    z-index: 2;
}

.banner-content h1 {
    color: white;
    font-size: 2.5rem;
    font-weight: 700;
    text-shadow:
        0 3px 12px rgba(0,0,0,.35);
}

.banner-content p {
    color: white;
    font-size: 1.1rem;
    max-width: 700px;
    margin: 12px auto 0;
    text-shadow:
        0 2px 8px rgba(0,0,0,.35);
}
</style>