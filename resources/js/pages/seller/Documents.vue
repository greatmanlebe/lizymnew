<script setup>
import { useForm } from '@inertiajs/vue3'
import { ref } from 'vue'
import AppLayout from '@/layouts/main.vue'

const props = defineProps({
  documents: Array,
})

const form = useForm({
  type: '',
  file: null,
})

const filePreview = ref(null)
const fileName = ref('')

function handleFileUpload(event) {
  const file = event.target.files[0]

  form.file = file

  if (file) {
    fileName.value = file.name

    if (file.type.startsWith('image/')) {
      filePreview.value = URL.createObjectURL(file)
    } else {
      filePreview.value = null
    }
  } else {
    fileName.value = ''
    filePreview.value = null
  }
}

function submit() {
  form.post('/seller/documents', {
    forceFormData: true,
    onSuccess: () => {
      form.reset()
      filePreview.value = null
      fileName.value = ''
    },
  })
}

function statusClass(status) {
  return {
    pending: 'status-pending',
    approved: 'status-approved',
    rejected: 'status-rejected',
  }[status] || 'status-default'
}
</script>

<template>
  <AppLayout>
    <main class="page-container">
      <div class="container">

        <!-- Page header -->
        <section class="page-header">
          <div class="header-icon">📄</div>

          <div>
            <h1 class="page-title">
              {{ $t('docs.upload_title') }}
            </h1>

            <p class="page-subtitle">
              
                            {{ $t('docs.upload_text') }}
            </p>
          </div>
        </section>

        <div class="content-grid">

          <!-- Upload form -->
          <section class="card">
            <h2 class="card-title">
              {{ $t('docs.upload_title') }}
            </h2>

            <form
              class="upload-form"
              @submit.prevent="submit"
            >

              <!-- Document type -->
              <div class="form-group">
                <label class="form-label">
                  {{ $t('docs.type') }}
                </label>

                <input
                  v-model="form.type"
                  type="text"
                  class="input-field"
                  :class="{ invalid: form.errors.type }"
                  :placeholder="$t('docs.type_placeholder')"
                >

                <p
                  v-if="form.errors.type"
                  class="error-text"
                >
                  {{ form.errors.type }}
                </p>
              </div>

              <!-- File upload -->
              <div class="form-group">
                <label class="form-label">
                  {{ $t('docs.choose_file') }}
                </label>

                <label class="upload-box">
                  <input
                    type="file"
                    accept="image/*"
                    class="hidden-input"
                    @change="handleFileUpload"
                  >

                  <div
                    v-if="filePreview"
                    class="preview-wrapper"
                  >
                    <img
                      :src="filePreview"
                      alt="Document preview"
                      class="file-preview"
                    >
                  </div>

                  <div
                    v-else
                    class="upload-content"
                  >
                    <span class="upload-icon">📤</span>

                    <span class="upload-title">
                      Click to upload document
                    </span>

                    <span class="upload-hint">
                      JPG, PNG or WEBP
                    </span>

                    <span
                      v-if="fileName"
                      class="file-name"
                    >
                      {{ fileName }}
                    </span>
                  </div>
                </label>

                <p
                  v-if="form.errors.file"
                  class="error-text"
                >
                  {{ form.errors.file }}
                </p>
              </div>

              <button
                type="submit"
                class="btn-primary"
                :disabled="form.processing"
              >
                {{ form.processing ? 'Uploading...' : $t('docs.upload_btn') }}
              </button>

            </form>
          </section>

          <!-- Documents list -->
          <section class="card">
            <h2 class="card-title">
              {{ $t('docs.your_docs') }}
            </h2>

            <div
              v-if="documents.length === 0"
              class="empty-state"
            >
              <span class="empty-icon">🗂️</span>
              <p>
                {{ $t('docs.no_documents') }}
              </p>
            </div>

            <div
              v-else
              class="documents-list"
            >
              <article
                v-for="doc in documents"
                :key="doc.id"
                class="document-item"
              >
                <div class="document-info">
                  <h3 class="document-type">
                    {{ doc.type }}
                  </h3>

                  <a
                    :href="`/storage/${doc.file_path}`"
                    target="_blank"
                    class="document-link"
                  >
                    {{ $t('docs.view') }}
                  </a>
                </div>

                <span
                  class="status-badge"
                  :class="statusClass(doc.status)"
                >
                  {{ $t(`docs.${doc.status}`) }}
                </span>
              </article>
            </div>
          </section>

        </div>

      </div>
    </main>
  </AppLayout>
</template>

<style scoped>
.page-container {
  width: 100%;
  min-height: 100vh;
  padding: 40px 20px;
  background: linear-gradient(160deg, #eff6ff 0%, #f8fafc 50%, #f1f5f9 100%);
}


/* Header */
.page-header {
  display: flex;
  align-items: center;
  gap: 18px;
  margin-bottom: 30px;
}

.header-icon {
  width: 60px;
  height: 60px;
  border-radius: 18px;
  background: #4a90e2;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 28px;
  box-shadow: 0 10px 25px rgba(74, 144, 226, 0.3);
}

.page-title {
  font-size: 28px;
  font-weight: 800;
  color: #0f172a;
}

.page-subtitle {
  color: #64748b;
  font-size: 14px;
  margin-top: 5px;
}

/* Layout */
.content-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 25px;
  align-items: start;
}

/* Cards */
.card {
  background: #ffffff;
  border: 1px solid #e5e7eb;
  border-radius: 20px;
  padding: 28px;
  box-shadow: 0 12px 35px rgba(15, 23, 42, 0.07);
}

.card-title {
  font-size: 20px;
  font-weight: 800;
  color: #0f172a;
  margin-bottom: 22px;
}

/* Form */
.upload-form {
  display: flex;
  flex-direction: column;
  gap: 20px;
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

.input-field {
  width: 100%;
  padding: 13px 15px;
  border: 1.5px solid #e2e8f0;
  border-radius: 12px;
  font-size: 15px;
  font-family: inherit;
  outline: none;
  transition: 0.2s;
}

.input-field:focus {
  border-color: #4a90e2;
  box-shadow: 0 0 0 4px rgba(74, 144, 226, 0.15);
}

.input-field.invalid {
  border-color: #ef4444;
}

/* Upload */
.upload-box {
  display: block;
  border: 2px dashed #cbd5e1;
  border-radius: 16px;
  background: #f8fafc;
  cursor: pointer;
  overflow: hidden;
  transition: 0.2s;
}

.upload-box:hover {
  border-color: #4a90e2;
  background: #eff6ff;
}

.hidden-input {
  display: none;
}

.upload-content {
  padding: 38px 20px;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 6px;
  text-align: center;
}

.upload-icon {
  font-size: 32px;
}

.upload-title {
  font-size: 15px;
  font-weight: 700;
  color: #334155;
}

.upload-hint {
  font-size: 13px;
  color: #64748b;
}

.file-name {
  margin-top: 8px;
  font-size: 13px;
  font-weight: 600;
  color: #4a90e2;
  word-break: break-all;
}

.preview-wrapper {
  padding: 12px;
}

.file-preview {
  width: 100%;
  max-height: 240px;
  object-fit: cover;
  border-radius: 12px;
  display: block;
}

/* Button */
.btn-primary {
  margin-top: 5px;
  width: 100%;
  padding: 15px;
  border: none;
  border-radius: 12px;
  background: #4a90e2;
  color: #ffffff;
  font-size: 16px;
  font-weight: 700;
  cursor: pointer;
  transition: 0.2s;
}

.btn-primary:hover:not(:disabled) {
  background: #357abd;
  transform: translateY(-1px);
}

.btn-primary:disabled {
  opacity: 0.7;
  cursor: not-allowed;
}

/* Documents */
.documents-list {
  display: flex;
  flex-direction: column;
  gap: 14px;
}

.document-item {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 15px;
  padding: 16px;
  border: 1px solid #e5e7eb;
  border-radius: 14px;
  background: #ffffff;
  transition: 0.2s;
}

.document-item:hover {
  border-color: #bfdbfe;
  background: #f8fafc;
}

.document-type {
  font-size: 16px;
  font-weight: 700;
  color: #0f172a;
  margin-bottom: 5px;
}

.document-link {
  font-size: 14px;
  font-weight: 700;
  color: #4a90e2;
  text-decoration: none;
}

.document-link:hover {
  text-decoration: underline;
}

/* Status */
.status-badge {
  padding: 7px 14px;
  border-radius: 999px;
  font-size: 13px;
  font-weight: 700;
  white-space: nowrap;
}

.status-pending {
  background: #fef3c7;
  color: #92400e;
}

.status-approved {
  background: #dcfce7;
  color: #15803d;
}

.status-rejected {
  background: #fee2e2;
  color: #b91c1c;
}

.status-default {
  background: #f1f5f9;
  color: #475569;
}

/* Empty */
.empty-state {
  text-align: center;
  padding: 50px 20px;
  border: 2px dashed #cbd5e1;
  border-radius: 16px;
  color: #64748b;
}

.empty-icon {
  font-size: 34px;
  display: block;
  margin-bottom: 10px;
}

/* Errors */
.error-text {
  color: #ef4444;
  font-size: 13px;
  margin-top: 6px;
}

/* Responsive */
@media (max-width: 900px) {
  .content-grid {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 640px) {
  .page-container {
    padding: 20px 15px;
  }

  .page-header {
    flex-direction: column;
    text-align: center;
  }

  .card {
    padding: 22px 18px;
  }

  .document-item {
    flex-direction: column;
    align-items: flex-start;
  }
}
</style>