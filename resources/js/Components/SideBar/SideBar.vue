<script setup lang="ts">
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import SideBarSettingsLinks from './SideBarSettingsLinks.vue';

const props = defineProps<{ isOpen: boolean }>();
const emit = defineEmits<{ (event: 'close'): void }>();

const page = usePage();
const isAuthenticated = computed(() => Boolean(page.props.auth?.user));
const userName = computed(() => page.props.auth?.user?.name ?? '');
</script>

<template>
  <div
    id="app-sidebar"
    class="side-bar"
    :class="{'side-bar--open': props.isOpen}"
  >
    <div
      class="side-bar__top"
    >
      <Link
        class="side-bar__logo-link"
        href="/"
        aria-label="Home"
        @click="emit('close')"
      >
        <i class="mdi mdi-home side-bar__logo-full" aria-hidden="true" />
      </Link>

      <span
        v-if="isAuthenticated"
        class="side-bar__user-name"
        aria-label="User name"
      >{{userName}}</span>
    </div>

    <SideBarSettingsLinks @navigate="emit('close')" />
  </div>
</template>

<style lang="scss" scoped>
  @use "../../../sass/variables" as *;

  .side-bar {
    width: 280px;
    background-color: $color-gray-090;
    display: flex;
    flex-direction: column;
    flex: 1 1 auto;
    margin: 0 auto;
    box-shadow: 0 4px 4px 0 $shadow-color-dark-25;
    padding: 15px;
    transition: left 0.3s ease-in-out;
    z-index: 10;

    &__top {
      display: flex;
      flex-direction: column;
    }

    &__logo-link {
      display: inline-flex;
      align-items: center;
      justify-content: flex-start;
      margin: 15px 0 15px 15px;
      width: 160px;
    }

    &__logo-full {
      font-size: 24px;
      display: block;
    }

    &__user-name {
      font-size: 16px;
      color: $color-gray-600;
      font-weight: bold;
    }
  }

  @media (max-width: 1024px) {
    .side-bar {
      position: fixed;
      top: 64px;
      left: -300px;
      height: calc(100% - 64px);

      &--open {
        left: 0;
      }

      &__logo-link {
        display: none;
      }
    }
  }

  @media (max-width: 768px) {
    .side-bar {
      top: 56px;
      height: calc(100% - 56px);
    }
  }

  @media (max-width: 480px) {
    .side-bar {
      top: 52px;
      height: calc(100% - 52px);
    }
  }
</style>
