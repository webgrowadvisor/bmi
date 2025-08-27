@include('inc.head')
<title>Step 1 : {{ ProName() }}</title>
<meta name="description" content="Welcome to {{ ProName() }}">
<meta name="keywords" content="Welcome to {{ ProName() }}">
<link rel="stylesheet" href="{{ asset('bmi/css/step.min.css')}}">
@include('inc.header')
<main>
  <header class="logo Step" data-step="1">
    <div class="container row justify-content-between align-items-center">
      <div class="col-auto"><button onclick="history.back();">Back</button></div>
      <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/logo.svg')}}" alt="{{ ProName() }}" width="260" height="52">
      <div class="col-auto fs-4 fw-semibold text-end">1/6</div>
    </div>
  </header>
  <section class="py-md-5 py-4">  
    <form action="{{route('nextstep1')}}" method="POST" class="container text-center">
      @csrf
      <h1 class="fw-bold lh-sm mb-md-5 mb-4">What name should we put on your BMI results ?</h1>
      <input type="text" name="full_name" value="{{ old('full_name', $user->full_name ?? '') }}" class="form-control p-md-3 p-2 border-dark border-opacity-25" placeholder="Enter Your Full Name">
      @error('full_name') <span class="text-danger text-xs mt-1">{{ $message }}</span> @enderror
      {{-- <input type="text" name="phone_no" value="{{ old('phone_no', $user->phone_no ?? '') }}" class="form-control p-md-3 p-2 border-dark border-opacity-25 mt-md-4 mt-3" placeholder="Enter Your Mobile Number">
      @error('phone_no') <span class="text-danger text-xs mt-1">{{ $message }}</span> @enderror --}}
      <div class="RadioBtn mt-md-4 mt-3">
        <div>
          <input type="radio" {{ (old('gender', $user->gender ?? '') == 'male') ? 'checked' : '' }} class="btn-check" value="male" name="gender" id="male" autocomplete="off" checked>
          <label class="btn Nobtn border rounded-2 p-md-3 p-2 pb-md-0 pe-md-0 pb-0 border-dark border-opacity-25" for="male">
            Male
            <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/man.svg')}}" alt="man" width="110" height="99">
          </label>
        </div>
        <div>
          <input type="radio" {{ (old('gender', $user->gender ?? '') == 'female') ? 'checked' : '' }} class="btn-check" value="female" name="gender" id="female" autocomplete="off">
          <label class="btn Nobtn border rounded-2 p-md-3 p-2 pb-md-0 pe-md-0 pb-0 border-dark border-opacity-25" for="female">
            Female
            <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/woman.svg')}}" alt="woman" width="110" height="99">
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
            <source srcset="{{ asset('bmi/img/user11.webp')}}" type="image/webp">
            <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/user11.jpg')}}" alt="User" width="66" height="66" class="rounded-circle object-fit-cover">
          </picture>
          <div class="d-flex flex-column fs-6 fw-semibold lh-sm align-items-md-start align-items-center gap-1">
            <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/5-star.svg')}}" alt="5-star" width="120" height="20" class="w-auto">
            <span>Laura Parker</span>
            Charlotte, NC
          </div>
        </div>
        <p class="lh-base fw-semibold m-0">One look at my BMI and I knew I couldn’t keep doing nothing. That was the shift.</p>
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