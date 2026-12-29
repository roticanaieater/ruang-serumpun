@extends('layouts.main')
@section('title')
@section('content')

<section id="top" class="relative min-h-[300px] sm:min-h-[340px] lg:min-h-[390px] pt-[72px] flex items-center justify-center bib-hero-fallback overflow-hidden">
    <!-- Gambar Latar Buku / Perpustakaan (dengan fallback otomatis bila offline) -->
    <img
      src="https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=1920&q=80"
      alt="Background Ruang Serumpun"
      onerror="this.style.display='none';"
      class="absolute inset-0 w-full h-full object-cover object-center opacity-55 scale-[1.02]"
    />

    <div class="absolute inset-0 bg-serumpun-dark/75"></div>
    <div class="absolute inset-0 bg-gradient-to-b from-serumpun-dark/65 via-serumpun-dark/45 to-serumpun-dark/90"></div>

    <!-- Garis halus editorial di tepi bawah hero -->
    <div class="absolute bottom-0 inset-x-0 h-[3px] bg-gradient-to-r from-transparent via-serumpun-yellow/70 to-transparent"></div>

    <!-- Teks Hero -->
    <div class="relative z-10 max-w-3xl mx-auto px-5 sm:px-6 text-center py-12 sm:py-16">
      {{-- <p class="text-[11px] sm:text-xs font-semibold uppercase tracking-[0.26em] text-serumpun-yellow/90 mb-3">
        Katalog Rujukan Serumpun
      </p> --}}
      <h1 class="font-serif font-medium text-white text-4xl sm:text-6xl lg:text-[68px] tracking-[0.14em] leading-none uppercase">
        Tentang Kami
      </h1>
      {{-- <p class="mt-4 sm:mt-5 text-sm sm:text-base lg:text-[17px] text-kelabu-5/90 font-normal leading-relaxed max-w-2xl mx-auto">
        Telusuri sumber rujukan primer dan sekunder yang menjadi landasan dokumentasi sejarah, budaya, bahasa, falsafah, tokoh, serta BangsaPedia Nusantara.
      </p> --}}

    </div>
  </section>
  <section>
    <p>
        
Lorem ipsum dolor sit amet, consectetur adipiscing elit. Duis at mollis sem. In sagittis elementum dolor, vitae sollicitudin neque elementum in. Donec sagittis pretium nulla, at aliquet dui tempus id. Nunc tristique lacinia lacus, nec rutrum quam pretium quis. Phasellus ut auctor est. Morbi condimentum leo ac mi aliquam varius. Aenean quis odio a purus dictum dictum. Fusce eu accumsan augue. Morbi bibendum interdum justo, sit amet eleifend dui volutpat id. Maecenas sed diam gravida, dignissim leo sed, dictum quam. Etiam sed nisl nisl.

Etiam sit amet diam consectetur, tincidunt velit nec, rhoncus lorem. Nam sed porttitor nibh. Integer sed nisl eget nulla congue maximus. Ut a venenatis velit. Quisque sed elit est. Nulla suscipit lorem sed ipsum finibus, sit amet pretium felis tincidunt. Maecenas efficitur eu libero in vulputate.

Aliquam sem ante, semper fermentum ante et, dignissim fringilla diam. Nulla est velit, tempor pharetra bibendum ullamcorper, posuere non ante. Sed felis massa, convallis ut nisi non, imperdiet interdum ipsum. Cras a lacus eros. Fusce ultricies tincidunt velit, pharetra finibus est dapibus vel. Proin consectetur eros id sem pretium pretium sed sed urna. Phasellus iaculis nunc vitae molestie vulputate. Suspendisse eget posuere ligula, ac hendrerit enim. Sed accumsan vitae nisl et ullamcorper. Nullam ac eros egestas, finibus leo eleifend, volutpat dui. Donec pharetra felis molestie, finibus metus eu, pretium justo.

Orci varius natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus. Praesent placerat hendrerit ipsum id sollicitudin. Vivamus eget diam justo. Nunc vitae lacus luctus, suscipit nulla ac, semper lacus. Curabitur libero turpis, volutpat quis commodo a, ullamcorper vel ex. Nunc ac ullamcorper massa. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia curae; Etiam hendrerit vestibulum fermentum. Aliquam malesuada porta tellus, sit amet volutpat risus scelerisque faucibus.

Pellentesque egestas lobortis sapien, sit amet aliquet mauris porta accumsan. Mauris consequat neque molestie sollicitudin tempor. Sed in erat pretium, pretium velit quis, auctor sapien. Proin elementum dapibus finibus. Praesent eget nisi metus. Interdum et malesuada fames ac ante ipsum primis in faucibus. Suspendisse nec condimentum mi, sit amet cursus lectus. Integer ut malesuada erat. Sed eget tincidunt purus. Suspendisse in felis interdum, dictum nisi in, porta risus.
    </p>
  </section>

@endsection