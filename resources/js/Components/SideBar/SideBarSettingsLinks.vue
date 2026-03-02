<script setup lang="ts">
import { computed, ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const emit = defineEmits<{ (event: 'navigate'): void }>();

const page = usePage();
const isAuthenticated = computed(() => Boolean(page.props.auth?.user));
const isCompaniesActive = computed(() => page.url?.startsWith('/companies'));
const isEmployeesActive = computed(() => page.url?.startsWith('/employees'));
const isAccordionOpen = ref(true);
</script>

<template>
  <div v-if="isAuthenticated" class="companies-links-accordion">
    <button
      class="companies-links-accordion__toggle"
      :class="{'companies-links-accordion__toggle--open': isAccordionOpen}"
      type="button"
      @click="isAccordionOpen = !isAccordionOpen"
    >
      <i class="mdi mdi-cog companies-links-accordion__icon" aria-hidden="true" />
      <span class="companies-links-accordion__title">Компании</span>
    </button>

    <transition name="companies-links-accordion-transition">
      <div v-show="isAccordionOpen" class="companies-links-accordion__panel">
        <Link
          class="companies-links-accordion__link"
          :class="{'companies-links-accordion__link--active': isCompaniesActive}"
          href="/companies"
          @click="emit('navigate')"
        >
          Компании
        </Link>
        <Link
          class="companies-links-accordion__link"
          :class="{'companies-links-accordion__link--active': isEmployeesActive}"
          href="/employees"
          @click="emit('navigate')"
        >
          Сотрудники
        </Link>
      </div>
    </transition>
  </div>
</template>

<style scoped lang="scss">
@use "../../../sass/variables" as *;

  .companies-links-accordion {
    &__toggle {
      width: 100%;
      display: flex;
      align-items: center;
      gap: 12px;
      border: none;
      background: transparent;
      border-radius: 12px;
      cursor: pointer;
      color: $color-gray-850;
      font-weight: 600;
      margin-top: 15px;
      padding: 0 14px;
      height: 48px;
      transition: all 0.2s ease-in-out;

      &:hover {
        opacity: 0.7;
      }

      &--open {
        background-color: $color-white;
        box-shadow: 0 2px 1px $shadow-color-dark-02;
      }
    }

    &__title {
      font-size: 16px;
      letter-spacing: 0;
    }

    &__icon {
      width: 24px;
      height: 24px;
    }

    &__panel {
      display: flex;
      flex-direction: column;
      gap: 8px;
      margin-top: 8px;
    }

    &__link {
      display: inline-flex;
      align-items: center;
      padding: 0 12px 0 50px;
      border-radius: 12px;
      color: $color-gray-850;
      text-decoration: none;
      background: transparent;
      height: 24px;
      font-size: 12px;
      font-weight: 500;

      &--active {
        background-color: $color-white;
        box-shadow: 0 2px 1px $shadow-color-dark-02;
      }
    }
  }

  .companies-links-accordion-transition-enter-active,
  .companies-links-accordion-transition-leave-active {
    transition: max-height 220ms ease, opacity 200ms ease;
    overflow: hidden;
  }

  .companies-links-accordion-transition-enter-from,
  .companies-links-accordion-transition-leave-to {
    max-height: 0;
    opacity: 0;
  }

  .companies-links-accordion-transition-enter-to,
  .companies-links-accordion-transition-leave-from {
    max-height: 200px;
    opacity: 1;
  }
</style>
