<div class="mb-10">
    <div class="lg:hidden">
        <livewire:navbar />
    </div>

    <div class="flex gap-5">
        <div class="hidden lg:block w-62 fixed">
            <livewire:sidebar />
        </div>
        <div class="mt-5 w-full lg:ml-70">
            <div>
                <div>
                    <h1 class="text-2xl md:text-3xl font-bold">About Me</h1>
                    <p class="mt-2 mb-5">A short overview of my background.</p>
                </div>
                <div class="text-[15px] sm:text-[16px] md:text-[17px] font-light leading-relaxed">
                    <p class="mb-2">
                        Hello! Thank you for visiting my personal website. My name is Aidiel Putra Perdana, and I am a
                        student majoring in Informatics Engineering at Universitas Pahlawan. I am a Fullstack Web
                        Developer
                        with a focus on building web applications using Laravel, Livewire, and Tailwind CSS, aiming to
                        create applications that are efficient, well-structured, and user-friendly.
                    </p>
                    <p class="mb-2">
                        I enjoy learning new technologies and solving technical challenges, from designing intuitive
                        interfaces to organizing backend systems effectively. Although I do not yet have professional
                        work
                        experience, I actively work on personal projects to improve my skills and gain practical
                        experience
                        in real-world web development.
                    </p>
                    <p class="mb-2">
                        I believe that good communication and teamwork are essential for success in software
                        development. I
                        am enthusiastic about learning, collaborating with others, and contributing to projects that
                        have a
                        meaningful impact.
                    </p>
                </div>
            </div>
            <hr class="my-7">
            <div>
                <div>
                    <div class="flex items-center gap-2">
                        <i class="fa-solid fa-school "></i>
                        <h1 class="text-xl"> Education</h1>
                    </div>
                    <p class="mt-2 mb-5">A brief overview of my Education.</p>
                </div>
                <div>
                    <div class="border-2 rounded-xl p-5 mb-5 gap-5 bg-neutral-700/10 sm:flex items-center"
                        :class="darkMode ? 'border-gray-400/10' : 'border-neutral-800/10'">
                        <img src="images/logo_univ.png" alt="Logo Universitas Pahlawan" class="w-14 sm:w-16 lg:w-20">
                        <div class="mt-2">
                            <h1 class="text-lg">Universitas Pahlawan</h1>
                            <div class="font-light text-sm mt-1 space-y-1">
                                <p>Bachelor's Degree in Informatics Engineering</p>
                                <p>2025 - Present</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <hr class="my-7">
            <div>
                <div>
                    <div class="flex items-center gap-2">
                        <i class="fas fa-briefcase"></i>
                        <h1 class="text-xl"> Career</h1>
                    </div>
                    <p class="mt-2 mb-5">A brief overview of my career.</p>
                </div>
                <div>
                    <div class="border-2 rounded-xl p-5 mb-5 gap-5 bg-neutral-700/10 sm:flex"
                        :class="darkMode ? 'border-gray-400/10' : 'border-neutral-800/10'">
                        <img src="images/logo_hks.png" alt="Logo Universitas Pahlawan"
                            class="w-14 h-14 sm:w-16 sm:h-16 lg:w-20 lg:h-20 rounded-xl">
                        <div class="mt-2 sm:mt-0">
                            <h1 class="text-lg">Fullstack Web Developer</h1>
                            <div class="font-light text-sm mt-1 space-y-1">
                                <div class="flex items-center gap-2">
                                    <a href="https://hizra.co.id/" class="hover:underline hover:underline-offset-1">Pt.
                                        Hizratech
                                        Konsultan Servis</a>
                                    <span>&#8226;</span>
                                    <p>Pekanbaru, Riau, Indonesia.</p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <p>July 2024 - October 2024</p>
                                    <span>&#8226;</span>
                                    <p>Internship</p>
                                    <span>&#8226;</span>
                                    <p>Onsite</p>
                                </div>
                            </div>
                            <div>
                                <p class="mt-2 font-medium text-sm">Responsibilities:</p>
                                <ul class="list-disc text-sm ml-5">
                                    <li>Built responsive and interactive web apps using Next.js, TypeScript, and
                                        Tailwind CSS.</li>
                                    <li>Collaborated with team members to improve performance, fix bugs, and enhance
                                        user experience.</li>
                                    <li>Gained practical experience in fullstack web development workflows.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
