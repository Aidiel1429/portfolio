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
                <h1 class="text-2xl md:text-3xl font-bold">Projects</h1>
                <p class="mt-2 mb-5">Projects that reflect my skills, creativity, and development journey.</p>
            </div>
            <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-5">
                @for ($i = 0; $i < 3; $i++)
                    <div class="border-2 rounded-xl bg-neutral-700/10 h-auto"
                        :class="darkMode ? 'border-gray-400/10' : 'border-neutral-800/10'">
                        <div class="bg-white rounded-t-xl">
                            <img src="images/sertif.jpg" alt="sertifikat"
                                class="w-full h-52 object-contain rounded-t-xl">
                        </div>
                        <div class="p-5 space-y-3">
                            <h1 class="font-bold text-lg">devinity.my.id</h1>
                            <div class="text-sm space-y-2">
                                <p class="line-clamp-3">Lorem ipsum dolor sit amet consectetur adipisicing elit.
                                    Similique, eos explicabo nisi
                                    iste reprehenderit necessitatibus aperiam quam et tempore velit. Itaque minima
                                    adipisci
                                    dolor, voluptas et ex numquam quos earum consequatur hic facere totam veniam eaque
                                    placeat id, dignissimos incidunt minus consectetur possimus nihil soluta?
                                    Consectetur
                                    repudiandae inventore hic quidem!</p>
                                <div class="flex gap-3 items-center mt-5">
                                    @for ($j = 0; $j < 3; $j++)
                                        <div
                                            class="p-1 rounded-lg bg-[#E34F26] w-8 h-8 flex justify-center items-center">
                                            <svg role="img" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"
                                                class="fill-current text-white">
                                                <path
                                                    d="M1.5 0h21l-1.91 21.563L11.977 24l-8.564-2.438L1.5 0zm7.031 9.75l-.232-2.718 10.059.003.23-2.622L5.412 4.41l.698 8.01h9.126l-.326 3.426-2.91.804-2.955-.81-.188-2.11H6.248l.33 4.171L12 19.351l5.379-1.443.744-8.157H8.531z" />
                                            </svg>
                                        </div>
                                    @endfor
                                </div>
                            </div>
                        </div>
                    </div>
                @endfor
            </div>
        </div>
    </div>
</div>
