<template>
  <div class="d-flex align-items-center justify-content-center p-3">
    <span class="text-muted display-6">Login</span>
  </div>
  <!-- <form class="w-100 card" method="POST" action="/login"> -->
  <form class="w-100 card" method="POST">
    <section class="px-4 mt-4 mb-2">
      <input type="hidden" name="_token" :value="csrf_token" />
      <div class="mb-3">
        <label for="email" class="form-label">Email Address : </label>
        <input id="email" class="form-control" type="email" name="email" placeholder="email@example.com" />
      </div>

      <div class="mb-4">
        <label for="password" class="form-label">Password : </label>
        <div class="input-group">
          <input id="password" class="form-control" name="password" type="password" placeholder="********" />
          <span class="input-group-text" id="basic-addon1">
            <i class="bi-eye-fill"></i>
          </span>
        </div>
      </div>

      <div class="d-flex justify-content-start">
        <div class="btn-group" role="group">
          <input id="remember" name="remember" type="checkbox" class="btn-check" />
          <label for="remember" class="btn btn-sm btn-outline-warning-subtle">Remember me</label>
        </div>
      </div>
    </section>

    <section class="d-flex flex-column px-4 my-3">
      <button class="w-100 btn btn-lg btn-primary-subtle mb-3" type="submit">
        Login
      </button>
      <button class="w-100 mb-3 btn btn-lg btn-outline-danger-subtle" type="reset">Cancel</button>

    </section>
  </form>
</template>

<script setup>
import { computed } from 'vue';

const csrf_token = computed(() => document.querySelector('meta[name="csrf-token"]').content)
</script>
