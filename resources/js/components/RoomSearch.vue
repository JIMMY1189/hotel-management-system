<script setup>
import { ref, watch } from 'vue';

const query = ref('');
const status = ref('all');

const emit = defineEmits(['filter-change']);

function emitFilter() {
    emit('filter-change', {
        query: query.value.trim().toLowerCase(),
        status: status.value,
    });
}

watch([query, status], emitFilter, { immediate: true });

function resetFilters() {
    query.value = '';
    status.value = 'all';
}
</script>

<template>
    <div class="bg-slate-900 rounded-xl border border-slate-800 p-4 shadow-sm">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center text-sm">
            <div class="md:col-span-6">
                <label class="sr-only" for="room-live-search">အခန်း ရှာရန်</label>
                <input
                    id="room-live-search"
                    v-model="query"
                    type="text"
                    placeholder="အခန်းနံပါတ်၊ အမျိုးအစား သို့မဟုတ် အထပ် ဖြင့် ချက်ချင်းရှာရန်..."
                    class="w-full rounded-lg bg-slate-950 border border-slate-700 text-slate-100 placeholder-slate-500 px-3.5 py-2 focus:border-indigo-500 focus:outline-none"
                />
            </div>

            <div class="md:col-span-4">
                <label class="sr-only" for="room-live-status">အခြေအနေ ရွေးရန်</label>
                <select
                    id="room-live-status"
                    v-model="status"
                    class="w-full rounded-lg bg-slate-950 border border-slate-700 text-slate-100 px-3 py-2 focus:border-indigo-500 focus:outline-none"
                >
                    <option value="all">အခြေအနေ အားလုံး</option>
                    <option value="available">ရရှိနိုင်သည် (available)</option>
                    <option value="occupied">ဧည့်သည်ရှိသည် (occupied)</option>
                    <option value="cleaning">သန့်ရှင်းနေသည် (cleaning)</option>
                    <option value="maintenance">ပြင်ဆင်နေသည် (maintenance)</option>
                </select>
            </div>

            <div class="md:col-span-2 flex justify-end">
                <button
                    type="button"
                    @click="resetFilters"
                    class="w-full rounded-lg border border-slate-700 bg-slate-800 hover:bg-slate-700 text-slate-200 px-3 py-2 text-xs font-medium transition cursor-pointer"
                >
                    ပြန်ရှင်းမည်
                </button>
            </div>
        </div>
    </div>
</template>