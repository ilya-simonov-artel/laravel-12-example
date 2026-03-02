import {createApp, h} from 'vue'
import {createInertiaApp} from '@inertiajs/vue3'
import Layout from './Layout.vue'
import '@mdi/font/css/materialdesignicons.css'
import type {Component} from 'vue'

type PageComponent = Component & { layout?: Component | ((page: Component) => Component) }

createInertiaApp({
  resolve: async name => {
    const pages = import.meta.glob('./Pages/**/*.vue') as Record<string, () => Promise<{ default: PageComponent }>>
    const page = await pages[`./Pages/${name}.vue`]()
    page.default.layout = page.default.layout || Layout
    return page.default
  },
  setup({el, App, props, plugin}) {
    createApp({render: () => h(App, props)})
      .use(plugin)
      .mount(el)
  },
}).then(r => {
})
