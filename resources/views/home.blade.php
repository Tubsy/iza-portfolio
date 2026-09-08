<x-layout>
    <section id="home" class="">ello</section>
    this stuff here

    <div class="h-1000"></div>

    <section id= "images" class="images">
        @foreach ($images as $image)
            <img
            src="{{$image['imgUrl'] }}"
            alt="meow"
            >
        @endforeach
    </section>
    <section id="test" class="">test</section>
    blablabla
</x-layout>
