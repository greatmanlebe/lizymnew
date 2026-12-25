<script setup>
import { useForm } from '@inertiajs/vue3'
import AppLayout from '@/layouts/main.vue'
import { ref } from 'vue'

const props = defineProps({
  product: Object,
})

const categories = [
  'electronics',
  'fashion',
  'sports',
  'home',
  'accessories',
]

const form = useForm({
  _method: 'PUT',
  name: props.product.name,
  price: props.product.price,
  category: props.product.category,
  description: props.product.description,
  image: null,
})

const imagePreview = ref(`/img/${props.product.image}`)

function handleImageUpload(event) {
  const file = event.target.files[0]

  form.image = file

  if (file) {
    imagePreview.value = URL.createObjectURL(file)
  } else {
    imagePreview.value = `/img/${props.product.image}`
  }
}

function submit() {
  form.post(`/seller/products/${props.product.id}`, {
    forceFormData: true,
  })
}
</script>

<template>
  <AppLayout>
    <main class="page-container">

      <section class="form-card">
        <div class="form-header">
          <div class="header-icon">✎</div>

          <div>
            <h1 class="section-title">
              {{ $t('app.editproduct') }}
            </h1>

            <p class="section-subtitle">
              Update the information for
              <strong>{{ product.name }}</strong>
            </p>
          </div>
        </div>

        <form
          class="product-form"
          @submit.prevent="submit"
        >

          <!-- Product name -->
          <div class="form-group">
            <label class="form-label">
              {{ $t('product.name') }}
            </label>

            <input
              v-model="form.name"
              type="text"
              class="input-field"
              :class="{ invalid: form.errors.name }"
            >

            <p
              v-if="form.errors.name"
              class="error-text"
            >
              {{ form.errors.name }}
            </p>
          </div>

          <!-- Price and category -->
          <div class="form-row">
            <div class="form-group">
              <label class="form-label">
                {{ $t('product.price') }}
              </label>

              <div class="price-input">
                <span class="currency">FCFA</span>

                <input
                  v-model="form.price"
                  type="number"
                  min="0"
                  step="0.01"
                  class="input-field price-field"
                  :class="{ invalid: form.errors.price }"
                >
              </div>

              <p
                v-if="form.errors.price"
                class="error-text"
              >
                {{ form.errors.price }}
              </p>
            </div>

            <div class="form-group">
              <label class="form-label">
                {{ $t('product.category') }}
              </label>

              <select
                v-model="form.category"
                class="input-field"
                :class="{ invalid: form.errors.category }"
              >
                <option
                  v-for="cat in categories"
                  :key="cat"
                  :value="cat"
                >
                  {{ $t(`categories.${cat}`) }}
                </option>
              </select>

              <p
                v-if="form.errors.category"
                class="error-text"
              >
                {{ form.errors.category }}
              </p>
            </div>
          </div>

          <!-- Image -->
          <div class="form-group">
            <label class="form-label">
              {{ $t('product.image') }}
            </label>

            <label class="upload-box">
              <input
                type="file"
                accept="image/*"
                class="hidden-input"
                @input="handleImageUpload"
              >

              <div class="preview-wrapper">
                <img
                  :src="imagePreview"
                  alt="Product image"
                  class="image-preview"
                >
              </div>

              <div class="upload-overlay">
                <span class="upload-icon">📷</span>
                <span class="upload-text">
                  Click to replace image
                </span>
              </div>
            </label>

            <p class="upload-hint">
              Leave this empty if you want to keep the current image.
            </p>

            <p
              v-if="form.errors.image"
              class="error-text"
            >
              {{ form.errors.image }}
            </p>
          </div>

          <!-- Description -->
          <div class="form-group">
            <label class="form-label">
              {{ $t('product.description') }}
            </label>

            <textarea
              v-model="form.description"
              class="textarea-field"
              :class="{ invalid: form.errors.description }"
            ></textarea>

            <p
              v-if="form.errors.description"
              class="error-text"
            >
              {{ form.errors.description }}
            </p>
          </div>

          <!-- Submit -->
          <button
            type="submit"
            class="btn-primary"
            :disabled="form.processing"
          >
            {{ form.processing ? 'Saving...' : $t('app.editproduct') }}
          </button>

        </form>
      </section>

    </main>
  </AppLayout>
</template>

<style scoped>
.page-container {
  width: 100%;
  min-height: 100vh;
  padding: 40px 20px;
  display: flex;
  justify-content: center;
  align-items: flex-start;
  background: linear-gradient(160deg, #eff6ff 0%, #f8fafc 50%, #f1f5f9 100%);
}

.form-card {
  width: 100%;
  max-width: 680px;
  background: #ffffff;
  padding: 32px;
  border-radius: 20px;
  border: 1px solid #e5e7eb;
  box-shadow: 0 12px 35px rgba(15, 23, 42, 0.08);
}

/* Header */
.form-header {
  display: flex;
  align-items: center;
  gap: 16px;
  margin-bottom: 30px;
}

.header-icon {
  width: 54px;
  height: 54px;
  border-radius: 16px;
  background: #f59e0b;
  color: #ffffff;
  font-size: 26px;
  font-weight: 800;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 8px 20px rgba(245, 158, 11, 0.3);
}

.section-title {
  font-size: 26px;
  font-weight: 800;
  color: #0f172a;
}

.section-subtitle {
  font-size: 14px;
  color: #64748b;
  margin-top: 4px;
}

/* Form */
.product-form {
  display: flex;
  flex-direction: column;
  gap: 22px;
}

.form-row {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 18px;
}

.form-group {
  display: flex;
  flex-direction: column;
}

.form-label {
  font-size: 14px;
  font-weight: 700;
  color: #0f172a;
  margin-bottom: 8px;
}

.input-field,
.textarea-field,
select {
  width: 100%;
  padding: 13px 15px;
  border-radius: 12px;
  border: 1.5px solid #e2e8f0;
  background: #ffffff;
  font-size: 15px;
  font-family: inherit;
  color: #0f172a;
  outline: none;
  transition: 0.2s;
}

.input-field:focus,
.textarea-field:focus,
select:focus {
  border-color: #4a90e2;
  box-shadow: 0 0 0 4px rgba(74, 144, 226, 0.15);
}

.input-field.invalid,
.textarea-field.invalid,
select.invalid {
  border-color: #ef4444;
}

.textarea-field {
  min-height: 140px;
  resize: vertical;
  line-height: 1.6;
}

/* Price */
.price-input {
  position: relative;
}

.currency {
  position: absolute;
  left: 15px;
  top: 50%;
  transform: translateY(-50%);
  font-size: 14px;
  font-weight: 700;
  color: #64748b;
}

.price-field {
  padding-left: 65px;
}

/* Image upload */
.upload-box {
  position: relative;
  display: block;
  border: 2px dashed #cbd5e1;
  border-radius: 16px;
  background: #f8fafc;
  cursor: pointer;
  overflow: hidden;
  transition: 0.2s;
}

.upload-box:hover {
  border-color: #f59e0b;
  background: #fffbeb;
}

.hidden-input {
  display: none;
}

.preview-wrapper {
  padding: 12px;
}

.image-preview {
  width: 100%;
  max-height: 280px;
  object-fit: cover;
  border-radius: 12px;
  display: block;
}

.upload-overlay {
  position: absolute;
  inset: 0;
  background: rgba(15, 23, 42, 0.55);
  color: #ffffff;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 6px;
  opacity: 0;
  transition: 0.2s;
}

.upload-box:hover .upload-overlay {
  opacity: 1;
}

.upload-icon {
  font-size: 30px;
}

.upload-text {
  font-size: 14px;
  font-weight: 700;
}

.upload-hint {
  font-size: 13px;
  color: #64748b;
  margin-top: 8px;
}

/* Button */
.btn-primary {
  margin-top: 6px;
  background: #4a90e2;
  color: #ffffff;
  padding: 15px;
  border: none;
  border-radius: 12px;
  font-size: 16px;
  font-weight: 700;
  cursor: pointer;
  transition: 0.2s;
  width: 100%;
}

.btn-primary:hover:not(:disabled) {
  background: #357abd;
  transform: translateY(-1px);
}

.btn-primary:disabled {
  opacity: 0.7;
  cursor: not-allowed;
}

/* Errors */
.error-text {
  color: #ef4444;
  font-size: 13px;
  margin-top: 6px;
}

/* Responsive */
@media (max-width: 640px) {
  .page-container {
    padding: 20px 15px;
  }

  .form-card {
    padding: 24px 18px;
    border-radius: 16px;
  }

  .form-row {
    grid-template-columns: 1fr;
  }

  .section-title {
    font-size: 22px;
  }

  .form-header {
    flex-direction: column;
    text-align: center;
  }
}
</style>