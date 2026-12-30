<script setup>
import { ref, watch } from 'vue'
import { usePage, useForm, Link, router } from '@inertiajs/vue3'
import AppLayout from '@/layouts/main.vue'

const props = defineProps({
  products: {
    type: Array,
    default: () => [],
  },
})

const page = usePage()
const seller = page.props.auth.seller

// Reactive list so deleting updates the UI immediately without manual page refresh
const productList = ref([...props.products])
watch(
  () => props.products,
  (newProducts) => {
    productList.value = [...(newProducts || [])]
  }
)

// Clean success banner without flash messages
const successMessage = ref('')
function showSuccess(msg) {
  successMessage.value = msg
  setTimeout(() => {
    successMessage.value = ''
  }, 4000)
}

function deleteProduct(id) {
  if (!confirm('Are you sure you want to delete this product?')) {
    return
  }

  router.delete(`/seller/products/${id}`, {
    preserveScroll: true,
    onSuccess: () => {
      productList.value = productList.value.filter((p) => p.id !== id)
      showSuccess('Product deleted successfully!')
    },
  })
}

const form = useForm({
  seller_id: seller.id,
  comment: seller.comment ?? '',
})

const submit = () => {
  form.post('/seller/comment/update', {
    preserveState: false,
    onSuccess: () => {
      window.location.reload()
    },
  })
}

const bannerForm = useForm({
  shop_banner: null,
})

const uploadBanner = () => {
  bannerForm.post('/seller/banner', {
    forceFormData: true,
    preserveScroll: true,
    onSuccess: () => {
      window.location.reload()
    },
    onError: () => {
      alert(
        bannerForm.errors.shop_banner ||
        'Erreur lors du téléchargement.'
      )
    },
  })
}

const shareShop = async (slug) => {
  const fullUrl = `${window.location.origin}/shop/${slug}`

  if (navigator.share) {
    await navigator.share({
      title: seller.name,
      url: fullUrl,
    })
    return
  }

  await navigator.clipboard.writeText(fullUrl)
  alert('Shop link copied!')
}

const copyAndOpen = (slug) => {
  const url = `/shop/${slug}`
  const fullUrl = window.location.origin + url

  navigator.clipboard.writeText(fullUrl)
  window.location.href = url
}
</script>

<template>
  <AppLayout>
    <main class="dashboard">

      <!-- Success notification banner -->
      <div v-if="successMessage" class="alert-success">
        {{ successMessage }}
      </div>

      <!-- Header -->
      <section class="dashboard-header">
        <div class="header-card">
          <div class="header-top">
            <div>
              <h1 class="dashboard-title">
                {{ $t('app.wel') }} {{ seller.name }}
              </h1>

              <h2 class="status-badge">
                {{ $t('app.statue') }} :
                <span
                  class="status-value"
                  :class="seller.certification_status === 'Certified' ? 'verified' : 'pending'"
                >
                  {{ seller.certification_status }}
                </span>
              </h2>
            </div>

            <div v-if="seller.certification_status === 'Certified'" class="header-actions">
              <Link
                href="/seller/products/create"
                class="btn btn-primary"
              >
                + {{ $t('app.+ Add Product') }}
              </Link>

              <a
                :href="`/shop/${seller.slug}`"
                class="btn btn-success"
                @click.prevent="copyAndOpen(seller.slug)"
              >
                {{ $t('app.View My Shop') }}
              </a>
            </div>
          </div>
        </div>
      </section>

      <!-- Certified seller -->
      <div v-if="seller.certification_status === 'Certified'" class="dashboard-content">

        <!-- Banner -->
        <section class="card banner-card">
          <h2 class="card-title">
            {{ $t('app.Shop Banner') }}
          </h2>

          <img
            v-if="seller.shop_banner"
            :src="`/banners/${seller.shop_banner}`"
            alt="Shop banner"
            class="banner-preview"
          >

          <div v-else class="banner-empty">
            <p>{{ $t('app.No banner uploaded yet') }}</p>
          </div>

          <form
            class="banner-form"
            @submit.prevent="uploadBanner"
          >
            <label class="file-label">
              <input
                type="file"
                accept="image/*"
                @change="bannerForm.shop_banner = $event.target.files[0]"
              >
              <span class="file-button">
                {{ $t('app.Choose image') }}
              </span>
            </label>

            <button
              type="submit"
              class="btn btn-primary"
              :disabled="bannerForm.processing"
            >
              {{ bannerForm.processing ? $t('app.Updating...') : $t('app.Update Shop Banner') }}
            </button>
          </form>

          <p
            v-if="bannerForm.errors.shop_banner"
            class="error-message"
          >
            {{ bannerForm.errors.shop_banner }}
          </p>
        </section>

        <!-- Welcome / biography -->
        <section class="card">
          <h2 class="card-title">
            {{ $t('app.Your Saved Comment:') }}
          </h2>

          <p class="saved-comment">
            {{ seller.comment || $t('app.No') }}
          </p>

          <form
            class="comment-form"
            @submit.prevent="submit"
          >
            <h3 class="form-label">
              {{ $t('app.Update Biography / Comment') }}
            </h3>

            <textarea
              v-model="form.comment"
              class="textarea"
              rows="4"
              :placeholder="$t('app.Tell')"
            ></textarea>

            <button
              type="submit"
              class="btn btn-primary"
              :disabled="form.processing"
            >
              {{ form.processing ? $t('app.Updating...') : $t('app.Update') }}
            </button>
          </form>
        </section>

        <!-- Products -->
        <section class="products-section">
          <div class="products-header">
            <h2 class="section-title">
              {{ $t('app.Your Products') }}
            </h2>

            <a
              :href="`/shop/${seller.slug}`"
              class="btn btn-success"
              @click.prevent="shareShop(seller.slug)"
            >
              {{ $t('app.My Shop') }}
            </a>
          </div>

          <div
            v-if="productList.length === 0"
            class="empty-state"
          >
            <p>{{ $t('app.You have no products yet') }}</p>
          </div>

          <div
            v-else
            class="products-grid"
          >
            <article
              v-for="product in productList"
              :key="product.id"
              class="product-card"
            >
              <img
                :src="`/img/${product.image}`"
                alt="Product image"
                class="product-image"
              >

              <div class="product-info">
                <h3 class="product-name">
                  {{ product.name }}
                </h3>

                <p class="product-price">
                  FCFA {{ product.price }}
                </p>

                <p class="product-category">
                  {{ product.category }}
                </p>
              </div>

              <div class="product-actions">
                <button
                  type="button"
                  class="btn btn-danger"
                  @click="deleteProduct(product.id)"
                >
                  {{ $t('app.delete') }}
                </button>

                <Link
                  :href="`/seller/products/${product.id}/edit`"
                  class="btn btn-edit"
                >
                  {{ $t('app.modify') }}
                </Link>
              </div>
            </article>
          </div>
        </section>
      </div>

      <!-- Not verified -->
      <div
        v-else
        class="card verify-card"
      >
        <h2 class="card-title">
          {{ $t('app.must_verify') }}
        </h2>

        <p class="verify-text">
          {{ $t('app.must_verify') }}
        </p>

        <Link
          href="/seller/documents"
          class="btn btn-primary"
        >
          {{ $t('app.verify') }}
        </Link>
      </div>

    </main>
  </AppLayout>
</template>

<style scoped>
.dashboard {
  max-width: 1150px;
  margin: 30px auto;
  padding: 20px;
  font-family: "Segoe UI", Arial, sans-serif;
}

/* Header */
.dashboard-header {
  margin-bottom: 25px;
}

.header-card {
  background: #ffffff;
  border: 1px solid #e5e7eb;
  border-radius: 18px;
  padding: 25px;
  box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
}

.header-top {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 20px;
  flex-wrap: wrap;
}

.dashboard-title {
  font-size: 30px;
  font-weight: 800;
  color: #0f172a;
  margin-bottom: 10px;
}

.status-badge {
  font-size: 15px;
  font-weight: 600;
  color: #64748b;
}

.status-value {
  display: inline-block;
  padding: 5px 12px;
  border-radius: 999px;
  font-size: 13px;
  margin-left: 6px;
}

.status-value.verified {
  background: #dcfce7;
  color: #15803d;
}

.status-value.pending {
  background: #fef3c7;
  color: #b45309;
}

.header-actions {
  display: flex;
  gap: 12px;
  flex-wrap: wrap;
}

/* Cards */
.dashboard-content {
  display: flex;
  flex-direction: column;
  gap: 25px;
}

.card {
  background: #ffffff;
  border: 1px solid #e5e7eb;
  border-radius: 18px;
  padding: 25px;
  box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
}

.card-title {
  font-size: 20px;
  font-weight: 700;
  color: #0f172a;
  margin-bottom: 15px;
}

/* Banner */
.banner-preview {
  width: 100%;
  height: 220px;
  object-fit: cover;
  border-radius: 14px;
  margin-bottom: 18px;
}

.banner-empty {
  width: 100%;
  height: 180px;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #f8fafc;
  border: 2px dashed #cbd5e1;
  border-radius: 14px;
  color: #64748b;
  margin-bottom: 18px;
}

.banner-form {
  display: flex;
  align-items: center;
  gap: 12px;
  flex-wrap: wrap;
}

.file-label input {
  display: none;
}

.file-button {
  display: inline-block;
  padding: 11px 18px;
  border-radius: 10px;
  background: #f1f5f9;
  border: 1.5px solid #cbd5e1;
  color: #334155;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  transition: 0.2s;
}

.file-button:hover {
  background: #e2e8f0;
}

/* Comment */
.saved-comment {
  background: #eff6ff;
  border: 1px solid #bfdbfe;
  border-radius: 12px;
  padding: 16px;
  color: #1e40af;
  font-style: italic;
  line-height: 1.6;
  margin-bottom: 20px;
}

.comment-form {
  border-top: 1px solid #e5e7eb;
  padding-top: 18px;
}

.form-label {
  font-size: 15px;
  font-weight: 700;
  margin-bottom: 10px;
  color: #0f172a;
}

.textarea {
  width: 100%;
  min-height: 120px;
  padding: 14px;
  border: 1.5px solid #e2e8f0;
  border-radius: 12px;
  font-size: 15px;
  font-family: inherit;
  resize: vertical;
  outline: none;
  transition: 0.2s;
}

.textarea:focus {
  border-color: #4a90e2;
  box-shadow: 0 0 0 3px rgba(74, 144, 226, 0.15);
}

/* Products */
.products-section {
  background: #ffffff;
  border: 1px solid #e5e7eb;
  border-radius: 18px;
  padding: 25px;
  box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
}

.products-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 15px;
  flex-wrap: wrap;
  margin-bottom: 20px;
}

.section-title {
  font-size: 22px;
  font-weight: 700;
  color: #0f172a;
}

.products-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
  gap: 20px;
}

.product-card {
  background: #ffffff;
  border: 1px solid #e5e7eb;
  border-radius: 16px;
  padding: 15px;
  display: flex;
  flex-direction: column;
  gap: 12px;
  transition: 0.2s;
}

.product-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
}

.product-image {
  width: 100%;
  height: 190px;
  object-fit: cover;
  border-radius: 12px;
}

.product-info {
  display: flex;
  flex-direction: column;
  gap: 5px;
}

.product-name {
  font-size: 17px;
  font-weight: 700;
  color: #0f172a;
}

.product-price {
  font-size: 16px;
  font-weight: 700;
  color: #4a90e2;
}

.product-category {
  font-size: 13px;
  color: #64748b;
}

.product-actions {
  display: flex;
  gap: 10px;
  margin-top: auto;
}

.delete-form {
  width: 100%;
  display: flex;
}

/* Buttons */
.btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  padding: 11px 18px;
  border: none;
  border-radius: 10px;
  font-size: 14px;
  font-weight: 700;
  text-decoration: none;
  cursor: pointer;
  transition: 0.2s;
}

.btn-primary {
  background: #4a90e2;
  color: #ffffff;
}

.btn-primary:hover {
  background: #357abd;
}

.btn-success {
  background: #10b981;
  color: #ffffff;
}

.btn-success:hover {
  background: #0e9f6e;
}

.btn-danger {
  background: #fee2e2;
  color: #dc2626;
  width: 100%;
}

.btn-danger:hover {
  background: #fecaca;
}

.btn-edit {
  background: #fef3c7;
  color: #92400e;
  width: 100%;
}

.btn-edit:hover {
  background: #fde68a;
}

/* Empty and verification */
.empty-state {
  text-align: center;
  padding: 50px 20px;
  background: #f8fafc;
  border: 1px dashed #cbd5e1;
  border-radius: 14px;
  color: #64748b;
}

.verify-card {
  text-align: center;
}

.verify-text {
  color: #b91c1c;
  font-weight: 700;
  margin-bottom: 18px;
}

.error-message {
  color: #ef4444;
  margin-top: 12px;
  font-size: 14px;
}

/* Responsive */
@media (max-width: 768px) {
  .dashboard {
    padding: 15px;
    margin-top: 15px;
  }

  .header-top {
    flex-direction: column;
    align-items: stretch;
    text-align: center;
  }

  .header-actions {
    flex-direction: column;
  }

  .header-actions .btn {
    width: 100%;
  }

  .banner-form {
    flex-direction: column;
    align-items: stretch;
  }

  .banner-form .btn {
    width: 100%;
  }

  .product-actions {
    flex-direction: column;
  }
}
</style>