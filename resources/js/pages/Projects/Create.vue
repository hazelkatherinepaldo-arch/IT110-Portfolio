<script setup>
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    title: '',
    description: '',
    category: '',
    image: null,
    project_url: '',
});

const submit = () => {
    form.post('/projects', {
        forceFormData: true,
    });
};
</script>

<template>
    <Head title="Add Project" />

    <div class="min-h-screen bg-[#FAF9F6] px-6 py-10 text-[#292929]">
        <div class="mx-auto max-w-3xl">
            <div class="mb-8">
                <Link
                    href="/projects"
                    class="text-sm text-gray-500 hover:text-gray-800"
                >
                    ← Back to Projects
                </Link>

                <h1 class="mt-5 text-3xl font-bold">Add New Project</h1>

                <p class="mt-2 text-gray-500">
                    Enter the details of your portfolio project.
                </p>
            </div>

            <FormKit
                type="form"
                :actions="false"
                @submit="submit"
                :config="{ validationVisibility: 'blur' }"
                class="space-y-6 rounded-xl border border-gray-200 bg-white p-8 shadow-sm"
            >
                <div>
                    <FormKit
                        type="text"
                        name="title"
                        label="Project Title"
                        placeholder="Enter project title"
                        v-model="form.title"
                        validation="required"
                        :validation-messages="{
                            required: 'Please enter a project title.',
                        }"
                        input-class="w-full rounded-lg border border-gray-300 px-4 py-3"
                        label-class="mb-2 block text-sm font-semibold"
                        message-class="mt-1 text-sm text-red-600"
                    />

                    <p
                        v-if="form.errors.title"
                        class="mt-1 text-sm text-red-600"
                    >
                        {{ form.errors.title }}
                    </p>
                </div>

                <div>
                    <FormKit
                        type="textarea"
                        name="description"
                        label="Description"
                        placeholder="Describe your project..."
                        v-model="form.description"
                        validation="required"
                        :validation-messages="{
                            required: 'Please enter a project description.',
                        }"
                        :rows="5"
                        input-class="w-full rounded-lg border border-gray-300 px-4 py-3"
                        label-class="mb-2 block text-sm font-semibold"
                        message-class="mt-1 text-sm text-red-600"
                    />

                    <p
                        v-if="form.errors.description"
                        class="mt-1 text-sm text-red-600"
                    >
                        {{ form.errors.description }}
                    </p>
                </div>

                <div>
                    <FormKit
                        type="select"
                        name="category"
                        label="Category"
                        placeholder="Select a category"
                        v-model="form.category"
                        :options="[
                            {
                                label: 'Web Development',
                                value: 'Web Development',
                            },
                            {
                                label: 'Game Development',
                                value: 'Game Development',
                            },
                            { label: 'UI/UX Design', value: 'UI/UX Design' },
                            { label: 'Other', value: 'Other' },
                        ]"
                        validation="required"
                        :validation-messages="{
                            required: 'Please select a project category.',
                        }"
                        input-class="w-full rounded-lg border border-gray-300 px-4 py-3"
                        label-class="mb-2 block text-sm font-semibold"
                        message-class="mt-1 text-sm text-red-600"
                    />

                    <p
                        v-if="form.errors.category"
                        class="mt-1 text-sm text-red-600"
                    >
                        {{ form.errors.category }}
                    </p>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold">
                        Project Image
                    </label>

                    <input
                        type="file"
                        accept="image/jpeg,image/png,image/webp"
                        @input="form.image = $event.target.files[0] ?? null"
                        class="w-full rounded-lg border border-gray-300 px-4 py-3"
                    />

                    <p class="mt-1 text-xs text-gray-500">
                        Upload a JPG, PNG, or WEBP image.
                    </p>

                    <p
                        v-if="form.errors.image"
                        class="mt-1 text-sm text-red-600"
                    >
                        {{ form.errors.image }}
                    </p>
                </div>

                <div>
                    <FormKit
                        type="url"
                        name="project_url"
                        label="Project URL (Optional)"
                        placeholder="https://example.com"
                        v-model="form.project_url"
                        input-class="w-full rounded-lg border border-gray-300 px-4 py-3"
                        label-class="mb-2 block text-sm font-semibold"
                        message-class="mt-1 text-sm text-red-600"
                    />

                    <p
                        v-if="form.errors.project_url"
                        class="mt-1 text-sm text-red-600"
                    >
                        {{ form.errors.project_url }}
                    </p>
                </div>

                <div
                    class="flex justify-end gap-3 border-t border-gray-100 pt-6"
                >
                    <Link
                        href="/projects"
                        class="rounded-lg border border-gray-300 px-5 py-3 text-sm font-medium hover:bg-gray-50"
                    >
                        Cancel
                    </Link>

                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="rounded-lg bg-[#292929] px-6 py-3 text-sm font-medium text-white hover:bg-gray-700 disabled:opacity-50"
                    >
                        {{ form.processing ? 'Saving...' : 'Save Project' }}
                    </button>
                </div>
            </FormKit>
        </div>
    </div>
</template>
