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
  <section class="pt-4">
    <picture>
      <source srcset="{{ asset('bmi/img/loadbg.webp')}}" type="image/webp">
      <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/loadbg.png')}}" alt="loadbg" width="1600" height="760" class="bgimg">
    </picture>
    <div class="container row justify-content-center text-center Report">
      <div class="col-xxl-7 col-xl-8 col-lg-9 col-md-11">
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
      <!-- <div class="col-12">
        <div class="TestiBox text-start border border-dark border-opacity-25 rounded-3 p-3 d-flex flex-column gap-3 align-items-start streview mt-md-5 mt-4">
          <div class="ImgName d-flex gap-4 align-items-md-start align-items-center w-100">
            <picture>
              <source srcset="{{ asset('bmi/img/user23.webp')}}" type="image/webp">
              <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/user23.jpg')}}" alt="User" width="66" height="66" class="rounded-circle object-fit-cover">
            </picture>
            <div class="d-flex flex-column fs-6 fw-semibold lh-sm align-items-md-start align-items-center gap-1">
              <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/5-star.svg')}}" alt="5-star" width="120" height="20" class="w-auto">
              <span>Emily Carter</span>
              Austin, TX
            </div>
          </div>
          <p class="lh-base fw-semibold m-0">Getting a real BMI report felt more personal than stepping on a scale.  I knew I had to act.</p>
        </div>
      </div> -->
    </div>
  </section>
</main>

@include('inc.footer')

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
</body>
</html>