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
                <h1 class="text-3xl font-semibold">Hi, I'm Aidiel Putra Perdana.</h1>
                <p class="mt-3 text-xl">Fullstack Web Developer</p>
                <p class="mt-5 font-light leading-relaxed text-[15px] sm:text-[16px] md:text-[17px]">
                    Hi, I'm Aidiel Putra Perdana, a Fullstack Web Developer from Kampar, Riau.
                    I have been passionate about coding since I was 15 years old and have continuously improved my
                    skills
                    through real-world projects.
                    I enjoy learning new technologies, solving programming challenges, and creating responsive and
                    user-friendly web applications.
                    Every project is an opportunity to enhance my creativity, problem-solving abilities, and deliver
                    high-quality solutions.
                </p>
            </div>
            <hr class="my-10">
            <div>
                <div class="flex items-center gap-3 text-xl">
                    <i class="fa-solid fa-laptop-code"></i>
                    <h1>Skills</h1>
                </div>
                <p class="mt-2">Skilled in building responsive web applications.</p>
                <div class="mt-5 grid grid-cols-5 sm:grid-cols-7 md:grid-cols-10 xl:grid-cols-12 gap-3">
                    @for ($i = 0; $i < 14; $i++)
                        <div
                            class="p-3 rounded-bl-xl rounded-tr-xl bg-[#E34F26] flex justify-center items-center hover:scale-110  hover:rounded-br-xl hover:rounded-tl-xl hover:rounded-bl-none hover:rounded-tr-none  transition-all duration-200">
                            <svg role="img" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                                class="fill-current text-white">
                                <title>HTML5</title>
                                <path
                                    d="M1.5 0h21l-1.91 21.563L11.977 24l-8.564-2.438L1.5 0zm7.031 9.75l-.232-2.718 10.059.003.23-2.622L5.412 4.41l.698 8.01h9.126l-.326 3.426-2.91.804-2.955-.81-.188-2.11H6.248l.33 4.171L12 19.351l5.379-1.443.744-8.157H8.531z" />
                            </svg>
                        </div>
                    @endfor
                </div>
            </div>
        </div>
    </div>
</div>
