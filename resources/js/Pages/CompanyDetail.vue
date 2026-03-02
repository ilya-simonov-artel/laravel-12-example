<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { usePage } from '@inertiajs/vue3';
import { router } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';
import axios from 'axios';
import { ref } from 'vue';
import DataTable from '../Components/DataTable.vue';

const page = usePage();
const company = page.props.company as {
  id?: number;
  name?: string;
  owner?: {
    id?: number;
    name?: string;
    email?: string;
  };
  employees?: Array<{
    id?: number;
    first_name?: string;
    last_name?: string;
    email?: string;
  }>;
  created_at?: string;
  updated_at?: string;
} || {};

const returnTo = (page.props.return_to as string) || '/companies';

const isCreateFormOpen = ref(false);
const isCreating = ref(false);
const createError = ref('');
const newEmployee = ref({
  first_name: '',
  last_name: '',
  email: ''
});

const employeeColumns = [
  { key: 'id', title: 'ID' },
  { key: 'first_name', title: 'Имя' },
  { key: 'last_name', title: 'Фамилия' },
  { key: 'email', title: 'Email' }
];

const goToEmployeeDetail = (row: Record<string, any>) => {
  if (!row?.id) return;
  router.get(`/employees/${row.id}`, { return_to: returnTo });
};

const resetCreateForm = () => {
  newEmployee.value = {
    first_name: '',
    last_name: '',
    email: ''
  };
};

const createEmployee = async () => {
  createError.value = '';

  if (!newEmployee.value.first_name.trim() || !newEmployee.value.last_name.trim() || !newEmployee.value.email.trim()) {
    createError.value = 'Заполните имя, фамилию и email.';
    return;
  }

  if (!company.id) {
    createError.value = 'Не удалось определить компанию.';
    return;
  }

  isCreating.value = true;

  try {
    await axios.post('/api/employees', {
      first_name: newEmployee.value.first_name.trim(),
      last_name: newEmployee.value.last_name.trim(),
      email: newEmployee.value.email.trim(),
      company_id: company.id
    });

    resetCreateForm();
    isCreateFormOpen.value = false;
    router.get(`/companies/${company.id}`, { return_to: returnTo });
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
  <Head :title="`Компания: ${company.name || ''}`" />

  <section class="company-detail">
    <Link class="company-detail__back" :href="returnTo">Назад к списку компаний</Link>
    <h1>Компания: {{ company.name }}</h1>
    <div>ID: {{ company.id }}</div>
    <div>Название: {{ company.name }}</div>
    <div>Владелец: {{ company.owner?.name }}</div>
    <div>Дата создания: {{ company.created_at || '' }}</div>
    <div>Дата редактирования: {{ company.updated_at || '' }}</div>

    <div class="company-detail__employees">
      <h2>Сотрудники</h2>
      <div class="company-detail__create">
        <button
          v-if="!isCreateFormOpen"
          class="company-detail__button"
          type="button"
          @click="isCreateFormOpen = true"
        >
          Добавить сотрудника
        </button>
        <form v-else class="company-detail__create-form" @submit.prevent="createEmployee">
          <input
            v-model="newEmployee.first_name"
            class="company-detail__input"
            type="text"
            placeholder="Имя"
          />
          <input
            v-model="newEmployee.last_name"
            class="company-detail__input"
            type="text"
            placeholder="Фамилия"
          />
          <input
            v-model="newEmployee.email"
            class="company-detail__input"
            type="email"
            placeholder="Email"
          />
          <button class="company-detail__button" type="submit" :disabled="isCreating">
            {{ isCreating ? 'Создание...' : 'Сохранить' }}
          </button>
          <button
            class="company-detail__button company-detail__button--secondary"
            type="button"
            :disabled="isCreating"
            @click="isCreateFormOpen = false"
          >
            Отмена
          </button>
          <div v-if="createError" class="company-detail__error">{{ createError }}</div>
        </form>
      </div>
      <DataTable
        :columns="employeeColumns"
        :data="company.employees || []"
        :onRowClick="goToEmployeeDetail"
      />
    </div>
  </section>
</template>

<style lang="scss" scoped>
  .company-detail {
    display: flex;
    flex-direction: column;
    gap: 15px;

    &__back {
      width: fit-content;
      text-decoration: none;
    }

    &__employees {
      display: flex;
      flex-direction: column;
      gap: 12px;
    }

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
  }
</style>
