<x-layout>
    <div class="mx-auto min-h-screen max-w-4xl bg-background px-4 py-4 rounded-lg sm:px-6 sm:max-w-4xl lg:mx-auto lg:px-8">
        <section id="home" class=" grid grid-cols-2 gap-4 sm:">
                <div class="flex flex-row flex-nowrap content-center justify-content-center items-center">
                    <img src="https://images.bonnier.cloud/files/ill/production/20250424103610/Hvorgamlekunnedinoerneblive-scaled.jpg" class="rounded-full flex-grow-0 flex-shrink-0" alt="icon">
                </div>
                <div class="">
                    <p class="text-center text-pretty text-base">
                        Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam consectetur, odio at tincidunt lacinia, justo neque pellentesque velit, a iaculis lectus urna vitae augue. Quisque ac orci ac dolor iaculis cursus eget nec ligula. Integer vitae aliquam justo. Nam et ex vehicula, faucibus sapien vitae, pretium urna. Sed blandit quam nec nisi luctus sodales. Suspendisse potenti. Sed pellentesque arcu pulvinar mi fermentum convallis. Morbi mi sapien, commodo eu orci vel, varius iaculis dolor. Donec sagittis nisl vitae neque posuere cursus quis in tortor.
                    </p>
                </div>
        </section>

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
