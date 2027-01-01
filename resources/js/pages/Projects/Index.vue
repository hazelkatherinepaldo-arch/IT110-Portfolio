<script setup>
import { Head, Link, router } from '@inertiajs/vue3';

defineProps({
    projects: {
        type: Array,
        default: () => [],
    },
});

const deleteProject = (id) => {
    if (confirm('Are you sure you want to delete this project?')) {
        router.delete(`/projects/${id}`);
    }
};
</script>

<template>
    <Head title="Manage Projects" />

    <div class="min-h-screen bg-[#FAF9F6] px-6 py-10 text-[#292929]">
        <div class="mx-auto max-w-6xl">
            <div class="mb-10 flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold">My Projects</h1>
                    <p class="mt-2 text-gray-500">
                        Manage your portfolio projects.
                    </p>
                </div>

                <Link
                    href="/projects/create"
                    class="rounded-lg bg-[#292929] px-5 py-3 text-sm font-medium text-white hover:bg-gray-700"
                >
                    + Add Project
                </Link>
            </div>

            <div
                v-if="projects.length === 0"
                class="rounded-xl border border-dashed border-gray-300 bg-white p-12 text-center"
            >
                <h2 class="text-xl font-semibold">No projects yet</h2>

                <p class="mt-2 text-gray-500">
                    Start building your portfolio by adding your first project.
                </p>
            </div>

            <div v-else class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <div
                    v-for="project in projects"
                    :key="project.id"
                    class="flex h-full flex-col overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm"
                >
                    <!-- Fixed Image Area -->
                    <div class="h-48 w-full shrink-0 bg-gray-50">
                        <img
                            v-if="project.image"
                            :src="`/storage/${project.image}`"
                            :alt="project.title"
                            class="h-full w-full object-cover"
                        />
                    </div>

                    <!-- Project Details -->
                    <div class="flex flex-1 flex-col p-5">
                        <p
                            class="text-xs font-semibold tracking-wide text-[#A18A68] uppercase"
                        >
                            {{ project.category }}
                        </p>

                        <h2 class="mt-2 text-xl font-bold">
                            {{ project.title }}
                        </h2>

                        <p class="mt-2 flex-1 text-sm text-gray-600">
                            {{ project.description }}
                        </p>

                        <!-- Edit and Delete Buttons -->
                        <div
                            class="mt-5 flex items-center gap-3 border-t border-gray-100 pt-4"
                        >
                            <Link
                                :href="`/projects/${project.id}/edit`"
                                class="rounded-lg bg-[#292929] px-4 py-2 text-sm font-medium text-white hover:bg-gray-700"
                            >
                                Edit Project
                            </Link>

                            <button
                                @click="deleteProject(project.id)"
                                type="button"
                                class="rounded-lg border border-red-300 px-4 py-2 text-sm font-medium text-red-600 hover:bg-red-50"
                            >
                                Delete
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
