<script setup>
import AdminHeader from '../components/admin/AdminHeader.vue'
import AdminSidebar from '../components/admin/AdminSidebar.vue'
import AdminFooter from '../components/admin/AdminFooter.vue'
</script>

<template>
    <div>
        <AdminHeader />
        <AdminSidebar />
        <main class="ml-64 pt-20 p-6">
            <RouterView />
        </main>
        <AdminFooter />
    </div>
</template>