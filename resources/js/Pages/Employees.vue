<script setup lang="ts">
import { Head, usePage, router } from '@inertiajs/vue3';
import DataTable from '../Components/DataTable.vue';
import axios from 'axios';
import { ref } from 'vue';

const page = usePage();
const employees = page.props.employees as Array<Record<string, any>> || [];
const isCreateFormOpen = ref(false);
const isCreating = ref(false);
const createError = ref('');
const newEmployee = ref({
  first_name: '',
  last_name: '',
  email: '',
  company_id: ''
});
const companyOptions = ref<Array<{ id: number; name: string }>>([]);

const {
  total = 0,
  per_page = 10,
  last_page = 1,
  current_page = 1
} = page.props.pagination || {};

const sort = page.props.sort as { field?: string | null; direction?: 'asc' | 'desc' | null } || {};

const columns = [
  { key: 'id', title: 'ID', sortable: true },
  { key: 'first_name', title: 'Имя', sortable: true },
  { key: 'last_name', title: 'Фамилия', sortable: true },
  { key: 'email', title: 'Email', sortable: true },
  { key: 'company_name', title: 'Компания', sortable: false },
  { key: 'created_at', title: 'Дата создания', sortable: true },
  { key: 'updated_at', title: 'Дата обновления', sortable: true }
];

function goToPage(pageNum: number) {
  const params: Record<string, any> = { page: pageNum };

  if (sort.field) {
    params.order_by = sort.field;
    params.desc = sort.direction === 'desc';
  }

  router.get('/employees', params);
}

function handleSortChange(field: string | null, direction: 'asc' | 'desc' | null) {
  const params: Record<string, any> = { page: 1 };

  if (field) {
    params.order_by = field;
    params.desc = direction === 'desc';
  }

  router.get('/employees', params);
}

function goToEmployeeDetail(row: Record<string, any>) {
  router.get(`/employees/${row.id}`, { return_to: page.url });
}

const loadCompanies = async () => {
  if (companyOptions.value.length) return;

  try {
    const response = await axios.get('/api/companies', {
      params: { all: 1, order_by: 'name' }
    });

    const data = response.data?.data ?? response.data ?? [];
    companyOptions.value = Array.isArray(data)
      ? data.map((company: any) => ({ id: company.id, name: company.name }))
      : [];
  } catch (error) {
    createError.value = 'Не удалось загрузить список компаний.';
  }
};

const openCreateForm = async () => {
  createError.value = '';
  isCreateFormOpen.value = true;
  await loadCompanies();
};

const resetCreateForm = () => {
  newEmployee.value = {
    first_name: '',
    last_name: '',
    email: '',
    company_id: ''
  };
};

const createEmployee = async () => {
  createError.value = '';

  if (!newEmployee.value.first_name.trim() || !newEmployee.value.last_name.trim() || !newEmployee.value.email.trim()) {
    createError.value = 'Заполните имя, фамилию и email.';
    return;
  }

  if (!newEmployee.value.company_id) {
    createError.value = 'Выберите компанию.';
    return;
  }

  isCreating.value = true;

  try {
    await axios.post('/api/employees', {
      first_name: newEmployee.value.first_name.trim(),
      last_name: newEmployee.value.last_name.trim(),
      email: newEmployee.value.email.trim(),
      company_id: Number(newEmployee.value.company_id)
    });

    resetCreateForm();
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

    router.get('/employees', params);
  } catch (error: any) {
    const errors = error?.response?.data?.errors;
    if (errors?.email?.length) {
      createError.value = errors.email[0];
    } else if (errors?.first_name?.length) {
      createError.value = errors.first_name[0];
    } else if (errors?.last_name?.length) {
      createError.value = errors.last_name[0];
    } else if (errors?.company_id?.length) {
      createError.value = errors.company_id[0];
    } else {
      createError.value = 'Не удалось создать сотрудника. Проверьте данные.';
    }
  } finally {
    isCreating.value = false;
  }
};
</script>

<template>
  <Head title="Employees Page" />

  <section class="employees">
    <h1>Список сотрудников</h1>
    <div class="employees__create">
      <button
        v-if="!isCreateFormOpen"
        class="employees__button"
        type="button"
        @click="openCreateForm"
      >
        Добавить сотрудника
      </button>
      <form v-else class="employees__create-form" @submit.prevent="createEmployee">
        <input
          v-model="newEmployee.first_name"
          class="employees__input"
          type="text"
          placeholder="Имя"
        />
        <input
          v-model="newEmployee.last_name"
          class="employees__input"
          type="text"
          placeholder="Фамилия"
        />
        <input
          v-model="newEmployee.email"
          class="employees__input"
          type="email"
          placeholder="Email"
        />
        <select v-model="newEmployee.company_id" class="employees__select">
          <option value="" disabled>Выберите компанию</option>
          <option v-for="company in companyOptions" :key="company.id" :value="company.id">
            {{ company.name }}
          </option>
        </select>
        <button class="employees__button" type="submit" :disabled="isCreating">
          {{ isCreating ? 'Создание...' : 'Сохранить' }}
        </button>
        <button
          class="employees__button employees__button--secondary"
          type="button"
          :disabled="isCreating"
          @click="isCreateFormOpen = false"
        >
          Отмена
        </button>
        <div v-if="createError" class="employees__error">{{ createError }}</div>
      </form>
    </div>
    <div class="employees__card">
      <DataTable
        :columns="columns"
        :data="employees"
        :pagination="{ total, per_page, last_page, current_page }"
        :sort="sort"
        :onPageChange="goToPage"
        :onRowClick="goToEmployeeDetail"
        :onSortChange="handleSortChange"
      />
    </div>
  </section>
</template>

<style lang="scss" scoped>
  .employees {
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

    &__input,
    &__select {
      padding: 8px 12px;
      border: 1px solid #e5e7eb;
      border-radius: 8px;
      min-width: 200px;
    }

    &__button {
      padding: 8px 14px;
      border: 1px solid #e5e7eb;
      border-radius: 8px;
      background: #fff;
      cursor: pointer;

      &--secondary {
        background: transparent;
      }
    }

    &__error {
      width: 100%;
      color: #ef4444;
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
