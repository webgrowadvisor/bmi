@include('inc.head')
<title>Step 3 : {{ ProName() }}</title>
<meta name="description" content="Welcome to {{ ProName() }}">
<meta name="keywords" content="Welcome to {{ ProName() }}">
<link rel="stylesheet" href="{{ asset('bmi/css/step.min.css')}}">
@include('inc.header')
<main>
  <header class="logo Step" data-step="3">
    <div class="container row justify-content-between align-items-center">
      <div class="col-auto"><button onclick="history.back();">Back</button></div>
      <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/logo.svg')}}" alt="{{ ProName() }}" width="260" height="52">
      <div class="col-auto fs-4 fw-semibold text-end">3/6</div>
    </div>
  </header>
  <section class="py-md-5 py-4">
    <form action="{{route('nextstep3')}}" method="POST" class="container text-center">
      @csrf
      <h1 class="fw-bold lh-sm mb-md-5 mb-4">What is your height ?</h1>
      <div class="d-flex gap-sm-5 gap-3 HeighBox">
        <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/man5.svg')}}" alt="man" width="66" height="25" class="w-auto">
        <div class="w-100 text-md-start">
          <div class="d-flex gap-3" id="ftinput">
            <input type="text" name="height" value="{{ old('height', $user->height ?? '') }}" class="form-control text-md-start text-center p-md-3 p-2 border-dark border-opacity-25" placeholder="Height in Ft">
            <input type="text" name="height_inch" value="{{ old('height_inch') }}" class="form-control text-md-start text-center p-md-3 p-2 border-dark border-opacity-25" placeholder="Height in inch">
          </div>
          <div class="d-none" id="cminput">
            <input type="text" name="height" value="{{ old('height', $user->height ?? '') }}" class="form-control text-md-start text-center p-md-3 p-2 border-dark border-opacity-25" placeholder="Enter Your Height in Cm">
          </div>
          <div class="RadioBtn mt-md-4 mt-3 justify-content-md-start justify-content-center">
            <div>
              <input type="radio" {{ (old('lenthtype', $user->lenthtype ?? '') == 'ft') ? 'checked' : '' }} class="btn-check" name="lenthtype" id="ft" autocomplete="off" >
              <label class="btn Nobtn border rounded-2 px-3 px-md-4 p-2 border-dark border-opacity-25" for="ft">Ft</label>
            </div>
            <div>
              <input type="radio" {{ (old('lenthtype', $user->lenthtype ?? '') == 'cm') ? 'checked' : '' }} class="btn-check" name="lenthtype" value="cm" id="cm" autocomplete="off" checked >
              <label class="btn Nobtn border rounded-2 px-3 px-md-4 p-2 border-dark border-opacity-25" for="cm">Cm</label>
            </div>
          </div>
          <div class="py-md-4 py-3 text-md-start text-center">
            <span class="d-block"><img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/luck.svg')}}" alt="luck" width="18" height="18"> Your information is safe with us.</span>
            <span class="d-flex gap-3 mt-2 justify-content-md-start justify-content-center">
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
        </div>
      </div>
      <button class="btn btn-black arrow" type="submit">Next</button>
      <div class="TestiBox text-start border border-dark border-opacity-25 rounded-3 p-3 d-flex flex-column gap-3 align-items-start streview mt-md-5 mt-4">
        <div class="ImgName d-flex gap-4 align-items-md-start align-items-center w-100">
          <picture>
            <source srcset="{{ asset('bmi/img/user13.webp')}}" type="image/webp">
            <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/user13.jpg')}}" alt="User" width="66" height="66" class="rounded-circle object-fit-cover">
          </picture>
          <div class="d-flex flex-column fs-6 fw-semibold lh-sm align-items-md-start align-items-center gap-1">
            <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/5-star.svg')}}" alt="5-star" width="120" height="20" class="w-auto">
            <span>William Harris</span>
            Los Angeles, CA
          </div>
        </div>
        <p class="lh-base fw-semibold m-0">I'd always felt stuck, but the BMI report gave me clarity. I finally understood where my weight was coming from.</p>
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
<script>
document.addEventListener('DOMContentLoaded', function () {
  const ftRadio = document.getElementById('ft');
  const cmRadio = document.getElementById('cm');
  const ftInput = document.getElementById('ftinput');
  const cmInput = document.getElementById('cminput');
  function toggleInputs() {
    if (ftRadio.checked) {
      ftInput.classList.remove('d-none');
      ftInput.classList.add('d-flex');

      cmInput.classList.remove('d-flex');
      cmInput.classList.add('d-none');
    } else if (cmRadio.checked) {
      cmInput.classList.remove('d-none');
      cmInput.classList.add('d-flex');

      ftInput.classList.remove('d-flex');
      ftInput.classList.add('d-none');
    }
  }
  ftRadio.addEventListener('change', toggleInputs);
  cmRadio.addEventListener('change', toggleInputs);
  toggleInputs();
});
</script>
</body>
</html>