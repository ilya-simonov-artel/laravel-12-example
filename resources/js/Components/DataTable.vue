<script setup lang="ts">
import { ref } from 'vue';

interface Column {
  key: string;
  title: string;
  type?: string;
  sortable?: boolean;
}

interface Pagination {
  total: number;
  per_page: number;
  last_page: number;
  current_page: number;
}

interface Sort {
  field?: string | null;
  direction?: 'asc' | 'desc' | null;
}

const props = defineProps<{
  columns: Array<Column>,
  data: Array<Record<string, any>>,
  pagination?: Pagination,
  sort?: Sort,
  onPageChange?: (page: number) => void;
  onRowClick?: (row: Record<string, any>) => void;
  onSortChange?: (field: string | null, direction: 'asc' | 'desc' | null) => void;
}>();

const getPages = (pagination: any) => {
  if (!pagination) return [];
  const { current_page, last_page } = pagination;
  const pages = [];
  pages.push(1);
  if (current_page > 4) pages.push('...');
  for (let i = Math.max(2, current_page - 1); i <= Math.min(last_page - 1, current_page + 1); i++) {
    if (i !== 1 && i !== last_page) pages.push(i);
  }
  if (current_page < last_page - 3) pages.push('...');
  if (last_page > 1) pages.push(last_page);
  return pages;
};

const hoveredRow = ref(null);

const handleSort = (column: Column) => {
  if (!column.sortable) return;
  const isActive = props.sort?.field === column.key;
  if (!isActive) {
    props.onSortChange?.(column.key, 'asc');
    return;
  }
  if (props.sort?.direction === 'asc') {
    props.onSortChange?.(column.key, 'desc');
    return;
  }
  props.onSortChange?.(null, null);
};

const getSortIcon = (column: Column) => {
  if (!column.sortable) return null;
  if (props.sort?.field !== column.key) return null;
  return props.sort?.direction === 'asc' ? '▲' : '▼';
};
</script>
<template>
  <table class="universal-table">
    <thead>
      <tr>
        <th v-for="col in columns" :key="col.key" :class="{ sortable: col.sortable }" @click="handleSort(col)">
          <div class="th-content">
            <span>{{ col.title }}</span>
            <span v-if="getSortIcon(col)" class="sort-icon">{{ getSortIcon(col) }}</span>
          </div>
        </th>
      </tr>
    </thead>
    <tbody>
      <tr
        v-for="row in data"
        :key="row.id || row._key"
        class="universal-table__row"
        @click="onRowClick && onRowClick(row)"
        @mouseover="hoveredRow = row.id"
        @mouseleave="hoveredRow = null"
        :class="{ 'universal-table__row--hover': hoveredRow === row.id }"
      >
        <td v-for="col in columns" :key="col.key">
          {{ row[col.key] }}
        </td>
      </tr>
    </tbody>
  </table>
  <div v-if="pagination && pagination.total > pagination.per_page" class="universal-table__pagination">
    <button
      :disabled="pagination.current_page === 1"
      @click="onPageChange && onPageChange(pagination.current_page - 1)"
    >
      &laquo;
    </button>
    <template v-for="page in getPages(pagination)">
      <button
        v-if="page !== '...'"
        :key="page"
        :class="{'active': page === pagination.current_page}"
        @click="onPageChange && onPageChange(page)"
      >
        {{ page }}
      </button>
      <span v-else :key="'ellipsis-' + Math.random()" class="universal-table__ellipsis">...</span>
    </template>
    <button
      :disabled="pagination.current_page === pagination.last_page"
      @click="onPageChange && onPageChange(pagination.current_page + 1)"
    >
      &raquo;
    </button>
  </div>
</template>
<style scoped lang="scss">
  .universal-table {
    width: 100%;
    border-collapse: collapse;

    th, td {
      border: 1px solid #e0e0e0;
      padding: 8px 12px;
      text-align: left;
    }

    th {
      background: #f5f5f5;
      font-weight: 600;

      &.sortable {
        cursor: pointer;
        user-select: none;

        &:hover {
          background: #eeeeee;
        }
      }
    }

    &__pagination {
      margin-top: 16px;
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 6px;
      min-width: 0;
      width: 100%;

      button {
        padding: 4px 10px;
        border: 1px solid #ccc;
        background: #fff;
        cursor: pointer;
        min-width: 40px;
        max-width: 60px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;

        &.active {
          background: #e0e0e0;
          font-weight: bold;
        }

        &:disabled {
          opacity: 0.5;
          cursor: default;
        }
      }

      .universal-table__ellipsis {
        display: flex;
        align-items: center;
        padding: 0 6px;
        color: #888;
        font-size: 18px;
        user-select: none;
      }
    }

    @media (max-width: 600px) {
      &__pagination {
        gap: 2px;

        button {
          padding: 2px 6px;
          font-size: 12px;
          min-width: 28px;
          max-width: 40px;
        }
      }
    }
  }

  .universal-table__row--hover {
    background: #f5f5f5;
    cursor: pointer;
  }

  .th-content {
    display: flex;
    align-items: center;
    gap: 6px;

    .sort-icon {
      font-size: 12px;
      color: currentColor;
    }
  }
</style>
