<x-layout>
    <div class="mx-auto flex w-full max-w-6xl flex-col items-center gap-10 p-2.5">
        <section id="about" class="flex flex-row items-center gap-20">
                <img
                    src="https://file.garden/akKwbN_l8hKnlUCW/Iza%20website/icon.webp"
                    class="rounded-full flex-grow-0 flex-shrink-0 w-87.5 h-87.5 border-8 border-secondary" alt="icon">
                <div class="bg-secondary rounded-2xl min-h-40 w-90 p-2">
                    <p class="text-pretty">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam consectetur, odio at tincidunt lacinia,
                        justo neque pellentesque velit, a iaculis lectus urna vitae augue. Quisque ac orci ac dolor iaculis
                        cursus eget nec ligula. Integer vitae aliquam justo. Nam et ex vehicula, faucibus sapien vitae,
                    </p>
                </div>
        </section>

        <section id="illustrations" class="flex flex-col w-full text-center gap-7.5 mx-auto">
            <h1>Illustrations</h1>

            <div class="w-full h-100 bg-primary">

            </div>
        </section>

        <section id="" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 justify-content-center">
            @foreach ($images as $image)
                <img
                    src="{{$image}}"
                    alt="meow"
                    class="aspect-square w-full object-cover"
                    oncontextmenu="return false;"
                >
            @endforeach
        </section>

        <section id="contact" class="">test</section>
        blablabla
        <hr class="border-t-3 text-secondary">
    </div>
</x-layout>
