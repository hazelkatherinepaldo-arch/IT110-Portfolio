<script setup lang="ts">
import { ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import { dashboard, login } from '@/routes';

const menuOpen = ref(false);

const skills = [
    'HTML',
    'CSS',
    'JavaScript',
    'PHP',
    'Python',
    'C',
    'Vue.js',
    'Laravel',
    'SQLite',
    'Git',
];

interface Project {
    id: number;
    title: string;
    description: string;
    category: string;
    image: string | null;
    project_url: string | null;
}

defineProps<{
    projects: Project[];
}>();

const email = 'hazelkatherine4@gmail.com';
const year = new Date().getFullYear();

const closeMenu = () => {
    menuOpen.value = false;
};
</script>

<template>
    <Head title="Home | Hazel Katherine Paldo">
        <meta
            name="description"
            content="Personal portfolio of Hazel Katherine Paldo, a Computer Science student and aspiring web developer."
        />
    </Head>

    <div class="min-h-screen bg-[#FAF9F6] text-[#252525]">
        <!-- Navigation -->
        <header
            class="sticky top-0 z-50 border-b border-[#EAE8E2] bg-[#FAF9F6]/95 backdrop-blur"
        >
            <nav
                class="mx-auto flex max-w-6xl items-center justify-between px-6 py-5"
            >
                <a
                    href="#home"
                    class="text-lg font-bold tracking-tight"
                    @click="closeMenu"
                >
                    HKP<span class="text-[#A58B68]">.</span>
                </a>

                <!-- Desktop Navigation -->
                <div class="hidden items-center gap-8 text-sm md:flex">
                    <a href="#home" class="transition hover:text-[#A58B68]"
                        >Home</a
                    >
                    <a href="#about" class="transition hover:text-[#A58B68]"
                        >About</a
                    >
                    <a href="#skills" class="transition hover:text-[#A58B68]"
                        >Skills</a
                    >
                    <a href="#projects" class="transition hover:text-[#A58B68]"
                        >Projects</a
                    >
                    <a href="#contact" class="transition hover:text-[#A58B68]"
                        >Contact</a
                    >
                </div>

                <div class="flex items-center gap-5">
                    <Link
                        v-if="$page.props.auth.user"
                        :href="dashboard()"
                        class="hidden rounded-full border border-[#252525] px-5 py-2 text-sm hover:bg-[#252525] hover:text-white sm:inline-block"
                    >
                        Dashboard
                    </Link>

                    <Link
                        v-else
                        :href="login()"
                        class="hidden text-sm hover:text-[#A58B68] sm:inline-block"
                    >
                        Log in
                    </Link>

                    <!-- Mobile Menu Button -->
                    <button
                        type="button"
                        class="flex h-10 w-10 items-center justify-center rounded-lg border border-[#DEDAD1] md:hidden"
                        @click="menuOpen = !menuOpen"
                        :aria-expanded="menuOpen"
                        aria-label="Toggle navigation menu"
                    >
                        <svg
                            v-if="!menuOpen"
                            xmlns="http://www.w3.org/2000/svg"
                            width="22"
                            height="22"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                        >
                            <path d="M4 7h16M4 12h16M4 17h16" />
                        </svg>

                        <svg
                            v-else
                            xmlns="http://www.w3.org/2000/svg"
                            width="22"
                            height="22"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                        >
                            <path d="m18 6-12 12M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </nav>

            <!-- Mobile Navigation -->
            <div
                v-if="menuOpen"
                class="border-t border-[#EAE8E2] bg-[#FAF9F6] px-6 py-5 md:hidden"
            >
                <div class="mx-auto flex max-w-6xl flex-col gap-5 text-sm">
                    <a href="#home" @click="closeMenu">Home</a>
                    <a href="#about" @click="closeMenu">About</a>
                    <a href="#skills" @click="closeMenu">Skills</a>
                    <a href="#projects" @click="closeMenu">Projects</a>
                    <a href="#contact" @click="closeMenu">Contact</a>

                    <Link
                        v-if="$page.props.auth.user"
                        :href="dashboard()"
                        @click="closeMenu"
                    >
                        Dashboard
                    </Link>

                    <Link v-else :href="login()" @click="closeMenu">
                        Log in
                    </Link>
                </div>
            </div>
        </header>

        <main>
            <!-- Hero Section -->
            <section
                id="home"
                class="mx-auto grid max-w-6xl items-center gap-12 px-6 py-20 md:grid-cols-2 md:py-32"
            >
                <div>
                    <p
                        class="mb-6 text-sm font-medium tracking-[0.25em] text-[#A58B68] uppercase"
                    >
                        Computer Science Student
                    </p>

                    <h1
                        class="text-5xl leading-tight font-semibold tracking-tight md:text-7xl"
                    >
                        Hello, I'm
                        <span class="block text-[#A58B68]">
                            Hazel Katherine.
                        </span>
                    </h1>

                    <p class="mt-7 max-w-lg text-base leading-8 text-[#77746E]">
                        An aspiring web developer passionate about creating
                        meaningful digital experiences through technology,
                        creativity, and continuous learning.
                    </p>

                    <div class="mt-10 flex flex-wrap gap-4">
                        <a
                            href="#projects"
                            class="rounded-full bg-[#252525] px-7 py-3 text-sm text-white transition hover:bg-[#A58B68]"
                        >
                            Explore My Work
                        </a>

                        <a
                            href="#contact"
                            class="rounded-full border border-[#D8D4CA] px-7 py-3 text-sm transition hover:border-[#252525]"
                        >
                            Get in Touch
                        </a>
                    </div>
                </div>

                <!-- Actual Profile Photo -->
                <div class="flex justify-center md:justify-end">
                    <div class="relative w-full max-w-[340px]">
                        <div
                            class="absolute -right-4 -bottom-4 h-full w-full rounded-2xl border-2 border-[#D8CCB7]"
                        ></div>

                        <img
                            src="/images/profile.png.jpg"
                            alt="Portrait of Hazel Katherine Paldo"
                            class="relative aspect-[4/5] w-full rounded-2xl object-cover object-top shadow-lg"
                        />

                        <div
                            class="absolute -bottom-5 -left-5 rounded-xl bg-white px-5 py-3 shadow-md"
                        >
                            <p
                                class="text-xs tracking-widest text-[#A58B68] uppercase"
                            >
                                Welcome to my portfolio
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- About Section -->
            <section id="about" class="border-y border-[#EAE8E2] bg-white">
                <div class="mx-auto max-w-6xl px-6 py-24">
                    <p
                        class="text-sm tracking-[0.25em] text-[#A58B68] uppercase"
                    >
                        Get to know me
                    </p>

                    <h2
                        class="mt-4 text-4xl font-semibold tracking-tight md:text-5xl"
                    >
                        About Me
                    </h2>

                    <div class="mt-10 grid gap-10 md:grid-cols-2">
                        <p class="text-lg leading-9 text-[#77746E]">
                            I am a Computer Science student at Caraga State
                            University with an interest in web development and
                            user interface design.
                        </p>

                        <p class="text-base leading-8 text-[#77746E]">
                            I enjoy exploring new technologies, developing
                            creative solutions, and turning ideas into
                            functional applications. Through academic and
                            personal projects, I continue to strengthen my
                            programming and problem-solving skills.
                        </p>
                    </div>
                </div>
            </section>

            <!-- Skills Section -->
            <section id="skills" class="mx-auto max-w-6xl px-6 py-24">
                <p class="text-sm tracking-[0.25em] text-[#A58B68] uppercase">
                    What I work with
                </p>

                <h2 class="mt-4 text-4xl font-semibold tracking-tight">
                    Technical Skills
                </h2>

                <p class="mt-5 max-w-xl leading-8 text-[#77746E]">
                    Technologies and tools I have explored through coursework,
                    projects, and independent learning.
                </p>

                <div class="mt-10 flex flex-wrap gap-3">
                    <span
                        v-for="skill in skills"
                        :key="skill"
                        class="rounded-full border border-[#DEDAD1] bg-white px-6 py-3 text-sm transition hover:border-[#A58B68] hover:text-[#A58B68]"
                    >
                        {{ skill }}
                    </span>
                </div>
            </section>

            <!-- Projects Section -->
            <section id="projects" class="bg-white">
                <div class="mx-auto max-w-6xl px-6 py-24">
                    <p
                        class="text-sm tracking-[0.25em] text-[#A58B68] uppercase"
                    >
                        Selected work
                    </p>

                    <h2
                        class="mt-4 text-4xl font-semibold tracking-tight md:text-5xl"
                    >
                        Featured Projects
                    </h2>

                    <p class="mt-5 max-w-xl leading-8 text-[#77746E]">
                        A collection of academic and personal projects that
                        represent my learning and development.
                    </p>

                    <div
                        v-if="projects.length === 0"
                        class="mt-14 rounded-xl border border-dashed border-[#DEDAD1] p-12 text-center"
                    >
                        <p class="text-[#77746E]">
                            Projects will be added soon.
                        </p>
                    </div>

                    <div
                        v-else
                        class="mt-14 grid items-stretch gap-8 md:grid-cols-2"
                    >
                        <article
                            v-for="(project, index) in projects"
                            :key="project.id"
                            class="group flex h-full flex-col overflow-hidden rounded-xl border border-[#EAE8E2] bg-[#FAF9F6] transition duration-300 hover:-translate-y-1 hover:shadow-lg"
                        >
                            <!-- Project Thumbnail -->
                            <div
                                class="h-56 shrink-0 overflow-hidden bg-[#EAE5DA]"
                            >
                                <img
                                    v-if="project.image"
                                    :src="`/storage/${project.image}`"
                                    :alt="project.title"
                                    class="h-full w-full object-cover object-top transition duration-500 group-hover:scale-105"
                                />

                                <div
                                    v-else
                                    class="flex h-full items-center justify-center text-sm text-[#77746E]"
                                >
                                    No project image available
                                </div>
                            </div>

                            <!-- Project Information -->
                            <div class="flex flex-1 flex-col p-8">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-[#A58B68]">
                                        {{ String(index + 1).padStart(2, '0') }}
                                    </span>

                                    <span
                                        class="text-xs tracking-wider text-[#77746E] uppercase"
                                    >
                                        {{ project.category }}
                                    </span>
                                </div>

                                <h3 class="mt-7 text-2xl font-semibold">
                                    {{ project.title }}
                                </h3>

                                <p class="mt-5 flex-1 leading-8 text-[#77746E]">
                                    {{ project.description }}
                                </p>

                                <!-- View Project Button -->
                                <div
                                    class="mt-8 border-t border-[#EAE8E2] pt-6"
                                >
                                    <a
                                        v-if="project.project_url"
                                        :href="project.project_url"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-2 rounded-full bg-[#252525] px-6 py-3 text-sm text-white transition hover:bg-[#A58B68]"
                                    >
                                        View Project
                                        <span aria-hidden="true">↗</span>
                                    </a>

                                    <span v-else class="text-sm text-[#A58B68]">
                                        Academic Project
                                    </span>
                                </div>
                            </div>
                        </article>
                    </div>
                </div>
            </section>

            <!-- Contact Section -->
            <section id="contact" class="mx-auto max-w-6xl px-6 py-24">
                <p class="text-sm tracking-[0.25em] text-[#A58B68] uppercase">
                    Let's connect
                </p>

                <h2
                    class="mt-4 max-w-2xl text-4xl leading-tight font-semibold tracking-tight md:text-5xl"
                >
                    Have a project or an idea in mind?
                </h2>

                <p class="mt-6 max-w-xl leading-8 text-[#77746E]">
                    I'm always interested in learning, collaborating, and
                    exploring opportunities to create something meaningful.
                </p>

                <div
                    class="mt-9 flex flex-col items-start gap-4 sm:flex-row sm:items-center"
                >
                    <a
                        :href="`mailto:${email}`"
                        class="rounded-full bg-[#252525] px-8 py-4 text-sm text-white transition hover:bg-[#A58B68]"
                    >
                        Email Me
                    </a>

                    <span class="text-sm break-all text-[#77746E]">
                        {{ email }}
                    </span>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <footer class="border-t border-[#EAE8E2] bg-white">
            <div
                class="mx-auto flex max-w-6xl flex-col justify-between gap-4 px-6 py-8 text-sm text-[#77746E] md:flex-row"
            >
                <p>© {{ year }} Hazel Katherine Paldo. All rights reserved.</p>

                <a href="#home" class="hover:text-[#A58B68]"> Back to top ↑ </a>
            </div>
        </footer>
    </div>
</template>
