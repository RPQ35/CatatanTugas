<main class="min-h-screen w-full p-10 flex flex-wrap gap-8" wire:poll.3s>

    @foreach ($data as $itu)
        {{-- wire:key using ID is required for lists that change order --}}
        <div class="flex flex-col w-fit gap-1" wire:key="note-{{ $itu->id }}">


            <button @click='modal=true; newnote=@json($itu)'
                class="hover:outline-offset-4 outline-stone-300 rounded-2xl hover:bg-[#B4DEBD] cursor-pointer outline-4 outline-offset-2">

                <section class="flex flex-col w-48">
                    <div class="bg-[#91C4C3] w-full h-12 rounded-t-2xl text-lg font-semibold text-center">
                        {{ $itu->Title }}
                    </div>
                    <div class="w-full h-36 text-ellipsis p-1 line-clamp-4">
                        {{ $itu->Text }}
                    </div>
                </section>
            </button>

            <article
                class="text-start px-1 text-slate-600 border-stone-300 font-mono border-b-2 border-l-2 border-r-2 rounded-bl-xl rounded-br-xl">
                {{ $itu->updated_at->format('d/m/Y') }}
            </article>

        </div>
    @endforeach

</main>
