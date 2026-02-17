<style>
@keyframes marquee {
    0% {
        transform: translateX(0);
    }

    100% {
        transform: translateX(-100%);
    }
}

.animate-marquee {
    animation: marquee 20s linear infinite;
}


.container-block {
    container-type: inline-size;
}

@container (max-width: 1100px) {

    .container-block svg:nth-child(3),
    .container-block svg:nth-child(4) {
        display: none;
    }
}
</style>
<section class=" mt-8  bg-surface/60 p-5 sm:p-6 " data-wow-duration="0.6s" data-wow-offset="100"
    style="visibility: visible; animation-duration: 0.6s; animation-name: fadeInUp;">
    <div class="mx-auto max-w-7xl px-4 py-8 mx-auto">

        <div x-data="" x-init="$nextTick(() =&gt; {
            const content = $refs.content;
            const item = $refs.item;
            const clone = item.cloneNode(true);
            content.appendChild(clone);
        });" class="relative w-full  container-block">
            <div
                class="relative w-full mx-auto overflow-hidden text-lg italic tracking-wide text-white uppercase  max-w-7xl sm:text-xs md:text-sm lg:text-base xl:text-xl 2xl:text-2xl">
                <div x-ref="content" class="flex animate-marquee">
                    <div x-ref="item"
                        class="flex items-center justify-around flex-shrink-0 w-full py-2 space-x-4 text-white">

                        <img loading="lazy" src="{{asset('images/airline/1.png')}}" class="fill-current h-14 " alt="">
                        <img loading="lazy" src="{{asset('images/airline/2.png')}}" class="fill-current h-14" alt="">
                        <img loading="lazy" src="{{asset('images/airline/3.png')}}" class="fill-current h-14" alt="">
                        <img loading="lazy" src="{{asset('images/airline/4.png')}}" class="fill-current h-14" alt="">
                        <img loading="lazy" src="{{asset('images/airline/5.png')}}" class="fill-current h-14" alt="">
                        <img loading="lazy" src="{{asset('images/airline/6.png')}}" class="fill-current h-14" alt="">
                        <img loading="lazy" src="{{asset('images/airline/7.png')}}" class="fill-current h-14" alt="">
                        <img loading="lazy" src="{{asset('images/airline/8.png')}}" class="fill-current h-14" alt="">
                        <img loading="lazy" src="{{asset('images/airline/9.png')}}" class="fill-current h-14" alt="">
                        <img loading="lazy" src="{{asset('images/airline/10.png')}}" class="fill-current h-14" alt="">

                    </div>
                    <div x-ref="item"
                        class="flex items-center justify-around flex-shrink-0 w-full py-2 space-x-2 text-white">

                        <img loading="lazy" src="{{asset('images/airline/1.png')}}" class="fill-current h-14" alt="">
                        <img loading="lazy" src="{{asset('images/airline/2.png')}}" class="fill-current h-14" alt="">
                        <img loading="lazy" src="{{asset('images/airline/3.png')}}" class="fill-current h-14" alt="">
                        <img loading="lazy" src="{{asset('images/airline/4.png')}}" class="fill-current h-14" alt="">
                        <img loading="lazy" src="{{asset('images/airline/5.png')}}" class="fill-current h-14" alt="">
                        <img loading="lazy" src="{{asset('images/airline/6.png')}}" class="fill-current h-14" alt="">
                        <img loading="lazy" src="{{asset('images/airline/7.png')}}" class="fill-current h-14" alt="">
                        <img loading="lazy" src="{{asset('images/airline/8.png')}}" class="fill-current h-14" alt="">
                        <img loading="lazy" src="{{asset('images/airline/9.png')}}" class="fill-current h-14" alt="">
                        <img loading="lazy" src="{{asset('images/airline/10.png')}}" class="fill-current h-14" alt="">

                    </div>
                </div>
            </div>
        </div>
    </div>
</section>