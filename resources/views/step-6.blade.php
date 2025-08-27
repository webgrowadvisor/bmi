@include('inc.head')
<title>Step 6 : {{ ProName() }}</title>
<meta name="description" content="Welcome to {{ ProName() }}">
<meta name="keywords" content="Welcome to {{ ProName() }}">
<link rel="stylesheet" href="{{ asset('bmi/css/step.min.css')}}">
@include('inc.header')
<main>
  <header class="logo Step" data-step="6">
    <div class="container row justify-content-between align-items-center">
      <div class="col-auto"><button onclick="history.back();">Back</button></div>
      <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/logo.svg')}}" alt="{{ ProName() }}" width="260" height="52">
      <div class="col-auto fs-4 fw-semibold text-end">6/6</div>
    </div>
  </header>
  <section class="py-md-5 py-4">
    <form action="{{route('nextstep6')}}" method="POST" class="container text-center">
      @csrf
      <h1 class="fw-bold lh-sm mb-md-4 mb-3">We've prepared your personalized BMI report, where should we send ?</h1>
      <div class="input-group d-inline-flex justify-content-center m-auto">
        <span class="input-group-text  border-dark border-opacity-25 px-md-4 px-3 bgthm" for="email"><svg viewBox="0 0 37 26" width="28" height="20"><path d="M24,14.5l-3,3a3.5,3.5,0,0,1-5,0l-3-3L2,26H35ZM2,0,17.6,16a1.4,1.4,0,0,0,2,0L35,0ZM0,2V24L11.5,13ZM25.5,13,37,24V2Z"/></svg></span>
        <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" class="form-control text-start p-md-3 m-0 p-2 border-dark border-opacity-25" id="email" placeholder="Enter Your Email Here">
      </div>
      @error('email') <span class="text-danger text-xs mt-1">{{ $message }}</span> @enderror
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
      <button class="btn btn-black arrow" type="submit">Get My Free Report</button>
      <div class="TestiBox text-start border border-dark border-opacity-25 rounded-3 p-3 d-flex flex-column gap-3 align-items-start streview mt-md-5 mt-4">
        <div class="ImgName d-flex gap-4 align-items-md-start align-items-center w-100">
          <picture>
            <source srcset="{{ asset('bmi/img/user16.webp')}}" type="image/webp">
            <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/user16.jpg')}}" alt="User" width="66" height="66" class="rounded-circle object-fit-cover">
          </picture>
          <div class="d-flex flex-column fs-6 fw-semibold lh-sm align-items-md-start align-items-center gap-1">
            <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/5-star.svg')}}" alt="5-star" width="120" height="20" class="w-auto">
            <span>George Walker</span>
            Phoenix, AZ
          </div>
        </div>
        <p class="lh-base fw-semibold m-0">My BMI told me more than any diet app ever did. It explained why my body was holding onto fat.</p>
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