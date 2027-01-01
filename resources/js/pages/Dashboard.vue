<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { dashboard } from '@/routes';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
        ],
    },
});

interface Project {
    id: number;
    title: string;
    category: string;
    image: string | null;
    created_at: string;
}

defineProps<{
    totalProjects: number;
    webProjects: number;
    gameProjects: number;
    recentProjects: Project[];
}>();
</script>

<template>
    <Head title="Dashboard" />

    <div class="flex h-full flex-1 flex-col gap-6 overflow-x-auto p-6">
        <!-- Dashboard Heading -->
        <div>
            <h1 class="text-2xl font-bold tracking-tight">
                Welcome to Your Portfolio Dashboard
            </h1>

            <p class="mt-2 text-sm text-muted-foreground">
                Manage your portfolio projects and monitor your work.
            </p>
        </div>

        <!-- Project Statistics -->
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <!-- Total Projects -->
            <div
                class="rounded-xl border border-sidebar-border bg-white p-6 shadow-sm dark:bg-sidebar"
            >
                <p class="text-sm font-medium text-muted-foreground">
                    Total Projects
                </p>

                <h2 class="mt-3 text-4xl font-bold">
                    {{ totalProjects }}
                </h2>

                <p class="mt-2 text-sm text-muted-foreground">
                    Projects in your portfolio
                </p>
            </div>

            <!-- Web Development -->
            <div
                class="rounded-xl border border-sidebar-border bg-white p-6 shadow-sm dark:bg-sidebar"
            >
                <p class="text-sm font-medium text-muted-foreground">
                    Web Development
                </p>

                <h2 class="mt-3 text-4xl font-bold">
                    {{ webProjects }}
                </h2>

                <p class="mt-2 text-sm text-muted-foreground">
                    Web development projects
                </p>
            </div>

            <!-- Game Development -->
            <div
                class="rounded-xl border border-sidebar-border bg-white p-6 shadow-sm dark:bg-sidebar"
            >
                <p class="text-sm font-medium text-muted-foreground">
                    Game Development
                </p>

                <h2 class="mt-3 text-4xl font-bold">
                    {{ gameProjects }}
                </h2>

                <p class="mt-2 text-sm text-muted-foreground">
                    Game development projects
                </p>
            </div>
        </div>

        <!-- Quick Actions -->
        <div
            class="rounded-xl border border-sidebar-border bg-white p-6 shadow-sm dark:bg-sidebar"
        >
            <h2 class="text-lg font-semibold">Quick Actions</h2>

            <p class="mt-2 text-sm text-muted-foreground">
                Manage your portfolio projects quickly.
            </p>

            <div class="mt-6 flex flex-wrap gap-3">
                <Link
                    href="/projects/create"
                    class="rounded-lg bg-[#292929] px-5 py-3 text-sm font-medium text-white transition hover:bg-gray-700"
                >
                    + Add New Project
                </Link>

                <Link
                    href="/projects"
                    class="rounded-lg border border-gray-300 px-5 py-3 text-sm font-medium transition hover:bg-gray-100 dark:hover:bg-gray-800"
                >
                    Manage Projects
                </Link>

                <Link
                    href="/"
                    class="rounded-lg border border-gray-300 px-5 py-3 text-sm font-medium transition hover:bg-gray-100 dark:hover:bg-gray-800"
                >
                    View Public Portfolio
                </Link>
            </div>
        </div>

        <!-- Portfolio Information -->
        <div
            class="rounded-xl border border-sidebar-border bg-white p-6 shadow-sm dark:bg-sidebar"
        >
            <h2 class="text-lg font-semibold">Portfolio Overview</h2>

            <p class="mt-3 text-sm leading-7 text-muted-foreground">
                Your portfolio dashboard allows you to manage your academic and
                personal projects. You can add new projects, update existing
                information, upload project images, and remove projects that are
                no longer needed.
            </p>
        </div>

        <!-- Recent Projects -->
        <div
            class="rounded-xl border border-sidebar-border bg-white p-6 shadow-sm dark:bg-sidebar"
        >
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-semibold">Recent Projects</h2>

                    <p class="mt-2 text-sm text-muted-foreground">
                        Your latest portfolio additions.
                    </p>
                </div>

                <Link
                    href="/projects"
                    class="text-sm font-medium text-[#A58B68] hover:underline"
                >
                    View All
                </Link>
            </div>

            <div
                v-if="recentProjects.length === 0"
                class="mt-6 text-sm text-muted-foreground"
            >
                No projects have been added yet.
            </div>

            <div v-else class="mt-6 w-full overflow-x-auto">
                <table class="w-full min-w-[650px] text-left text-sm">
                    <thead>
                        <tr
                            class="border-b border-sidebar-border text-muted-foreground"
                        >
                            <th class="px-3 py-3 font-medium">Project</th>
                            <th class="px-3 py-3 font-medium">Category</th>
                            <th class="px-3 py-3 font-medium">Date Added</th>
                            <th class="px-3 py-3 text-right font-medium">
                                Action
                            </th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr
                            v-for="project in recentProjects"
                            :key="project.id"
                            class="border-b border-sidebar-border last:border-0"
                        >
                            <td class="px-3 py-4">
                                <div class="flex items-center gap-3">
                                    <img
                                        v-if="project.image"
                                        :src="`/storage/${project.image}`"
                                        :alt="project.title"
                                        class="h-12 w-16 rounded-md object-cover"
                                    />

                                    <div
                                        v-else
                                        class="flex h-12 w-16 items-center justify-center rounded-md bg-gray-100 text-xs text-gray-400"
                                    >
                                        No image
                                    </div>

                                    <Link
                                        :href="`/projects/${project.id}/edit`"
                                        class="font-medium transition hover:text-[#A58B68] hover:underline"
                                    >
                                        {{ project.title }}
                                    </Link>
                                </div>
                            </td>

                            <td class="px-3 py-4 text-muted-foreground">
                                {{ project.category }}
                            </td>

                            <td class="px-3 py-4 text-muted-foreground">
                                {{
                                    new Date(
                                        project.created_at,
                                    ).toLocaleDateString()
                                }}
                            </td>

                            <td class="px-3 py-4 text-right">
                                <Link
                                    :href="`/projects/${project.id}/edit`"
                                    class="font-medium text-[#A58B68] hover:underline"
                                >
                                    Edit
                                </Link>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
