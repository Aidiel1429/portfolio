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
                <h1 class="text-2xl md:text-3xl font-bold">Contact Me</h1>
                <p class="mt-2 mb-5">Feel free to reach out if you’d like to collaborate, ask questions, or just say
                    hello.</p>
            </div>

            <div>
                <form>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-0 sm:gap-5">
                        <input type="text" placeholder="Your Name" class="w-full mb-5 p-3 rounded-xl border-2"
                            :class="darkMode ? 'bg-neutral-700/10 border-gray-400/10 text-white placeholder-gray-300' :
                                'bg-white border-neutral-800/10 text-black placeholder-gray-600'">
                        <input type="email" placeholder="Your Email" class="w-full mb-5 p-3 rounded-xl border-2"
                            :class="darkMode ? 'bg-neutral-700/10 border-gray-400/10 text-white placeholder-gray-300' :
                                'bg-white border-neutral-800/10 text-black placeholder-gray-600'">
                    </div>
                    <textarea placeholder="Your Message" name="pesan" cols="30" rows="10" class="w-full p-3 rounded-xl border-2"
                        :class="darkMode ? 'bg-neutral-700/10 border-gray-400/10 text-white placeholder-gray-300' :
                            'bg-white border-neutral-800/10 text-black placeholder-gray-600'"></textarea>
                </form>
            </div>
            <div class="flex items-center my-5">
                <hr class="grow border-t-2" :class="darkMode ? 'border-gray-400/30' : 'border-neutral-800/30'">
                <span class="mx-4">OR</span>
                <hr class="grow border-t-2" :class="darkMode ? 'border-gray-400/30' : 'border-neutral-800/30'">
            </div>

            <div>
                <div class="flex flex-col sm:flex-row gap-5">
                    <a href="mailto:aidielputraperdana2006@gmail.com" target="_blank" rel="noopener noreferrer">
                        <button
                            class="w-full sm:w-auto px-5 py-3 rounded-xl border-2 flex items-center gap-3 justify-center cursor-pointer"
                            :class="darkMode ? 'bg-neutral-700/10 border-gray-400/10 text-white hover:bg-neutral-700/20' :
                                'bg-white border-neutral-800/10 text-black hover:bg-neutral-100'">
                            <i class="fa-solid fa-envelope"></i>
                            <span>Email Me</span>
                        </button>
                    </a>
                    <a href="https://www.linkedin.com/in/aidiel-putra-perdana-828b3b281/" target="_blank"
                        rel="noopener noreferrer">
                        <button
                            class="w-full sm:w-auto px-5 py-3 rounded-xl border-2 flex items-center gap-3 justify-center cursor-pointer"
                            :class="darkMode ? 'bg-neutral-700/10 border-gray-400/10 text-white hover:bg-neutral-700/20' :
                                'bg-white border-neutral-800/10 text-black hover:bg-neutral-100'">
                            <i class="fa-brands fa-linkedin"></i>
                            <span>LinkedIn</span>
                        </button>
                    </a>
                    <a href="https://github.com/Aidiel1429" target="_blank" rel="noopener noreferrer">
                        <button
                            class="w-full sm:w-auto px-5 py-3 rounded-xl border-2 flex items-center gap-3 justify-center cursor-pointer"
                            :class="darkMode ? 'bg-neutral-700/10 border-gray-400/10 text-white hover:bg-neutral-700/20' :
                                'bg-white border-neutral-800/10 text-black hover:bg-neutral-100'">
                            <i class="fa-brands fa-github"></i>
                            <span>GitHub</span>
                        </button>
                    </a>
                    <a href="https://www.tiktok.com/@ensjbrj" target="_blank" rel="noopener noreferrer">
                        <button
                            class="w-full sm:w-auto px-5 py-3 rounded-xl border-2 flex items-center gap-3 justify-center cursor-pointer"
                            :class="darkMode ? 'bg-neutral-700/10 border-gray-400/10 text-white hover:bg-neutral-700/20' :
                                'bg-white border-neutral-800/10 text-black hover:bg-neutral-100'">
                            <i class="fa-brands fa-tiktok"></i>
                            <span>Tiktok</span>
                        </button>
                    </a>
                    <a href="https://www.instagram.com/dielxz_/" target="_blank" rel="noopener noreferrer">
                        <button
                            class="w-full sm:w-auto px-5 py-3 rounded-xl border-2 flex items-center gap-3 justify-center cursor-pointer"
                            :class="darkMode ? 'bg-neutral-700/10 border-gray-400/10 text-white hover:bg-neutral-700/20' :
                                'bg-white border-neutral-800/10 text-black hover:bg-neutral-100'">
                            <i class="fa-brands fa-instagram"></i>
                            <span>Instagram</span>
                        </button>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
