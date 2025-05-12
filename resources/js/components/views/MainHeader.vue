<template>
    <div class="container">
        <p class="user_name">{{ userName }}</p>
    </div>

</template>

<script setup>
import {headerData} from '@/services/HeaderService'

const {userName} = headerData()
</script>
