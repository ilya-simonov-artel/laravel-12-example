<script setup lang="ts">
import { Head, usePage, router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import axios from 'axios';
import DataTable from '../Components/DataTable.vue';

const page = usePage();
const companies = page.props.companies as Array<Record<string, any>> || [];
const currentUserId = computed(() => page.props.auth?.user?.id ?? null);
const newCompanyName = ref('');
const isCreating = ref(false);
const createError = ref('');
const isCreateFormOpen = ref(false);

const {
  total = 0,
  per_page = 10,
  last_page = 1,
  current_page = 1
} = page.props.pagination || {};

const sort = page.props.sort as { field?: string | null; direction?: 'asc' | 'desc' | null } || {};

const columns = [
  { key: 'id', title: 'ID', sortable: true },
  { key: 'name', title: 'Название компании', sortable: true },
  { key: 'created_at', title: 'Дата создания', sortable: true },
  { key: 'updated_at', title: 'Дата обновления', sortable: true }
];

function goToPage(pageNum: number) {
  const params: Record<string, any> = { page: pageNum };

  if (sort.field) {
    params.order_by = sort.field;
    params.desc = sort.direction === 'desc';
  }

  router.get('/companies', params);
}

function handleSortChange(field: string | null, direction: 'asc' | 'desc' | null) {
  const params: Record<string, any> = { page: 1 };

  if (field) {
    params.order_by = field;
    params.desc = direction === 'desc';
  }

  router.get('/companies', params);
}

function goToCompanyDetail(row: Record<string, any>) {
  router.get(`/companies/${row.id}`, { return_to: page.url });
}

const createCompany = async () => {
  createError.value = '';

  if (!newCompanyName.value.trim()) {
    createError.value = 'Введите название компании.';
    return;
  }

  isCreating.value = true;

  try {
    await axios.post('/api/companies', {
      name: newCompanyName.value.trim()
    });

    newCompanyName.value = '';
    isCreateFormOpen.value = false;

    const totalAfterCreate = total + 1;
    const lastPageAfterCreate = Math.max(1, Math.ceil(totalAfterCreate / per_page));
    const shouldGoFirstPage = sort.field && ['id', 'created_at', 'updated_at'].includes(sort.field) && sort.direction === 'desc';
    const targetPage = shouldGoFirstPage ? 1 : lastPageAfterCreate;

    const params: Record<string, any> = { page: targetPage };
    if (sort.field) {
      params.order_by = sort.field;
      params.desc = sort.direction === 'desc';
    }

    router.get('/companies', params);
  } catch (error: any) {
    const errors = error?.response?.data?.errors;
    if (errors?.name?.length) {
      createError.value = errors.name[0];
    } else {
      createError.value = 'Не удалось создать компанию. Проверьте данные.';
    }
  } finally {
    isCreating.value = false;
  }
};
</script>
<template>
  <Head title="Companies Page" />
  <section class="companies">
    <h1>Список компаний</h1>
    <div class="companies__create">
      <button
        v-if="!isCreateFormOpen"
        class="companies__button"
        type="button"
        @click="isCreateFormOpen = true"
      >
        Добавить компанию
      </button>
      <form v-else class="companies__create-form" @submit.prevent="createCompany">
        <input
          v-model="newCompanyName"
          class="companies__input"
          type="text"
          placeholder="Название компании"
        />
        <button class="companies__button" type="submit" :disabled="isCreating">
          {{ isCreating ? 'Создание...' : 'Сохранить' }}
        </button>
        <button
          class="companies__button companies__button--secondary"
          type="button"
          :disabled="isCreating"
          @click="isCreateFormOpen = false"
        >
          Отмена
        </button>
        <div v-if="createError" class="companies__error">{{ createError }}</div>
      </form>
    </div>
    <div class="companies__card">
      <DataTable
        :columns="columns"
        :data="companies"
        :pagination="{ total, per_page, last_page, current_page }"
        :sort="sort"
        :onPageChange="goToPage"
        :onRowClick="goToCompanyDetail"
        :onSortChange="handleSortChange"
      />
    </div>
  </section>
</template>
<style lang="scss" scoped>
  @use "../../sass/variables" as *;

  .companies {
    display: flex;
    flex-direction: column;
    gap: 15px;

    &__create {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      align-items: center;
    }

    &__create-form {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      align-items: center;
      width: 100%;
    }

    &__input {
      padding: 8px 12px;
      border: 1px solid $color-gray-200;
      border-radius: 8px;
      min-width: 240px;
    }

    &__button {
      padding: 8px 14px;
      border: 1px solid $color-gray-200;
      border-radius: 8px;
      background: $color-white;
      cursor: pointer;

      &--secondary {
        background: transparent;
      }
    }

    &__error {
      width: 100%;
      color: $color-red-500;
      font-size: 12px;
    }

    &__card {
      display: flex;
      flex-direction: column;
      gap: 12px;
      width: 100%;
    }
  }
</style>
