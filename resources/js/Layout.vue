<script setup lang="ts">
import { ref } from 'vue';
import SideBar from './Components/SideBar/SideBar.vue';
import Header from './Components/Header.vue';

const isSidebarOpen = ref(false);

const toggleSidebar = () => {
  isSidebarOpen.value = !isSidebarOpen.value;
};

const closeSidebar = () => {
  isSidebarOpen.value = false;
};
</script>

<template>
  <div class="main">
    <SideBar :is-open="isSidebarOpen" @close="closeSidebar" />

    <button
      class="main__overlay"
      :class="{'main__overlay--visible': isSidebarOpen}"
      type="button"
      aria-label="Close menu"
      @click="closeSidebar"
    />

    <div class="main-content">
      <Header
        :is-sidebar-open="isSidebarOpen"
        @toggle-sidebar="toggleSidebar"
      />

      <div class="content">
        <slot />
      </div>
    </div>
  </div>
</template>

<style lang="scss" scoped>
  .main {
    display: flex;
    width: 100%;
    min-height: 100vh;
    margin: 0 auto;
    flex-direction: row;
    justify-content: flex-start;

    &__overlay {
      display: none;
    }

    .main-content {
      display: flex;
      flex-direction: column;
      width: calc(100% - 280px);
      flex: 1 1 auto;
      margin: 0 auto;

      .content {
        padding: 18px 35px;
      }
    }
  }

  @media (max-width: 1024px) {
    .main {
      .main-content {

        .content {
          padding: 16px 24px;
        }
      }

      &__overlay {
        display: block;
        position: fixed;
        top: 64px;
        left: 0;
        width: 100%;
        height: calc(100% - 64px);
        border: none;
        padding: 0;
        background: rgba(0, 0, 0, 0.35);
        opacity: 0;
        visibility: hidden;
        pointer-events: none;
        transform: translateX(-120%);
        transition:
          opacity 0.3s ease-in-out,
          visibility 0.3s ease-in-out,
          transform 0.01s ease-in-out;
        z-index: 1;

        &--visible {
          opacity: 1;
          visibility: visible;
          pointer-events: auto;
          transform: translateX(0);
        }
      }
    }
  }

  @media (max-width: 768px) {
    .main {
      .main-content {
        width: 100%;

        .content {
          padding: 16px 16px 24px;
        }
      }

      &__overlay {
        top: 56px;
        height: calc(100% - 56px);
      }
    }
  }

  @media (max-width: 480px) {
    .main {
      .main-content {
        .content {
          padding: 12px 12px 20px;
        }
      }

      &__overlay {
        top: 52px;
        height: calc(100% - 52px);
      }
    }
  }
</style>
