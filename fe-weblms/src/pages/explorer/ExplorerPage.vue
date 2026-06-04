<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue'
import HeroSection from '@/components/explorer/HeroSection.vue'
import ActiveBorrowingSection from '@/components/explorer/ActiveBorrowingSection.vue'
import PopularBookSection from '@/components/explorer/PopularBookSection.vue'
import NewReleaseSection from '@/components/explorer/NewReleaseSection.vue'
</script>

<template>
  <AppLayout>
    <HeroSection />

    <div class="mx-auto flex w-full max-w-6xl flex-col gap-8 px-4 py-8 sm:px-6 lg:px-8">
      <ActiveBorrowingSection />
      <PopularBookSection />
      <NewReleaseSection />
    </div>
  </AppLayout>
</template>
