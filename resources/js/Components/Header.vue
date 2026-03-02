<script setup lang="ts">
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const props = defineProps<{ isSidebarOpen: boolean }>();
const emit = defineEmits<{ (event: 'toggle-sidebar'): void }>();

const page = usePage();
const isAuthenticated = computed(() => Boolean(page.props.auth?.user));
</script>

<template>
  <div class="header">
    <button
      class="header__menu-toggle"
      :class="{'header__menu-toggle--open': props.isSidebarOpen}"
      type="button"
      :aria-label="props.isSidebarOpen ? 'Close menu' : 'Open menu'"
      aria-controls="app-sidebar"
      :aria-expanded="props.isSidebarOpen"
      @click="emit('toggle-sidebar')"
    >
      <span class="header__menu-toggle-line" />
      <span class="header__menu-toggle-line" />
      <span class="header__menu-toggle-line" />
    </button>

    <Link class="header__logo-link" href="/" aria-label="Home">
      <i class="mdi mdi-home header__logo" aria-hidden="true" />
    </Link>

    <Link
      v-if="isAuthenticated"
      class="header__logout"
      href="/logout"
      method="post"
      as="button"
      type="button"
      aria-label="Logout"
    >
      <i class="mdi mdi-logout header__logout-icon" aria-hidden="true" />
    </Link>
  </div>
</template>

<style lang="scss" scoped>
  @use "../../sass/variables" as *;

  .header {
    width: 100%;
    height: 75px;
    border-bottom: 1px solid $color-gray-200;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    padding: 0 46px;

    &__logo-link {
      display: none;
    }

    &__logo {
      font-size: 24px;
      display: block;
    }

    &__menu-toggle {
      display: none;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      width: 44px;
      height: 44px;
      border: none;
      background: transparent;
      padding: 0;
      cursor: pointer;
      gap: 4px;
    }

    &__menu-toggle-line {
      width: 22px;
      height: 2px;
      background-color: $color-gray-600;
      transition: transform 0.3s ease-in-out, opacity 0.3s ease-in-out;
      display: block;
    }

    &__menu-toggle--open {
      .header__menu-toggle-line:nth-child(1) {
        transform: translateY(6px) rotate(45deg);
      }

      .header__menu-toggle-line:nth-child(2) {
        opacity: 0;
      }

      .header__menu-toggle-line:nth-child(3) {
        transform: translateY(-6px) rotate(-45deg);
      }
    }

    &__logout {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      width: 44px;
      height: 44px;
      border: none;
      background: transparent;
      padding: 0;
      cursor: pointer;
    }

    &__logout-icon {
      font-size: 24px;
      display: block;

      &:hover {
        opacity: 0.7;
        transition: opacity 0.3s ease-in-out;
      }
    }
  }

  @media (max-width: 1024px) {
    .header {
      height: 64px;
      padding: 0 24px;
      justify-content: space-between;
      position: relative;

      &__menu-toggle {
        display: inline-flex;
      }

      &__logo-link {
        display: inline-flex;
        align-items: center;
        justify-content: center;
      }
    }
  }

  @media (max-width: 768px) {
    .header {
      height: 56px;
      padding: 0 16px;
    }
  }

  @media (max-width: 480px) {
    .header {
      height: 52px;
      padding: 0 12px;
    }
  }
</style>
