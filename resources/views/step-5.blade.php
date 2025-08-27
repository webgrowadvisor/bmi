@include('inc.head')
<title>Step 5 : {{ ProName() }}</title>
<meta name="description" content="Welcome to {{ ProName() }}">
<meta name="keywords" content="Welcome to {{ ProName() }}">
<link rel="stylesheet" href="{{ asset('bmi/css/step.min.css')}}">
@include('inc.header')
<main>
  <header class="logo Step" data-step="5">
    <div class="container row justify-content-between align-items-center">
      <div class="col-auto"><button onclick="history.back();">Back</button></div>
      <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/logo.svg')}}" alt="{{ ProName() }}" width="260" height="52">
      <div class="col-auto fs-4 fw-semibold text-end">5/6</div>
    </div>
  </header>
  <section class="py-md-5 py-4">
    <form action="{{route('nextstep5')}}" method="POST" class="container text-center">
      @csrf
      <h1 class="fw-bold lh-sm mb-md-4 mb-3">To analyse and get you the right support, which body shape are you closest to?</h1>
       @error('body_type') <span class="text-danger text-xs mt-1">{{ $message }}</span> @enderror
      <div class="RadioBtn Box3">
        <div>
          <input type="radio" class="btn-check" {{ (old('body_type', $user->body_type ?? '') == 'Narrow') ? 'checked' : '' }} name="body_type" id="Narrow" autocomplete="off" checked value="Narrow">
          <label class="btn Nobtn border rounded-2 p-md-3 p-2 border-dark border-opacity-25" for="Narrow">
            Narrow
            <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/man2.svg')}}" alt="man2" width="110" height="99">
          </label>
        </div>
        <div>
          <input type="radio" {{ (old('body_type', $user->body_type ?? '') == 'Trainer') ? 'checked' : '' }} class="btn-check" name="body_type" id="Trainer" autocomplete="off" value="Trainer">
          <label class="btn Nobtn border rounded-2 p-md-3 p-2 border-dark border-opacity-25" for="Trainer">
            Trainer
            <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/man.svg')}}" alt="man" width="110" height="99">
          </label>
        </div>
        <div>
          <input type="radio" {{ (old('body_type', $user->body_type ?? '') == 'Curvaceous') ? 'checked' : '' }} class="btn-check" name="body_type" id="Curvaceous" autocomplete="off" value="Curvaceous">
          <label class="btn Nobtn border rounded-2 p-md-3 p-2 border-dark border-opacity-25" for="Curvaceous">
            Curvaceous
            <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/man3.svg')}}" alt="man3" width="110" height="99">
          </label>
        </div>
      </div>
      <div class="py-md-4 py-3 text-center">
        <span class="d-block"><img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/luck.svg')}}" alt="luck" width="18" height="18"> Your information is safe with us.</span>
        <span class="d-flex gap-3 mt-2 justify-content-center">
          <picture>
            <source srcset="{{ asset('bmi/img/nortan.webp')}}" type="image/webp">
            <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/nortan.jpg')}}" alt="nortan" width="66" height="25" class="w-auto">
          </picture>
          <picture>
            <source srcset="{{ asset('bmi/img/mcafee.webp')}}" type="image/webp">
            <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/mcafee.jpg')}}" alt="mcafee" width="66" height="25" class="w-auto">
          </picture>
        </span>
      </div>
      <button class="btn btn-black arrow" type="submit">Next</button>
      <div class="TestiBox text-start border border-dark border-opacity-25 rounded-3 p-3 d-flex flex-column gap-3 align-items-start streview mt-md-5 mt-4">
        <div class="ImgName d-flex gap-4 align-items-md-start align-items-center w-100">
          <picture>
            <source srcset="{{ asset('bmi/img/user15.webp')}}" type="image/webp">
            <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/user15.jpg')}}" alt="User" width="66" height="66" class="rounded-circle object-fit-cover">
          </picture>
          <div class="d-flex flex-column fs-6 fw-semibold lh-sm align-items-md-start align-items-center gap-1">
            <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/5-star.svg')}}" alt="5-star" width="120" height="20" class="w-auto">
            <span>Ryan Lewis</span>
            Portland, OR
          </div>
        </div>
        <p class="lh-base fw-semibold m-0">I ignored the signs. But when I saw my BMI in the danger zone, I took it seriously.</p>
      </div>
      {{-- <div class="TestiBox text-start border border-dark border-opacity-25 rounded-3 p-3 d-flex flex-column gap-3 align-items-start streview mt-md-5 mt-4">
        <div class="ImgName d-flex gap-4 align-items-center w-100">
          <picture>
            <source srcset="{{ asset('bmi/img/user1.webp')}}" type="image/webp">
            <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/user1.jpg')}}" alt="User" width="66" height="66" class="rounded-circle object-fit-cover">
          </picture>
          <div class="d-flex flex-column fs-6 fw-semibold lh-sm">
            <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/5-star.svg')}}" alt="5-star" width="120" height="20" class="w-auto d-none d-lg-block">
            <span>Emily Carter</span>
            Austin, TX
          </div>
        </div>
        <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/5-star.svg')}}" alt="5-star" width="160" height="27" class="w-auto d-lg-none">
        <p class="lh-base fw-semibold m-0">Getting a real BMI report felt more personal than stepping on a scale.  I knew I had to act.</p>
      </div> --}}
    </form>
  </section>
</main>
@include('inc.footer')
</body>
</html>