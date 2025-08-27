@include('inc.head')
<title>Home : {{ ProName() }}</title>
<meta name="description" content="Welcome to {{ ProName() }}">
<meta name="keywords" content="Welcome to {{ ProName() }}">
<link rel="stylesheet" href="{{ asset('bmi/css/index.min.css')}}">
<link rel="preload" as="style" href="https://cdnjs.cloudflare.com/ajax/libs/Swiper/11.0.5/swiper-bundle.min.css" onload="this.rel='stylesheet'" integrity="sha512-rd0qOHVMOcez6pLWPVFIv7EfSdGKLt+eafXh4RO/12Fgr41hDQxfGvoi1Vy55QIVcQEujUE1LQrATCLl2Fs+ag==" crossorigin="anonymous" referrerpolicy="no-referrer">
@include('inc.header')
<main>
  <header class="logo">
    <div class="container">
      <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/logo.svg')}}" alt="{{ ProName() }}" width="260" height="52">
    </div>
  </header>
  <section class="SecTop pt-4">
    <div class="container d-flex flex-column align-items-center mt-3">
      <div class="HText text-center">
        <h1 class="fw-bold lh-sm mb-md-4">Calculate Your <span class="thm1">BMI</span> & Your <span class="thm1">Fat Loss</span> Journey <span class="thm1">TODAY!</span></h1>
        <h2 class="fs-6 fw-semibold">Check Your BMI - The First Step to a Healthier You!</h2>
        <a href="{{route('step1')}}?start=new" class="btn btn-thm m-0 d-md-none">Calculate My BMI</a>
        <div class="py-md-4 py-3 text-center d-md-none">
          <span class="d-block"><img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/luck.svg')}}" alt="luck" width="18" height="18"> Your information is safe with us.</span>
          <span class="d-flex gap-3 mt-1 justify-content-center">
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
      <div class="rounded-3 mt-4 Banner">
        <picture>
          <source srcset="{{ asset('bmi/img/man.webp')}}" type="image/webp">
          <img loading="eager" fetchpriority="high" src="{{ asset('bmi/img/man.png')}}" alt="man" width="417" height="400" class="img imgman">
        </picture>
        <div class="Text text-center">
          <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/shild.svg')}}" alt="shild" width="46" height="64" class="w-auto">
          <h2 class="fs-4 lh-sm fw-bold">FAST. ACCURATE. ESSENTIAL. CHECK NOW.</h2>
          <span class="d-flex gap-2 flex-column flex-sm-row">
            <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/trustpiot.svg')}}" alt="trustpiot" width="107" height="24">
            <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/5-star.svg')}}" alt="5-star" width="142" height="24">
          </span>
          <h3 class="fw-semibold fs-4">Trusted by <strong>1 Million+</strong> Users Like You</h3>
          <a href="{{route('step1')}}?start=new" class="btn btn-thm m-0 d-md-flex d-none">Calculate My BMI</a>
        </div>
        <picture>
          <source srcset="{{ asset('bmi/img/woman.webp')}}" type="image/webp">
          <img loading="eager" fetchpriority="high" src="{{ asset('bmi/img/woman.png')}}" alt="woman" width="417" height="400" class="img imgwoman">
        </picture>
      </div>
    </div>
  </section>
  <section class="Sec1 SecBg">
    <div class="container row row-gap-4">
      <div class="col-lg-6 text-lg-start text-center pe-xxl-5 pe-xl-3 d-flex flex-column justify-content-between">
        <div>
          <h2 class="h1 fw-bold lh-sm mb-4">Know Where You Stand. Transform Where You're Going.</h2>
          <h3 class="fs-6 fw-semibold">Know Your BMI - Commit Today, See Results in 4 Weeks!</h3>
        </div>
        <div class="ReviewU my-xl-4">
          <div class="USer">
            <picture>
              <source srcset="{{ asset('bmi/img/user3.webp')}}" type="image/webp">
              <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/user3.jpg')}}" alt="User" width="64" height="64" class="first shadow">
            </picture>
            <picture>
              <source srcset="{{ asset('bmi/img/user6.webp')}}" type="image/webp">
              <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/user6.jpg')}}" alt="User" width="64" height="64" class="shadow">
            </picture>
          </div>
          <div class="text-center text-md-start">
            <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/5-star.svg')}}" alt="5-star" width="142" height="29" class="w-auto">
            <h4 class="fs-6 m-0 mt-1 fw-semibold">Trusted by Millions Across the Globe</h4>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="border rounded-3 p-3 bg-white border-dark border-opacity-25">
          <div class="graph">
            <div class="conTx fw-semibold lh-sm text-end">
              <div class="fs-3">-40lbs</div>
              Target Achieved
            </div>
            <div class="num">
              <span>220</span>
              <span class="d-none d-inline-md-block">210</span>
              <span>200</span>
              <span class="d-none d-inline-md-block">190</span>
              <span>180</span>
            </div>
            <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/garph.svg')}}" alt="garph" width="72" height="185" class="grimg">
            <div class="month">
              <span>Today</span>
              <span>20 May</span>
              <span class="d-none d-inline-md-block">10 June</span>
              <span>30 June</span>
              <span class="d-none d-inline-md-block">20 July</span>
              <span>10 August</span>
            </div>
          </div>
        </div>
        <div class="row mt-3">
          <div class="col-6">
            <div class="border rounded-3 p-3 ManWoBox d-flex gap-1 justify-content-between bg-white border-dark border-opacity-25">
              <div class="d-flex flex-column justify-content-between gap-3">
                <p class="fs-6 fw-semibold m-0">Reduced Body Mass By</p>
                <div class="fs-3 fw-semibold lh-sm">40Lbs</div>
              </div>
              <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/man.svg')}}" alt="man" width="72" height="185" class="w-auto">
            </div>
          </div>
          <div class="col-6">
            <div class="border rounded-3 p-3 ManWoBox d-flex gap-1 justify-content-between bg-white border-dark border-opacity-25">
              <div class="d-flex flex-column justify-content-between gap-3">
                <p class="fs-6 fw-semibold m-0">Reduced Body Mass By</p>
                <div class="fs-3 fw-semibold lh-sm">40Lbs</div>
              </div>
              <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/woman.svg')}}" alt="man" width="72" height="185" class="w-auto">
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <div class="bgthm light py-4">
    <div class="container">
      <div class="swiper Clients text-center">
        <div class="swiper-wrapper">
          <div class="swiper-slide">
            <picture>
              <source srcset="{{ asset('bmi/img/client1.webp')}}" type="image/webp">
              <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/client1.png')}}" alt="client1" width="280" height="80">
            </picture>
          </div>
          <div class="swiper-slide">
            <picture>
              <source srcset="{{ asset('bmi/img/client2.webp')}}" type="image/webp">
              <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/client2.png')}}" alt="client2" width="280" height="80">
            </picture>
          </div>
          <div class="swiper-slide">
            <picture>
              <source srcset="{{ asset('bmi/img/client3.webp')}}" type="image/webp">
              <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/client3.png')}}" alt="client3" width="280" height="80">
            </picture>
          </div>
          <div class="swiper-slide">
            <picture>
              <source srcset="{{ asset('bmi/img/client4.webp')}}" type="image/webp">
              <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/client4.png')}}" alt="client4" width="280" height="80">
            </picture>
          </div>
        </div>
      </div>
    </div>
  </div>
  <section class="py-5">
    <div class="container rounded-4 px-xl-5 px-lg-4 p-4 bgthm">
      <div class="fs-2 text-center d-flex align-items-center justify-content-center gap-3 fw-bold flex-md-row flex-column">
        <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/shild.svg')}}" alt="shild" width="46" height="64" class="w-auto">
        100% Accurate, Fast, and User-Friendly.
      </div>
      <div class="row my-4 row-gap-4 align-items-center justify-content-center">
        <div class="col-md-6 col-11 pe-xxl-5 pe-xl-4 pe-lg-3">
          <picture>
            <source srcset="{{ asset('bmi/img/img1.webp')}}" type="image/webp">
            <img src="{{ asset('bmi/img/img1.jpg')}}" alt="img1" width="417" height="400" class="rounded w-100">
          </picture>
        </div>
        <div class="col-md-6 text-md-start text-center">
          <h2 class="h1 fw-bold lh-sm mb-3">Erase Fat Now with Lab-Tested Formula in 2025!</h2>
          <div class="fs-6 fw-semibold">Crush one-size-fits-all diets. Our doctor-engineered system reads your BMI blueprint, benchmarks it against thousands, then unleashes cutting-edge science to obliterate fat—fast. Real research. Real results. Dominate your transformation now. No more excuses—ignite your body's full burn. Calculate Your BMI Now!</div>
          <a href="{{route('step1')}}?start=new" class="btn btn-white">Calculate My BMI</a>
        </div>
      </div>
    </div>
  </section>
  <section class="Sec2 Sec1 SecBg">
    <div class="container row justify-content-center row-gap-4">
      <div class="text-center mb-2">
        <h2 class="h1 fw-bold lh-sm mb-4">Scientifically Supported. Personally Proven.</h2>
        <div class="fs-6 fw-semibold">Each formula is designed to match the latest nutritional science—crarted to support ketosis, improve metabolic efficiency, and simplify your fat-loss journey.</div>
      </div>
      <div class="col-xl-4 col-md-6 text-center text-md-start">
        <div class="p-4 border border-dark border-opacity-25 rounded-3">
          <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/abdomen.svg')}}" alt="abdomen" width="72" height="72" class="w-auto">
          <h3 class="fs-6 fw-semibold mt-3 lh-sm">Harvard Study: Metabolic Flexiblity</h3>
          <p class="lh-base fw-semibold">Research from Harvard  shows active fat-burning mode depends more on metabolism than just cutting calories.</p>
          <hr>
          <div class="d-flex listLi fw-semibold">Harvard Research : Personalized plans doubled fat loss success.</div>
        </div>
        <div class="p-lg-3 p-2 d-flex gap-3 align-items-center justify-content-center bgthm mt-3 rounded-3 border fw-semibold fs-6">
          <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/doctor.svg')}}" alt="doctor" width="36" height="36" class="w-auto">
          DOCTOR-FORMULATED
        </div>
      </div>
      <div class="col-xl-4 col-md-6 text-center text-md-start">
        <div class="p-4 border border-dark border-opacity-25 rounded-3">
          <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/bmi.svg')}}" alt="bmi" width="72" height="72" class="w-auto">
          <h3 class="fs-6 fw-semibold mt-3 lh-sm">BMI-Based Fat Loss Higher Success Rates</h3>
          <p class="lh-base fw-semibold">A recent 2025 European study showed unlocking fat loss had more to do with BMI than generic diets.</p>
          <hr>
          <div class="d-flex listLi fw-semibold">Clinical trial found fat burn improves when matched to BMI.</div>
        </div>
        <div class="p-lg-3 p-2 d-flex gap-3 align-items-center justify-content-center bgthm mt-3 rounded-3 border fw-semibold fs-6">
          <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/science.svg')}}" alt="science" width="36" height="36" class="w-auto">
          SCIENCE-BACKED
        </div>
      </div>
      <div class="col-xl-4 col-md-6 text-center text-md-start">
        <div class="p-4 border border-dark border-opacity-25 rounded-3">
          <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/guts.svg')}}" alt="guts" width="72" height="72" class="w-auto">
          <h3 class="fs-6 fw-semibold mt-3 lh-sm">Gut Health Role in Fat Storage & Appetite Control</h3>
          <p class="lh-base fw-semibold">A 2024 study in Nature Reviews Endocrinology found gut imbalance cuts hormones & boosts fat storage.</p>
          <hr>
          <div class="d-flex listLi fw-semibold">A British study found keto + ACV improved belly fat loss by 28%.</div>
        </div>
        <div class="p-lg-3 p-2 d-flex gap-3 align-items-center justify-content-center bgthm mt-3 rounded-3 border fw-semibold fs-6">
          <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/leaf.svg')}}" alt="leaf" width="36" height="36" class="w-auto">
          100% PLANT-BASED
        </div>
      </div>
    </div>
  </section>
  <section class="Home">
    <div class="container">
      <div class="text-center mb-2">
        <h2 class="h1 fw-bold lh-sm mb-4">Top Rated. Results Driven.</h2>
        <div class="fs-6 fw-semibold mb-md-4 mb-3">Trusted by over 1 million users worldwide, with real, sustainable fat-loss outcomes.</div>
        <span class="StarTru">
          <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/trustpiot.svg')}}" alt="trustpiot" width="162" height="36" class="w-auto"> &nbsp;
          <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/5-star.svg')}}" alt="5-star" width="205" height="35" class="w-auto">
        </span>
      </div>
    </div>
    <div class="Testis mt-md-5 mt-4">
      <div class="swiper-wrapper">
        <div class="swiper-slide TestiBox text-start border border-dark border-opacity-25 rounded-3 p-3 d-flex flex-column gap-3 align-items-start">
          <div class="ImgName d-flex gap-4 align-items-center">
            <picture>
              <source srcset="{{ asset('bmi/img/user1.webp')}}" type="image/webp">
              <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/user1.jpg')}}" alt="User" width="66" height="66" class="rounded-circle object-fit-cover">
            </picture>
            <div class="d-flex flex-column fs-6 fw-semibold lh-sm">
              <span>Domnik S., 37</span>
              New Jersey, USA
            </div>
          </div>
          <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/5-star.svg')}}" alt="5-star" width="160" height="27" class="w-auto">
          <p class="lh-base fw-semibold m-0">BMI was 34.1. I'd had enough. Dropped to 29.3 and lost 23 lbs. This was the first plan that didn't waste my time.</p>
        </div>
        <div class="swiper-slide TestiBox text-start border border-dark border-opacity-25 rounded-3 p-3 d-flex flex-column gap-3 align-items-start">
          <div class="ImgName d-flex gap-4 align-items-center">
            <picture>
              <source srcset="{{ asset('bmi/img/user2.webp')}}" type="image/webp">
              <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/user2.jpg')}}" alt="User2" width="66" height="66" class="rounded-circle object-fit-cover">
            </picture>
            <div class="d-flex flex-column fs-6 fw-semibold lh-sm">
              <span>Jessica L., 27</span>
              Toronto, Canada
            </div>
          </div>
          <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/5-star.svg')}}" alt="5-star" width="160" height="27" class="w-auto">
          <p class="lh-base fw-semibold m-0">Started at 28.0. I'm now 23.5 and 24 lbs lighter. Couldn’t believe it.</p>
        </div>
        <div class="swiper-slide TestiBox text-start border border-dark border-opacity-25 rounded-3 p-3 d-flex flex-column gap-3 align-items-start">
          <div class="ImgName d-flex gap-4 align-items-center">
            <picture>
              <source srcset="{{ asset('bmi/img/user3.webp')}}" type="image/webp">
              <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/user3.jpg')}}" alt="User3" width="66" height="66" class="rounded-circle object-fit-cover">
            </picture>
            <div class="d-flex flex-column fs-6 fw-semibold lh-sm">
              <span>Karan V., 36</span>
              NY City, USA
            </div>
          </div>
          <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/5-star.svg')}}" alt="5-star" width="160" height="27" class="w-auto">
          <p class="lh-base fw-semibold m-0">My BMI scared me. The plan worked better than anything I’ve tried—finally seeing results.</p>
        </div>
        <div class="swiper-slide TestiBox text-start border border-dark border-opacity-25 rounded-3 p-3 d-flex flex-column gap-3 align-items-start">
          <div class="ImgName d-flex gap-4 align-items-center">
            <picture>
              <source srcset="{{ asset('bmi/img/user4.webp')}}" type="image/webp">
              <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/user4.jpg')}}" alt="User4" width="66" height="66" class="rounded-circle object-fit-cover">
            </picture>
            <div class="d-flex flex-column fs-6 fw-semibold lh-sm">
              <span>Deika Mo, 31</span>
              Rio de janeiro, Brazil
            </div>
          </div>
          <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/5-star.svg')}}" alt="5-star" width="160" height="27" class="w-auto">
          <p class="lh-base fw-semibold m-0">Went from 29.6 to 24.8. Down 17 lbs and feel like myself again for the first time in years.</p>
        </div>
        <div class="swiper-slide TestiBox text-start border border-dark border-opacity-25 rounded-3 p-3 d-flex flex-column gap-3 align-items-start">
          <div class="ImgName d-flex gap-4 align-items-center">
            <picture>
              <source srcset="{{ asset('bmi/img/user5.webp')}}" type="image/webp">
              <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/user5.jpg')}}" alt="User5" width="66" height="66" class="rounded-circle object-fit-cover">
            </picture>
            <div class="d-flex flex-column fs-6 fw-semibold lh-sm">
              <span>Darren S., 41</span>
              Los Angeles, USA
            </div>
          </div>
          <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/5-star.svg')}}" alt="5-star" width="160" height="27" class="w-auto">
          <p class="lh-base fw-semibold m-0">I took the BMI test and followed the advice. 22 lbs down and still going!</p>
        </div>
        <div class="swiper-slide TestiBox text-start border border-dark border-opacity-25 rounded-3 p-3 d-flex flex-column gap-3 align-items-start">
          <div class="ImgName d-flex gap-4 align-items-center">
            <picture>
              <source srcset="{{ asset('bmi/img/user6.webp')}}" type="image/webp">
              <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/user6.jpg')}}" alt="User6" width="66" height="66" class="rounded-circle object-fit-cover">
            </picture>
            <div class="d-flex flex-column fs-6 fw-semibold lh-sm">
              <span>Emily F., 29</span>
              Washington, USA
            </div>
          </div>
          <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/5-star.svg')}}" alt="5-star" width="160" height="27" class="w-auto">
          <p class="lh-base fw-semibold m-0">I was shocked by my BMI. This plan helped me lose 5 lbs in the first week!</p>
        </div>
        <div class="swiper-slide TestiBox text-start border border-dark border-opacity-25 rounded-3 p-3 d-flex flex-column gap-3 align-items-start">
          <div class="ImgName d-flex gap-4 align-items-center">
            <picture>
              <source srcset="{{ asset('bmi/img/user7.webp')}}" type="image/webp">
              <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/user7.jpg')}}" alt="User7" width="66" height="66" class="rounded-circle object-fit-cover">
            </picture>
            <div class="d-flex flex-column fs-6 fw-semibold lh-sm">
              <span>Luis R., 44</span>
              Winnipeg, Canada
            </div>
          </div>
          <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/5-star.svg')}}" alt="5-star" width="160" height="27" class="w-auto">
          <p class="lh-base fw-semibold m-0">My BMI made me realize I needed change. This was the first plan that actually worked.</p>
        </div>
        <div class="swiper-slide TestiBox text-start border border-dark border-opacity-25 rounded-3 p-3 d-flex flex-column gap-3 align-items-start">
          <div class="ImgName d-flex gap-4 align-items-center">
            <picture>
              <source srcset="{{ asset('bmi/img/user8.webp')}}" type="image/webp">
              <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/user8.jpg')}}" alt="User8" width="66" height="66" class="rounded-circle object-fit-cover">
            </picture>
            <div class="d-flex flex-column fs-6 fw-semibold lh-sm">
              <span>Sarah J., 30</span>
              Munich, Germany
            </div>
          </div>
          <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/5-star.svg')}}" alt="5-star" width="160" height="27" class="w-auto">
          <p class="lh-base fw-semibold m-0">The personalized plan worked exactly as described. My BMI is down and I feel great.</p>
        </div>
        <div class="swiper-slide TestiBox text-start border border-dark border-opacity-25 rounded-3 p-3 d-flex flex-column gap-3 align-items-start">
          <div class="ImgName d-flex gap-4 align-items-center">
            <picture>
              <source srcset="{{ asset('bmi/img/user9.webp')}}" type="image/webp">
              <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/user9.jpg')}}" alt="User9" width="66" height="66" class="rounded-circle object-fit-cover">
            </picture>
            <div class="d-flex flex-column fs-6 fw-semibold lh-sm">
              <span>Dewine R., 34</span>
              London, UK
            </div>
          </div>
          <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/5-star.svg')}}" alt="5-star" width="160" height="27" class="w-auto">
          <p class="lh-base fw-semibold m-0">BMI went from 28.7 to 24.2. Lost 16 lbs in 5 weeks. I feel stronger, lighter, and honestly—proud.</p>
        </div>
        <div class="swiper-slide TestiBox text-start border border-dark border-opacity-25 rounded-3 p-3 d-flex flex-column gap-3 align-items-start">
          <div class="ImgName d-flex gap-4 align-items-center">
            <picture>
              <source srcset="{{ asset('bmi/img/user10.webp')}}" type="image/webp">
              <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/user10.jpg')}}" alt="User10" width="66" height="66" class="rounded-circle object-fit-cover">
            </picture>
            <div class="d-flex flex-column fs-6 fw-semibold lh-sm">
              <span>Sayara James, 29</span>
              Lyon, France
            </div>
          </div>
          <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/5-star.svg')}}" alt="5-star" width="160" height="27" class="w-auto">
          <p class="lh-base fw-semibold m-0">Dropped from 32.6 to 28.0 and lost 22 lbs. Energy’s back. Confidence is back. I finally feel in control again.</p>
        </div>
      </div>
      <div class="swiper-pagination"></div>
    </div>
  </section>
  <section class="SecTop">
    <div class="container text-center">
      <div class="rounded-3 mt-4 Banner Not">
        <picture>
          <source srcset="{{ asset('bmi/img/miter.webp')}}" type="image/webp">
          <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/miter.png')}}" alt="miter" width="417" height="400" class="img imgman">
        </picture>
        <div class="Text">
          <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/shild.svg')}}" alt="shild" width="46" height="64" class="w-auto">
          <h2 class="fs-4 lh-sm fw-bold">FAST. ACCURATE. ESSENTIAL. CHECK NOW.</h2>
          <span class="d-flex flex-sm-row flex-column gap-2">
            <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/trustpiot.svg')}}" alt="trustpiot" width="107" height="24">
            <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/5-star.svg')}}" alt="5-star" width="142" height="24">
          </span>
          <h3 class="fw-semibold fs-4">Trusted by <strong>1 Million+</strong> Users Like You</h3>
          <a href="{{route('step1')}}?start=new" class="btn btn-thm m-0 d-md-flex d-none">Calculate My BMI</a>
        </div>
        <picture>
          <source srcset="{{ asset('bmi/img/man-bmi.webp')}}" type="image/webp">
          <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/man-bmi.png')}}" alt="man-bmi" width="417" height="400" class="img imgwoman">
        </picture>
      </div>
      <a href="{{route('step1')}}?start=new" class="btn btn-thm d-md-none">Calculate My BMI</a>
    </div>
  </section>
  <div class="btn-st">
    <a href="{{route('step1')}}?start=new" class="btn btn-white btn-lg d-md-none">Calculate My BMI</a>
  </div>
</main>
<!--<footer>-->
<!--  <div class="container">-->
<!--    <div class="row justify-content-between row-gap-4 border-bottom pb-4 align-items-center">-->
<!--      <div class="col-md-auto text-md-start text-center">-->
<!--        <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/logo-w.svg')}}" alt="{{ ProName() }}" width="320" height="66" class="h-auto flogo">-->
<!--      </div>-->
<!--      <div class="col-md-auto d-flex gap-4 justify-content-between">-->
<!--        <a href="#" title="Terms of use">Terms of use</a>-->
<!--        <a href="#" title="Privacy Policy">Privacy Policy</a>-->
<!--        <a href="#" title="Contact us">Contact us</a>-->
<!--      </div>-->
<!--    </div>-->
<!--    <div class="texts mt-5">-->
<!--      <div class="text-center small fw-normal">&copy; 2025 Bmi Calculator. All rights reserved.</div>-->
<!--      <div class="p-lg-5 p-md-4 py-4 small fw-normal">-->
<!--        <small>These statements have not been evaluated by the Food and Drug Administration. This product is not intended to diagnose, treat, cure, or prevent any disease.. The information provided on this site is for informational purposes only and is not intended as a substitute for advice from your physician or other health care professional or anyinformation contained on or in any product label or packaging. You should not use the information on this site fordiagnosis or treatment of any health problem or for prescription of any medication or other treatment. You should consult with a healthcare professional before starting any diet, exercise or supplementation program, before taking any medication, or if you have or suspect you might have a health problem.</small>-->
<!--      </div>-->
<!--    </div>-->
<!--  </div>-->
<!--</footer>-->
@include('inc.footer')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/11.0.5/swiper-bundle.min.js" integrity="sha512-Ysw1DcK1P+uYLqprEAzNQJP+J4hTx4t/3X2nbVwszao8wD+9afLjBQYjz7Uk4ADP+Er++mJoScI42ueGtQOzEA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script defer src="{{ asset('bmi/js/custom.js')}}"></script>
</body>
</html>