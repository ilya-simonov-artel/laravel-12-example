<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { usePage } from '@inertiajs/vue3';

const page = usePage();
const employee = page.props.employee as {
  id?: number;
  first_name?: string;
  last_name?: string;
  email?: string;
  company?: {
    id?: number;
    name?: string;
  };
  created_at?: string;
  updated_at?: string;
} || {};

const returnTo = (page.props.return_to as string) || '/employees';
</script>

<template>
  <Head :title="`Сотрудник: ${employee.first_name || ''} ${employee.last_name || ''}`" />

  <section class="employee-detail">
    <Link class="employee-detail__back" :href="returnTo">Назад к списку сотрудников</Link>
    <h1>Сотрудник: {{ employee.first_name }} {{ employee.last_name }}</h1>
    <div>ID: {{ employee.id }}</div>
    <div>Имя: {{ employee.first_name }}</div>
    <div>Фамилия: {{ employee.last_name }}</div>
    <div>Email: {{ employee.email }}</div>
    <div>
      Компания:
      <Link v-if="employee.company?.id" :href="`/companies/${employee.company.id}`">
        {{ employee.company?.name }}
      </Link>
      <span v-else>{{ employee.company?.name }}</span>
    </div>
    <div>Дата создания: {{ employee.created_at || '' }}</div>
    <div>Дата редактирования: {{ employee.updated_at || '' }}</div>
  </section>
</template>

<style lang="scss" scoped>
  .employee-detail {
    display: flex;
    flex-direction: column;
    gap: 15px;

    &__back {
      width: fit-content;
      text-decoration: none;
    }
  }
</style>
