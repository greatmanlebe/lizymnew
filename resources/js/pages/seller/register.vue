<script setup>
import { useForm } from '@inertiajs/vue3'
import AppLayout from '@/layouts/main.vue'
import { ref } from 'vue'
const showPassword = ref(false)

const form = useForm({
  name: '',
  email: '',
  password: '',
    number: '',
        slug: '',
      location: '',
})
function submit() {
  form.post('/seller/register')
}
</script>

<template>
  <AppLayout>
    <div class="container" style="max-width: 450px; padding: 2rem 1rem;">
      <h2 style="font-size: 2rem; margin-bottom: 1rem; text-align:center;">{{ $t('app.create') }}</h2>

      <form @submit.prevent="submit" style="display: grid; gap: 1.2rem;">
        
        <div>
          <label style="font-weight: 600;">{{ $t('app.name') }}</label>
          <input
            v-model="form.name"
            type="text"
            required
            class="input"
            style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 0.5rem;"
          />
        </div>
        <div>
          <label style="font-weight: 600;">{{ $t('app.slug') }}</label>
          <input
            v-model="form.slug"
            type="text"
            required
            class="input"
            style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 0.5rem;"
          />
                    <div v-if="form.errors.slug" class="error">{{ $t('validation.slug_taken') }}</div>
        </div>
        <div>
          <label style="font-weight: 600;">Email</label>
          <input
            v-model="form.email"
            type="email"
            required
            class="input"
            style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 0.5rem;"
          />
          <div v-if="form.errors.email" class="error">{{ $t('validation.email_taken') }}</div>
        </div>

        <div class="field-group">

          <label for="password">
            {{ $t('app.password') }}
          </label>

          <div class="input-group">

            <input
              id="password"
              v-model="form.password"
              :type="showPassword ? 'text' : 'password'"
              autocomplete="current-password"
              class="modern-input"
              required
            >

            <button
              type="button"
              class="toggle-password"
              @click="showPassword = !showPassword"
            >
              {{ showPassword ? 'Hide' : 'Show' }}
            </button>

          </div>

          <p
            v-if="form.errors?.password"
            class="error-text"
          >
            {{ form.errors.password }}
          </p>

        </div>
                    <div v-if="form.errors.email" class="error">{{ $t('validation.pass_taken') }}</div>
                                <!-- Show/Hide Button -->

        <div>
          <label style="font-weight: 600;">{{ $t('app.location') }}</label>
          <input
            v-model="form.location"
            type="text"
            required
            class="input"
            style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 0.5rem;"
          />
        </div>
        <div>
          <label style="font-weight: 600;">{{ $t('app.tel') }}</label>
          <input
            v-model="form.number"
            type="interger"
            required
            class="input"
            style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 0.5rem;"
          />
        </div>
        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.9rem;">
          {{ $t('app.register') }}
        </button>

        <p style="text-align:center; margin-top: 0.5rem;">
          {{ $t('app.already have an account') }}
          <a href="/seller/login" style="color: #2563eb; font-weight: 600;">{{ $t('app.login') }}</a>
        </p>
      </form>
    </div>
  </AppLayout>
</template>

<style>
.auth-container { max-width: 400px; margin: auto; }
.field-group {
  display: flex;
  flex-direction: column;
  gap: 6px;
}

.field-group label {
  font-weight: 600;
  color: #111827;
}

.input-group {
  position: relative;
  display: flex;
  align-items: center;
}

.modern-input {
  width: 100%;
  height: 52px;
  padding: 0 90px 0 14px;
  border: 1px solid #d1d5db;
  border-radius: 12px;
  outline: none;
  transition: all .25s ease;
  font-size: .95rem;
  background: white;
}

.modern-input:focus {
  border-color: #2563eb;
  box-shadow:
      0 0 0 4px rgba(37,99,235,.12);
}

.toggle-password {
  position: absolute;
  right: 10px;
  border: none;
  background: transparent;
  cursor: pointer;
  color: #2563eb;
  font-weight: 600;
  font-size: .85rem;
  padding: 6px 10px;
  border-radius: 8px;
  transition: .2s;
}

.toggle-password:hover {
  background: #eff6ff;
}

.error-text {
  color: #dc2626;
  font-size: .85rem;
  margin-top: 4px;
}
.error {
  color: red;
  font-size: 14px;
  margin-top: 4px;
}
</style>