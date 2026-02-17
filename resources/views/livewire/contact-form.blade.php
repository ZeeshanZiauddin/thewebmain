<div class="shadow-md border border-gray-200 px-4 py-3 rounded-2xl bg-white">
    <form wire:submit.prevent="submit">
        <div class="space-y-4">

            <div>
                <div class="relative">
                    <input type="text" required wire:model="name" id="hs-tac-input-name" class="peer p-3 sm:p-4 block w-full bg-gray-100 border-transparent rounded-lg sm:text-sm text-gray-800 placeholder:text-transparent focus:border-yellow-500 focus:ring-yellow-500 disabled:opacity-50  disabled:opacity-50 disabled:pointer-events-none
                                            focus:pt-6
                                            focus:pb-2
                                            not-placeholder-shown:pt-6
                                            not-placeholder-shown:pb-2
                                            autofill:pt-6
                                            autofill:pb-2
                                            @error('name')
                                                border-red-500
                                                ring-red-500
                                               @enderror
                                            " placeholder="Name">
                    <label for="hs-tac-input-name" class="absolute top-0 start-0 p-3 sm:p-4 h-full text-gray-500 text-sm truncate pointer-events-none transition ease-in-out duration-100 border border-transparent peer-disabled:opacity-50 peer-disabled:pointer-events-none
                                         peer-focus:text-xs
                                         peer-focus:-translate-y-1.5
                                         peer-focus:text-blue-600
                                         peer-not-placeholder-shown:text-xs
                                         peer-not-placeholder-shown:-translate-y-1.5
                                         peer-not-placeholder-shown:text-yellow-600">Name</label>
                </div>
                @error('name')
                <span class="text-red-500 text-xs">{{ $message }}</span>
                @enderror
            </div>



            <div>
                <div class="relative">
                    <input type="email" required wire:model="email" id="hs-tac-input-email" class="peer p-3 sm:p-4 block w-full bg-gray-100 border-transparent rounded-lg sm:text-sm text-gray-800 placeholder:text-transparent focus:border-yellow-500 focus:ring-yellow-500 disabled:opacity-50  disabled:opacity-50 disabled:pointer-events-none
                                            focus:pt-6
                                            focus:pb-2
                                            not-placeholder-shown:pt-6
                                            not-placeholder-shown:pb-2
                                            autofill:pt-6
                                            autofill:pb-2
                                            @error('email')
                                                border-red-500
                                               @enderror
                                            " placeholder="Email">
                    <label for="hs-tac-input-email" class="absolute top-0 start-0 p-3 sm:p-4 h-full text-gray-500 text-sm truncate pointer-events-none transition ease-in-out duration-100 border border-transparent peer-disabled:opacity-50 peer-disabled:pointer-events-none
                                         peer-focus:text-xs
                                         peer-focus:-translate-y-1.5
                                         peer-focus:text-blue-600
                                         peer-not-placeholder-shown:text-xs
                                         peer-not-placeholder-shown:-translate-y-1.5
                                         peer-not-placeholder-shown:text-blue-500">Email</label>
                </div>
                @error('email')
                <span class="text-red-500 text-xs">{{ $message }}</span>
                @enderror
            </div>

            <div>
                <div class="relative">
                    <input type="text" wire:model="phone" required id="hs-tac-input-phone" class="peer p-3 sm:p-4 block w-full bg-gray-100 border-transparent rounded-lg sm:text-sm text-gray-800 placeholder:text-transparent focus:border-yellow-500 focus:ring-yellow-500 disabled:opacity-50  disabled:opacity-50 disabled:pointer-events-none
                                        focus:pt-6
                                        focus:pb-2
                                        not-placeholder-shown:pt-6
                                        not-placeholder-shown:pb-2
                                        autofill:pt-6
                                        autofill:pb-2
                                        @error('phone')
                                            border-red-500
                                           @enderror
                                        " placeholder="Phone">
                    <label for="hs-tac-input-phone" class="absolute top-0 start-0 p-3 sm:p-4 h-full text-gray-500 text-sm truncate pointer-events-none transition ease-in-out duration-100 border border-transparent peer-disabled:opacity-50 peer-disabled:pointer-events-none
                                           peer-focus:text-xs
                                           peer-focus:-translate-y-1.5
                                           peer-focus:text-blue-600
                                           peer-not-placeholder-shown:text-xs
                                           peer-not-placeholder-shown:-translate-y-1.5
                                           peer-not-placeholder-shown:text-blue-500">Phone</label>
                </div>
                @error('phone')
                <span class="text-red-500 text-xs">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <div class="relative">
                    <input type="text" wire:model="whatsapp" id="hs-tac-input-phone" class="peer p-3 sm:p-4 block w-full bg-gray-100 border-transparent rounded-lg sm:text-sm text-gray-800 placeholder:text-transparent focus:border-yellow-500 focus:ring-yellow-500 disabled:opacity-50  disabled:opacity-50 disabled:pointer-events-none
                                        focus:pt-6
                                        focus:pb-2
                                        not-placeholder-shown:pt-6
                                        not-placeholder-shown:pb-2
                                        autofill:pt-6
                                        autofill:pb-2
                                          @error('whatsapp')
                                            border-red-500
                                           @enderror
                                        " placeholder="Phone">
                    <label for="hs-tac-input-phone" class="absolute top-0 start-0 p-3 sm:p-4 h-full text-gray-500 text-sm truncate pointer-events-none transition ease-in-out duration-100 border border-transparent peer-disabled:opacity-50 peer-disabled:pointer-events-none
                                           peer-focus:text-xs
                                           peer-focus:-translate-y-1.5
                                           peer-focus:text-blue-600
                                           peer-not-placeholder-shown:text-xs
                                           peer-not-placeholder-shown:-translate-y-1.5
                                           peer-not-placeholder-shown:text-blue-500
                                         
                                           ">Whatsapp (Optional)</label>
                </div>
                @error('whatsapp')
                <span class="text-red-500 text-xs">{{ $message }}</span>
                @enderror
            </div>
            <div class="grid grid-cols-2 gap-x-2">
                <div>
                    <div class="relative">
                        <input type="text" wire:model="from" id="hs-tac-input-from" class="peer p-3 sm:p-4 block w-full bg-gray-100 border-transparent rounded-lg sm:text-sm text-gray-800 placeholder:text-transparent focus:border-yellow-500 focus:ring-yellow-500 disabled:opacity-50  disabled:opacity-50 disabled:pointer-events-none
                                        focus:pt-6
                                        focus:pb-2
                                        not-placeholder-shown:pt-6
                                        not-placeholder-shown:pb-2
                                        autofill:pt-6
                                        autofill:pb-2" placeholder="City, Country, Airport....">
                        <label for="hs-tac-input-company" class="absolute top-0 start-0 p-3 sm:p-4 h-full text-gray-500 text-sm truncate pointer-events-none transition ease-in-out duration-100 border border-transparent peer-disabled:opacity-50 peer-disabled:pointer-events-none
                                        peer-focus:text-xs
                                        peer-focus:-translate-y-1.5
                                        peer-focus:text-blue-600
                                        peer-not-placeholder-shown:text-xs
                                        peer-not-placeholder-shown:-translate-y-1.5
                                        peer-not-placeholder-shown:text-blue-500">Departure</label>
                    </div>
                    @error('from')
                    <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>
                <div>
                    <div class="relative">
                        <input type="text" wire:model="to" id="hs-tac-input-to" class="peer p-3 sm:p-4 block w-full bg-gray-100 border-transparent rounded-lg sm:text-sm text-gray-800 placeholder:text-transparent focus:border-yellow-500 focus:ring-yellow-500 disabled:opacity-50  disabled:opacity-50 disabled:pointer-events-none
                                        focus:pt-6
                                        focus:pb-2
                                        not-placeholder-shown:pt-6
                                        not-placeholder-shown:pb-2
                                        autofill:pt-6
                                        autofill:pb-2 " placeholder="City, Country, Airport....">
                        <label for="hs-tac-input-company" class="absolute top-0 start-0 p-3 sm:p-4 h-full text-gray-500 text-sm truncate pointer-events-none transition ease-in-out duration-100 border border-transparent peer-disabled:opacity-50 peer-disabled:pointer-events-none
                                        peer-focus:text-xs
                                        peer-focus:-translate-y-1.5
                                        peer-focus:text-blue-600
                                        peer-not-placeholder-shown:text-xs
                                        peer-not-placeholder-shown:-translate-y-1.5
                                        peer-not-placeholder-shown:text-blue-500">Destination</label>
                    </div>
                    @error('to')
                    <span class="text-red-500 text-xs">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Textarea -->
            <div>
                <div class="relative">
                    <textarea id="hs-tac-message" class="peer p-3 sm:p-4 block w-full bg-gray-100 border-transparent rounded-lg sm:text-sm text-gray-800 placeholder:text-transparent focus:border-yellow-500 focus:ring-yellow-500 disabled:opacity-50  disabled:opacity-50 disabled:pointer-events-none
                                        focus:pt-6
                                        focus:pb-2
                                        not-placeholder-shown:pt-6
                                        not-placeholder-shown:pb-2
                                        autofill:pt-6
                                        autofill:pb-2" placeholder="This is a textarea placeholder"
                        data-hs-textarea-auto-height></textarea>
                    <label for="hs-tac-message" class="absolute top-0 start-0 p-3 sm:p-4 h-full text-gray-500 text-sm truncate pointer-events-none transition ease-in-out duration-100 border border-transparent peer-disabled:opacity-50 peer-disabled:pointer-events-none
                                        peer-focus:text-xs
                                        peer-focus:-translate-y-1.5
                                        peer-focus:text-blue-600
                                        peer-not-placeholder-shown:text-xs
                                        peer-not-placeholder-shown:-translate-y-1.5
                                        peer-not-placeholder-shown:text-blue-500">Tell
                        us
                        about
                        your
                        Journey Plan</label>
                </div>
                @error('to')
                <span class="text-red-500 text-xs">{{ $message }}</span>
                @enderror
            </div>
            <!-- End Textarea -->
        </div>

        <div class="mt-2">
            <p class="mt-5">
                <button type="submit"
                    class="py-2 px-3 inline-flex items-center gap-x-2 text-md font-medium text-nowrap rounded-xl border border-transparent bg-yellow-400 text-black hover:bg-yellow-500 focus:outline-hidden focus:bg-yellow-500 transition disabled:opacity-50 disabled:pointer-events-none"
                    href="#">
                    Submit
                    <svg class="shrink-0 size-4 transition group-hover:translate-x-0.5 group-focus:translate-x-0.5"
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14" />
                        <path d="m12 5 7 7-7 7" />
                    </svg>
                </button>
            </p>
        </div>
    </form>

</div>