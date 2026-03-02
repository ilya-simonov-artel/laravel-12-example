<script setup lang="ts">
import { computed } from 'vue';
import { Head, Link, usePage } from '@inertiajs/vue3';

const page = usePage();
const isAuthenticated = computed(() => Boolean(page.props.auth?.user));
const userName = computed(() => page.props.auth?.user?.name ?? '');
</script>

<template>
  <Head title="Main Page" />

  <section>
    <h1>Привет<span v-if="isAuthenticated">{{` ${userName}`}}</span>!</h1>

    <Link v-if="!isAuthenticated" href="/login">Авторизоваться</Link>
  </section>
</template>
