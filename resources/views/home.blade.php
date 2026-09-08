<x-layout>
    <div class="mx-auto min-h-screen w-full max-w-6xl bg-background px-4 py-4 rounded-lg sm:px-6 lg:px-8">
        <section id="home" class="">ello</section>
        this stuff here


        <section id="images" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 justify-content-center">
            @foreach ($images as $image)
                <img
                    src="{{$image['imgUrl'] }}"
                    alt="meow"
                    class="aspect-square w-full object-cover"
                >
            @endforeach
        </section>

        <section id="test" class="">test</section>
        blablabla
        <hr class="border-t-3 text-secondary">
    </div>
</x-layout>
