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
                <h1 class="text-2xl md:text-3xl font-bold">Certificates</h1>
                <p class="mt-2 mb-5">A curated collection of certificates I have earned throughout my academic and
                    professional journey.</p>
            </div>
            <div class="mt-5 grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div class="border-2 rounded-xl bg-neutral-700/10 h-auto"
                    :class="darkMode ? 'border-gray-400/10' : 'border-neutral-800/10'">
                    <div class="bg-white rounded-t-xl">
                        <img src="images/sertif.jpg" alt="sertifikat"
                            class="w-full max-h-1/3 object-contain rounded-t-xl">
                    </div>
                    <div class="p-5 space-y-3">
                        <h1 class="font-bold text-md">Lorem ipsum dolor sit amet consectetur adipisicing
                            elit. Totam tempore
                            error obcaecati
                            autem.</h1>
                        <div class="text-sm space-y-2">
                            <p>Pt. Hizratech Konsultan Servis</p>
                            <p>issued on</p>
                            <p>October 2024</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
