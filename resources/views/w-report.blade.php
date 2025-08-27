@include('inc.head')
<title>Report : {{ ProName() }}</title>
<meta name="description" content="Welcome to {{ ProName() }}">
<meta name="keywords" content="Welcome to {{ ProName() }}">
<link rel="stylesheet" href="{{ asset('bmi/css/step.min.css')}}">
@include('inc.header')
<main>
  <header class="logo Step" data-step="6">
    <div class="container row justify-content-between align-items-center">
      <div class="col-auto">
        <button onclick="history.back();">Back</button>
      </div>
      <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/logo.svg')}}" alt="{{ ProName() }}" width="260" height="52">
      <div class="col-auto fs-4 fw-semibold text-end">
        <!-- 6/6 -->
      </div>
    </div>
  </header>
  <section class="py-md-5 py-4">
    <div class="container row justify-content-center text-center Report">
      <div class="col-xxl-7 col-xl-8 col-lg-9 col-md-11">
        {{-- <svg viewBox="0 0 22 9" fill="none" stroke="#000" stroke-linecap="round" width="320" height="122">
          <path d="M11,8V1" stroke="#64fda4"/>
          <path d="M1,8V7M3,8V7M5,8V6M7,8V5M9,8V3M21,7V8M19,7V8M17,6V8M15,5V8M13,3V8"/>
        </svg>
        <h1 class="fw-bold lh-sm mb-md-3 mb-2">Doctor-approved insights loading — this won’t take long.</h1>
        <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/portion.svg')}}" alt="portion" width="72" height="72" class="w-auto portion">
        <h2 class="fw-semibold fs-6 mt-md-3 mt-2">Randomized clinical trials have found that keto dieters lost more body fat than those on low-fat diets</h2>
        <div class="py-md-3 py-2">
          <span class="d-block">
            <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/luck.svg')}}" alt="luck" width="18" height="18"> Your information is safe with us.</span>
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
        </div> --}}
        <div class="video">
          <div class="videobox">
            <video autoplay muted loop playsinline preload="metadata" loading="lazy" id="myVideo">
              <source src="{{ asset('bmi/img/report-video.mp4')}}" type="video/mp4">
            </video>
          </div>
        </div>
        <div class="progress border my-2" role="progressbar" aria-label="Example with label" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100">
          <div class="progress-bar bgthm" id="progress" style="width:0%">0%</div>
        </div>
        <h2 class="h5" style="letter-spacing:5px">LOADING...</h2>
        <div class="d-flex flex-column gap-3 px-xl-5 pt-5 fw-medium fs-6 ReportList">
          <div class="d-flex justify-content-between">Calculating Your BMI... 
            <div class="loader">
              <svg viewBox="0 0 10 10"><line x1="5" y1="2.5" x2="5" y2=".5"/><path d="M5,7.5v2M9.5,5h-2m-5,0H.5M8.3,1.9,6.8,3.3m-5-1.4L3.2,3.3m.1,3.5L1.8,8.3M6.7,6.8,8.3,8.3"/></svg>
              <svg viewBox="0 0 8 6" class="check"><path d="M7,1l-4,4-2-2"/></svg>
            </div>
          </div>
          <div class="d-flex justify-content-between">Comparing Your BMI Now... 
            <div class="loader">
              <svg viewBox="0 0 10 10"><line x1="5" y1="2.5" x2="5" y2=".5"/><path d="M5,7.5v2M9.5,5h-2m-5,0H.5M8.3,1.9,6.8,3.3m-5-1.4L3.2,3.3m.1,3.5L1.8,8.3M6.7,6.8,8.3,8.3"/></svg>
              <svg viewBox="0 0 8 6" class="check"><path d="M7,1l-4,4-2-2"/></svg>
            </div>
          </div>
          <div class="d-flex justify-content-between">Getting Scientific Recommendation... 
            <div class="loader">
              <svg viewBox="0 0 10 10"><line x1="5" y1="2.5" x2="5" y2=".5"/><path d="M5,7.5v2M9.5,5h-2m-5,0H.5M8.3,1.9,6.8,3.3m-5-1.4L3.2,3.3m.1,3.5L1.8,8.3M6.7,6.8,8.3,8.3"/></svg>
              <svg viewBox="0 0 8 6" class="check"><path d="M7,1l-4,4-2-2"/></svg>
            </div>
          </div>
          <div class="d-flex justify-content-between">Preparing Your Personalized BMI Report... 
            <div class="loader">
              <svg viewBox="0 0 10 10"><line x1="5" y1="2.5" x2="5" y2=".5"/><path d="M5,7.5v2M9.5,5h-2m-5,0H.5M8.3,1.9,6.8,3.3m-5-1.4L3.2,3.3m.1,3.5L1.8,8.3M6.7,6.8,8.3,8.3"/></svg>
              <svg viewBox="0 0 8 6" class="check"><path d="M7,1l-4,4-2-2"/></svg>
            </div>
          </div>
        </div>
      </div>
      <div class="col-12">
        <div class="TestiBox text-start border border-dark border-opacity-25 rounded-3 p-3 d-flex flex-column gap-3 align-items-start streview mt-md-5 mt-4">
          <div class="ImgName d-flex gap-4 align-items-md-start align-items-center w-100">
            <picture>
              <source srcset="{{ asset('bmi/img/user22.webp')}}" type="image/webp">
              <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/user22.jpg')}}" alt="User" width="66" height="66" class="rounded-circle object-fit-cover">
            </picture>
            <div class="d-flex flex-column fs-6 fw-semibold lh-sm align-items-md-start align-items-center gap-1">
              <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/5-star.svg')}}" alt="5-star" width="120" height="20" class="w-auto">
              <span>Emma Brooks</span>
              Phoenix, AZ
            </div>
          </div>
          <p class="lh-base fw-semibold m-0">I used to chase diet trends. Seeing my BMI finally showed me what my body actually needed.</p>
        </div>
      </div>
    </div>
  </section>
</main>


<script>
    document.getElementById("myVideo").playbackRate = .5;
    const bar = document.getElementById('progress');
    let percentage = 0;
    const duration = 5000; // 4 seconds
    const intervalTime = 40;
    const steps = duration / intervalTime;
    const stepSize = 100 / steps;

    const interval = setInterval(() => {
      percentage += stepSize;
      if (percentage >= 100) {
        percentage = 100;
        clearInterval(interval);
          
        window.location.href = '{{ route('finalreport') }}';
        
      }
      bar.style.width = percentage + "%";
      bar.innerText = Math.round(percentage) + "%";
    }, intervalTime);
</script>
@include('inc.footer')
</body>
</html>