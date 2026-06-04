<script setup lang="ts">
import AppHeader from '@/components/layout/AppHeader.vue'
import AppFooter from '@/components/layout/AppFooter.vue'
import BorrowBottomSheet from '@/components/books/BorrowBottomSheet.vue'
</script>

<template>
  <!--
    bg-white here so the hero (bg-blue-900) sits flush against the header.
    Page-level sections that need a gray background set it themselves.
  -->
  <div class="flex min-h-screen flex-col bg-white">
    <AppHeader />
    <main class="flex-1 bg-gray-50">
      <slot />
    </main>
    <AppFooter />

    <!-- Global bottom sheet -->
    <BorrowBottomSheet />
  </div>
</template>
