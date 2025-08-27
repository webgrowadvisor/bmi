@include('inc.head')
<title>Normal Weight : {{ ProName() }}</title>
<meta name="description" content="Welcome to {{ ProName() }}">
<meta name="keywords" content="Welcome to {{ ProName() }}">
<link rel="stylesheet" href="{{ asset('bmi/css/index.min.css')}}">
@include('inc.header')
<main>
  <header class="logo">
    <div class="container">
      <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/logo.svg')}}" alt="{{ ProName() }}" width="260" height="52">
    </div>
  </header>
  <section class="Sec1 Home pt-5">
    <div class="container row row-gap-4">
      <div class="col-12 text-center fs-6 fw-semibold">According to your medically guided BMI profile...</div>
      <div class="col-12 text-center pe-xxl-5 pe-xl-3 d-flex flex-column justify-content-between">
        <div>
          <h2 class="h1 fw-bold lh-sm mb-4">{{capitalize_words($user->full_name)}}, Your BMI is  {{ $user->bmi }} kg/m<sup>2</sup>. Which is <span class="thm1">Normal</span></h2>
          <h3 class="fs-6 fw-semibold">Clinical evidence confirms 4-6 lbs can be lost in your first week. Our approach is expert-backed and customized using your BMI for  fat burn.</h3>
        </div>
        <div class="ReviewU justify-content-center my-xl-4">
          <div class="USer">
            <picture>
              <source srcset="{{ asset('bmi/img/user6.webp')}}" type="image/webp">
              <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/user6.jpg')}}" alt="User" width="64" height="64" class="first shadow">
            </picture>
            <picture>
              <source srcset="{{ asset('bmi/img/user5.webp')}}" type="image/webp">
              <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/user5.jpg')}}" alt="User" width="64" height="64" class="shadow">
            </picture>
          </div>
          <div class="text-center text-md-start">
            <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/5-star.svg')}}" alt="5-star" width="142" height="29" class="w-auto">
            <h4 class="fs-6 m-0 mt-1 fw-semibold">Trusted by Millions Across the Globe</h4>
          </div>
        </div>
      </div>
    </div>
  </section>
  <section class="Sec1 SecBg pt-5">
    <div class="container row row-gap-4 mb-4 justify-content-center">
      <div class="col-lg-6">
        <div class="border rounded-3 p-3 p-xl-4 bg-white border-dark border-opacity-25 h-100 d-flex flex-column justify-content-between Meter">
          <picture>
            <source srcset="{{ asset('bmi/img/trusted.webp')}}" type="image/webp">
            <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/trusted.png')}}" alt="User" width="48" height="48">
          </picture>
          <svg viewBox="0 0 355 184">
            <path d="M315,65A178,178,0,0,0,232,9L227,26a160,160,0,0,1,74,50Z" fill="var(--orenge)"/><path d="M35,72A178,178,0,0,0,0,178H18A160,160,0,0,1,49,82Z" fill="var(--blue)"/><path d="M120,10A177,177,0,0,0,40,65L54,76a160,160,0,0,1,72-50Z" fill="var(--thm1)"/><path d="M224,6a177,177,0,0,0-96,1l5,17a159,159,0,0,1,87-1Z" fill="var(--yellow)"/><path d="M355,177A178,178,0,0,0,320,72L306,82a160,160,0,0,1,32,95Z" fill="var(--red)"/>
            <!--Blue Arrow-->
            <!-- <path d="M181,148l-8,31L61,132Z"/><circle cx="177" cy="163" r="21" fill="var(--blue)"/><circle cx="177" cy="163" r="11"/> -->
            <!--Green Arrow-->
            <path d="M190,154l-26,19L107,66Z"/><circle cx="177" cy="163" r="21" fill="var(--thm1)"/><circle cx="177" cy="163" r="11"/>
            <!--Yellow Arrow-->
            <!-- <path d="M193,163H162l16-120Z"/><circle cx="177" cy="163" r="21" fill="var(--yellow)"/><circle cx="177" cy="163" r="11"/> -->
            <!--Orenge Arrow-->
            <!-- <path d="M189,173l-25-19L249,68Z"/><circle cx="177" cy="163" r="21" fill="var(--orenge)"/><circle cx="177" cy="163" r="11"/> -->
            <!--Red Arrow-->
            <!-- <path d="M181,178l-8-31,120-16Z"/><circle cx="177" cy="163" r="21" fill="var(--red)"/><circle cx="177" cy="163" r="11"/> -->
          </svg>
          <div class="d-flex MeterInfo flex-column flex-md-row fs-6 gap-3 align-items-center mt-3 justify-content-between">
            <div>
              <span>Your BMI is</span>
              <span class="fs-2 fw-semibold thm1">{{ $user->bmi }} kg/m<sup>2</sup></span>
            </div>
            <a href="#" class="btn btn-thm1 noicon m-0">{{ getBmiCategory($user->bmi) }}</a>
          </div>
        </div>
      </div>
    </div>
    <div class="container row row-gap-4">
      <div class="col-lg-3 col-6">
        <div class="border rounded-3 p-3 p-xl-4 bg-white border-dark border-opacity-25 h-100 text-center fw-semibold d-flex flex-column justify-content-between align-items-center">
          <h3 class="fs-6 fw-semibold">Gender</h3>
          <h4 class="fs-1 fw-semibold m-0">{{ ucfirst($user->gender) }}</h4>
          {{-- <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/gen.svg')}}" alt="gen" width="48" height="48"> --}}
        </div>
      </div>
      <div class="col-lg-3 col-6">
        <div class="border rounded-3 p-3 p-xl-4 bg-white border-dark border-opacity-25 h-100 text-center fw-semibold d-flex flex-column justify-content-between align-items-center">
          <h3 class="fs-6 fw-semibold">AGE</h3>
          <h4 class="fs-1 fw-semibold m-0">{{ \Carbon\Carbon::createFromFormat('d-m-Y', $user->dob)->age }}</h4>
        </div>
      </div>
      <div class="col-lg-3 col-6">
        <div class="border rounded-3 p-3 p-xl-4 bg-white border-dark border-opacity-25 h-100 text-center fw-semibold d-flex flex-column justify-content-between align-items-center">
          <h3 class="fs-6 fw-semibold">Length, Cm</h3>
          <h4 class="fs-1 fw-semibold m-0">{{ preg_replace('/\s*cm$/i', '', $user->height) }}</h4>
        </div>
      </div>
      <div class="col-lg-3 col-6">
        <div class="border rounded-3 p-3 p-xl-4 bg-white border-dark border-opacity-25 h-100 text-center fw-semibold d-flex flex-column justify-content-between align-items-center">
          <h3 class="fs-6 fw-semibold">Weight, lbs</h3>
          <h4 class="fs-1 fw-semibold m-0">{{ $user->weight }}</h4>
        </div>
      </div>
      <div class="col-12 text-center">
        <div class="border rounded-3 p-3 p-xl-4 bg-white border-dark border-opacity-25 fw-semibold text-start">
          <h3 class="fs-1 fw-semibold text-md-start text-center">BMI</h3>
          <p>Healthy BMI range: 18.5 kg/m2 - 25 kg/m2</p>
          <p>Healthy weight for the height ({{ $user->height }}): {{ $healthyMin }} kg – {{ $healthyMax }} kg</p>
          <p>Your BMI: {{ $user->bmi }} ({{ $bmiCategory }})</p>
          <p>BMI Prime: {{ $bmiPrime }}</p>
          <p>Ponderal Index: {{ $ponderalIndex }} kg/m3</p>
        </div>
        <a href="#" class="btn btn-thm noicon text-black" data-bs-toggle="modal" data-bs-target="#shareModal">
          <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/share.svg')}}" alt="share" width="32" height="32"> 
          Share BMI Calculator
        </a>

      </div>
    </div>
  </section>
</main>

<!-- Modal -->
<div class="modal fade" id="shareModal" tabindex="-1" aria-labelledby="shareModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-4">
      <h5 class="modal-title mb-3" id="shareModalLabel">Share BMI Calculator</h5>
          <div class="social-share">
              <a href="https://wa.me/?text={{ urlencode('Check your BMI Report: ' . $shareUrl) }}" target="_blank" class="btn btn-thm w-100">
                  WhatsApp
              </a>

              <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($shareUrl) }}" target="_blank" class="btn btn-thm w-100">
                  <img src="https://www.acetestgroup.com/frontend/img/facebook-i-w.svg" width="24"> Facebook
              </a>

              <a href="https://twitter.com/intent/tweet?text={{ urlencode('Check this BMI Report') }}&url={{ urlencode($shareUrl) }}" target="_blank" class="btn btn-thm w-100">
                  <img src="https://www.acetestgroup.com/frontend/img/twitter-i-x-w.svg" width="24"> Twitter
              </a>

              <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode($shareUrl) }}&title={{ urlencode('BMI Report') }}" target="_blank" class="btn btn-thm w-100">
                  <img src="https://www.acetestgroup.com/frontend/img/linkedin-i-w.svg" width="24"> LinkedIn
              </a>

              <a href="#" onclick="navigator.clipboard.writeText('{{ $shareUrl }}'); alert('Link copied!')" class="btn btn-thm w-100">
                   Copy Link
              </a>
          </div>
    </div>
  </div>
</div>

@include('inc.footer')
</body>
</html>