<script setup lang="ts">
import AppLayout from '../layouts/main.vue'
import HeroSection from '../components/mybanner.vue'
</script>
<template>
    <AppLayout>
 <main class="main-content">
    <div class="container">

      <!-- About the App -->
      <h1 class="section-title">{{ $t('about.title') }}</h1>

      <div class="categories-section" style="margin-bottom: 2rem;">
        <p>{{ $t('about.intro_1') }}</p>
        <p style="margin-top: 1rem;">{{ $t('about.intro_2') }}</p>
        <p style="margin-top: 1rem;">{{ $t('about.intro_3') }}</p>
      </div>

      <!-- How to Become a Seller -->
      <h2 class="section-title">{{ $t('about.become_seller_title') }}</h2>

      <div class="categories-section" style="margin-bottom: 2rem;">
        <p>{{ $t('about.become_seller_intro') }}</p>

        <ul style="margin-top: 1rem; padding-left: 1.2rem; line-height: 1.7;">
          <li>{{ $t('about.become_seller_step1') }}</li>
          <li>{{ $t('about.become_seller_step2') }}</li>
          <li>{{ $t('about.become_seller_step3') }}</li>
          <li>{{ $t('about.become_seller_step4') }}</li>
          <li>{{ $t('about.become_seller_step5') }}</li>
        </ul>
      </div>

      <!-- Certification -->
      <h2 class="section-title">{{ $t('about.cert_title') }}</h2>

      <div class="categories-section" style="margin-bottom: 2rem;">
        <p>{{ $t('about.cert_intro') }}</p>

        <h3 style="margin-top: 1rem;">{{ $t('about.cert_how_title') }}</h3>

        <ul style="margin-top: 0.5rem; padding-left: 1.2rem; line-height: 1.7;">
          <li>{{ $t('about.cert_step1') }}</li>
          <li>{{ $t('about.cert_step2') }}</li>
          <li>
            {{ $t('about.cert_step3') }}
            <ul style="padding-left: 1.2rem; margin-top: 0.5rem;">
              <li>{{ $t('about.cert_pending') }}</li>
              <li>{{ $t('about.cert_verified') }}</li>
              <li>{{ $t('about.cert_rejected') }}</li>
            </ul>
          </li>
        </ul>

        <p style="margin-top: 1rem;">{{ $t('about.cert_end') }}</p>
      </div>

      <!-- Values -->
      <h2 class="section-title">{{ $t('about.values_title') }}</h2>

      <div class="categories-section" style="margin-bottom: 2rem;">
        <ul style="padding-left: 1.2rem; line-height: 1.7;">
          <li>{{ $t('about.value_trust') }}</li>
          <li>{{ $t('about.value_transparency') }}</li>
          <li>{{ $t('about.value_accessibility') }}</li>
          <li>{{ $t('about.value_support') }}</li>
        </ul>
      </div>

      <!-- Terms -->
      <h2 class="section-title">{{ $t('about.terms_title') }}</h2>

      <div class="categories-section">
        <ul style="padding-left: 1.2rem; line-height: 1.7;">
          <li>{{ $t('about.term_1') }}</li>
          <li>{{ $t('about.term_2') }}</li>
          <li>{{ $t('about.term_3') }}</li>
          <li>{{ $t('about.term_4') }}</li>
          <li>{{ $t('about.term_5') }}</li>
        </ul>

        <p style="margin-top: 1rem;">{{ $t('about.terms_end') }}</p>
      </div>

    </div>
  </main>

</AppLayout>
</template>