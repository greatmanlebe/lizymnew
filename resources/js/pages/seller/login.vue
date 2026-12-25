<script setup>
import { useForm } from '@inertiajs/vue3'
import AppLayout from '@/layouts/main.vue'

import { ref } from 'vue'
const showPassword = ref(false)

const form = useForm({
  email: '',
  password: '',
})

function submit() {
  form.post('/seller/login')
}
</script>

<template>
<AppLayout>
    <div class="container" style="max-width: 450px; padding: 2rem 1rem;">
      <h2 style="font-size: 2rem; margin-bottom: 1rem; text-align:center;"> {{ $t('app.slogin') }}</h2>

      <form @submit.prevent="submit" style="display: grid; gap: 1.2rem;">

        <div>
          <label style="font-weight: 600;">Email</label>
          <input
            v-model="form.email"
            type="email"
            required
            class="input"
            style="width: 100%; padding: 0.75rem; border: 1px solid #ddd; border-radius: 0.5rem;"
          />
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

    

    <p v-if="form.errors.email" style="color:red; margin-top:10px;">
      {{ $t('validation.log_taken') }}
    </p>
        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.9rem;">
          {{ $t('app.login') }}
        </button>

        <p style="text-align:center; margin-top: 0.5rem;">
          {{ $t('app.Dont have an account') }}
          <a href="/seller/register" style="color: #2563eb; font-weight: 600;">{{ $t('app.sign up') }}</a>
        </p>
      </form>



    </div>
  </AppLayout>
</template>

<style>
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
.auth-container { max-width: 400px; margin: auto; }
.error { color: red; margin-top: 10px; }
</style>



