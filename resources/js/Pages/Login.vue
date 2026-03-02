<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';

const form = useForm('post', '/login', {
  email: '',
  password: '',
})

const submit = () => {
  form.submit()
}
</script>

<template>
  <Head title="Login Page" />

  <section class="login">
    <h1>Авторизация</h1>

    <form class="login__form" @submit.prevent="submit">
      <div v-if="form.hasErrors" class="login__error-summary" role="alert">
        Проверьте введенные данные.
      </div>

      <label class="login__field">
        <span class="login__label">Email</span>
        <input
          v-model="form.email"
          type="email"
          name="email"
          autocomplete="email"
          class="login__input"
          :class="{
            'login__input--error': Boolean(form.errors.email),
            'login__input--success': form.email && !form.errors.email,
          }"
          required
          :disabled="form.processing"
          :aria-busy="form.processing"
          :aria-invalid="Boolean(form.errors.email)"
        />
        <span v-if="form.errors.email" class="login__error">{{ form.errors.email }}</span>
      </label>

      <label class="login__field">
        <span class="login__label">Пароль</span>
        <input
          v-model="form.password"
          type="password"
          name="password"
          autocomplete="current-password"
          class="login__input"
          :class="{
            'login__input--error': Boolean(form.errors.password),
            'login__input--success': form.password && !form.errors.password,
          }"
          required
          :disabled="form.processing"
          :aria-busy="form.processing"
          :aria-invalid="Boolean(form.errors.password)"
        />
        <span v-if="form.errors.password" class="login__error">{{ form.errors.password }}</span>
      </label>

      <button
        class="login__submit"
        type="submit"
        :disabled="form.processing"
        :aria-busy="form.processing"
      >
        {{ form.processing ? 'Отправка…' : 'Войти' }}
      </button>
    </form>
  </section>
</template>

<style lang="scss" scoped>
  @use "../../sass/variables" as *;

  .login {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 24px;

    &__form {
      width: 100%;
      max-width: 360px;
      background-color: $color-white;
      border: 1px solid $color-gray-200;
      border-radius: 10px;
      padding: 24px;
      box-shadow: 0 4px 12px $shadow-color-dark-06;
    }

    &__field {
      display: flex;
      flex-direction: column;
      gap: 8px;
      margin-bottom: 16px;
    }

    &__label {
      color: $color-gray-850;
      font-size: 12px;
      letter-spacing: 0.3px;
    }

    &__input {
      height: 40px;
      padding: 0 12px;
      border: 1px solid $color-gray-200;
      border-radius: 8px;
      background-color: $color-white;
      color: $color-gray-850;
      transition: border-color 0.2s ease, box-shadow 0.2s ease;

      &:focus {
        border-color: $color-blue-500;
        box-shadow: 0 0 0 3px $shadow-color-blue-12;
      }

      &:disabled {
        background-color: $color-gray-090;
        cursor: not-allowed;
      }

      &--error {
        border-color: $color-red-500;
        box-shadow: 0 0 0 3px $shadow-color-red-12;
      }

      &--success {
        border-color: $color-green-600;
        box-shadow: 0 0 0 3px $shadow-color-green-12;
      }
    }

    &__error-summary {
      margin-bottom: 16px;
      padding: 10px 12px;
      border: 1px solid $color-gray-200;
      border-radius: 8px;
      background-color: $color-red-050;
      color: $color-gray-850;
      font-size: 12px;
    }

    &__error {
      color: $color-red-500;
      font-size: 12px;
    }

    &__submit {
      width: 100%;
      height: 44px;
      border: none;
      border-radius: 8px;
      background-color: $color-blue-500;
      color: $color-white;
      font-weight: 600;
      cursor: pointer;
      transition: opacity 0.2s ease, transform 0.2s ease;

      &:hover:not(:disabled) {
        opacity: 0.9;
        transform: translateY(-1px);
      }

      &:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: none;
      }
    }
  }

  @media (max-width: 768px) {
    .login {
      padding: 16px;

      &__form {
        padding: 20px;
      }
    }
  }

  @media (max-width: 480px) {
    .login {
      padding: 12px;

      &__form {
        max-width: 100%;
        padding: 16px;
      }

      &__submit {
        height: 40px;
      }
    }
  }
</style>
