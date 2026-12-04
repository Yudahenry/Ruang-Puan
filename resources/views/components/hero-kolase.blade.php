@php
    $ada = fn ($nama) => file_exists(public_path("images/$nama"));
@endphp
<div class="lg:col-span-5 relative mx-auto w-full max-w-sm sm:max-w-md lg:max-w-none overflow-hidden" style="aspect-ratio: 4 / 5;">
    {{-- Titik-titik --}}
    <div aria-hidden="true" class="absolute" style="top:2%;left:0;width:45%;height:35%;background-image:radial-gradient(#53364B55 1.2px,transparent 1.2px);background-size:16px 16px;"></div>

    {{-- Lingkaran besar --}}
    <div aria-hidden="true" class="absolute rounded-full" style="top:6%;left:12%;width:80%;aspect-ratio:1;background:linear-gradient(150deg,#D9836A,#E8B7A6);"></div>

    {{-- Blok kertas dan garis tipis --}}
    <div aria-hidden="true" class="absolute" style="bottom:8%;left:2%;width:34%;height:34%;background-color:#E6DCD3;background-image:linear-gradient(#53364B22 1px,transparent 1px),linear-gradient(90deg,#53364B22 1px,transparent 1px);background-size:18px 18px;"></div>
    <div aria-hidden="true" class="absolute rounded-full" style="top:14%;right:1%;width:34%;aspect-ratio:1;border:1px solid #53364B66;"></div>
    <div aria-hidden="true" class="absolute" style="bottom:5%;right:0;width:62%;height:24%;background:#53364B;clip-path:polygon(0 70%,14% 48%,27% 55%,42% 28%,55% 36%,70% 10%,84% 18%,100% 0,100% 100%,0 100%);"></div>

    {{-- Objek utama --}}
    @if ($ada('hero-perempuan.png'))
        <img src="{{ asset('images/hero-perempuan.png') }}" alt="Potret perempuan dengan ekspresi tenang" class="absolute object-contain object-bottom" style="bottom:5%;left:8%;width:84%;height:86%;">
    @else
        <div class="absolute overflow-hidden" style="bottom:12%;left:19%;width:64%;height:72%;border-radius:999px 999px 20px 20px;border:6px solid #F6F2EF;">
            <img src="{{ asset('images/hero_ruang.jpg') }}" alt="Dua perempuan berbincang di sebuah ruang yang hangat" class="w-full h-full object-cover">
        </div>
    @endif

    @if ($ada('hero-pintu.png'))
        <img src="{{ asset('images/hero-pintu.png') }}" alt="" class="absolute object-contain object-bottom" style="bottom:9%;right:0;width:32%;">
    @endif
    @if ($ada('hero-tanaman.png'))
        <img src="{{ asset('images/hero-tanaman.png') }}" alt="" class="absolute object-contain object-bottom" style="bottom:7%;right:-2%;width:36%;transform:scaleX(-1) rotate(-6deg);">
    @endif

    {{-- Detail editorial --}}
    <div aria-hidden="true" class="absolute rounded-full" style="top:9%;left:10%;width:9%;aspect-ratio:1;background:#D9A441;"></div>
    <div aria-hidden="true" class="absolute text-xs text-plum" style="top:50%;right:0;width:20%;border-bottom:1px solid #53364B;text-align:right;">01</div>
</div>
