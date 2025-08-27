@include('inc.head')
<title>Home : {{ ProName() }}</title>
<meta name="description" content="Welcome to {{ ProName() }}">
<meta name="keywords" content="Welcome to {{ ProName() }}">
<link rel="stylesheet" href="{{ asset('bmi/css/index.min.css')}}">
<link rel="preload" as="style" href="https://cdnjs.cloudflare.com/ajax/libs/Swiper/11.0.5/swiper-bundle.min.css" onload="this.rel='stylesheet'" integrity="sha512-rd0qOHVMOcez6pLWPVFIv7EfSdGKLt+eafXh4RO/12Fgr41hDQxfGvoi1Vy55QIVcQEujUE1LQrATCLl2Fs+ag==" crossorigin="anonymous" referrerpolicy="no-referrer">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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
      <div class="col-lg-6 text-lg-start text-center pe-xxl-5 pe-xl-3 d-flex flex-column justify-content-between">
        <div>
          <h2 class="h1 fw-bold lh-sm mb-4">{{capitalize_words($user->full_name)}}, you need to loose <span class="thm1">{{ $weightLossDisplay }}{{ $weightUnit }}.</span> You can achieve that by <span class="thm1">{{ $goalDate }}</span></h2>
          <h3 class="fs-6 fw-semibold">Clinical evidence confirms 4-6 lbs can be lost in your first week. Our approach is expert-backed and customized using your BMI for  fat burn.</h3>
        </div>
        <div class="ReviewU my-xl-4">
          <div class="USer">
            <picture>
              <source srcset="{{ asset('bmi/img/user3.webp')}}" type="image/webp">
              <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/user3.jpg')}}" alt="User" width="64" height="64" class="first shadow">
            </picture>
            <picture>
              <source srcset="{{ asset('bmi/img/user4.webp')}}" type="image/webp">
              <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/user4.jpg')}}" alt="User" width="64" height="64" class="shadow">
            </picture>
          </div>
          <div class="text-center text-md-start">
            <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/5-star.svg')}}" alt="5-star" width="142" height="29" class="w-auto">
            <h4 class="fs-6 m-0 mt-1 fw-semibold">Trusted by Millions Across the Globe</h4>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <div class="border rounded-3 p-3 p-xl-4 bg-white border-dark border-opacity-25 h-100 d-flex flex-column justify-content-between">
          <div class="d-flex justify-content-between fs-5 lh-sm fw-semibold align-items-center">
            <div class="small">
              <div>Current</div>
              <small>{{ now()->format('d-m-Y') }}</small>
            </div>
            <span class="d-inline-block p-3 py-1 fs-3 bgthm rounded-3">{{ $weightLossDisplay }} {{ $weightUnit }}</span>
            <div class="text-end small">
              <div>Target</div>
              <small>{{ $goalDate }}</small>
            </div>
          </div>

          <div class="d-flex justify-content-center fw-bold fs-3 my-3 gap-3 align-items-center lh-sm">
            <span>{{$currentWeightDisplay }}{{ $weightUnit }}</span>
            <svg viewBox="0 0 24 10" width="45" height="25"><path d="M1,5H23M19,1l4,4L19,9" fill="none" stroke="black"/></svg>
            <span>{{$targetWeightDisplay }}{{ $weightUnit }}</span>
          </div>
          <div class="graph"> 
            <div class="num">
              {{-- <span>75</span>
              <span>65</span>
              <span>55</span>
              <span>50</span> --}}
                @php
                    $yAxisWeights = array_values($yAxisWeights); // reset indexes to 0,1,2...
                    $total = count($yAxisWeights);
                    $middleIndex = (int) floor(($total - 1) / 2); // -1 to get middle for even numbers
                @endphp
                @foreach($yAxisWeights as $index => $weight)
                    @if ($index === 0 || $index === $middleIndex || $index === $total - 1)
                        <span>{{ $weight }} {{ $weightUnit }}</span>
                    @endif
                @endforeach
                <span>{{$targetWeightDisplay }} {{ $weightUnit }}</span>
             
            </div>
            {{-- <canvas id="weightLossChart" width="400" height="165"></canvas> --}}
            <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/garph1.svg')}}" alt="garph1" width="400" height="165" class="grimg">
            {{-- <div class="month">
              <span>Today</span>
              <span>20 May</span>
              <span>10 June</span>
              <span>30 June</span>
              <span>20 July</span>
              <span>10 August</span>
            </div> --}}
            <div class="month">
              @foreach($graphPoints as $point)
                <span>{{ $point['date'] }}</span>
              @endforeach
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="Sec1 SecBg">
    <div class="container row row-gap-4">
      <div class="col-lg-6">
        <div class="border rounded-3 p-3 p-xl-4 bg-white border-dark border-opacity-25 h-100 d-flex flex-column justify-content-between Meter">
          <svg viewBox="0 0 355 184">
            <path d="M315,65A178,178,0,0,0,232,9L227,26a160,160,0,0,1,74,50Z" fill="var(--orenge)"/><path d="M35,72A178,178,0,0,0,0,178H18A160,160,0,0,1,49,82Z" fill="var(--blue)"/><path d="M120,10A177,177,0,0,0,40,65L54,76a160,160,0,0,1,72-50Z" fill="var(--thm1)"/><path d="M224,6a177,177,0,0,0-96,1l5,17a159,159,0,0,1,87-1Z" fill="var(--yellow)"/><path d="M355,177A178,178,0,0,0,320,72L306,82a160,160,0,0,1,32,95Z" fill="var(--red)"/>
            <!--Blue Arrow-->
            @if(getBmiCategory($user->bmi) == 'Underweight')
            <path d="M181,148l-8,31L61,132Z"/><circle cx="177" cy="163" r="21" fill="var(--blue)"/><circle cx="177" cy="163" r="11"/>
            @elseif(getBmiCategory($user->bmi) == 'Normal')
            <!--Green Arrow-->
            <path d="M190,154l-26,19L107,66Z"/><circle cx="177" cy="163" r="21" fill="var(--thm1)"/><circle cx="177" cy="163" r="11"/>
            @elseif(getBmiCategory($user->bmi) == 'Overweight')
            <!--Yellow Arrow-->
            <path d="M193,163H162l16-120Z"/><circle cx="177" cy="163" r="21" fill="var(--yellow)"/><circle cx="177" cy="163" r="11"/>
            @elseif(getBmiCategory($user->bmi) == 'Obesity')
            <!--Orenge Arrow-->
            <path d="M189,173l-25-19L249,68Z"/><circle cx="177" cy="163" r="21" fill="var(--orenge)"/><circle cx="177" cy="163" r="11"/>
            @elseif(getBmiCategory($user->bmi) == 'Obesity')
            <!--Red Arrow-->
            <path d="M181,178l-8-31,120-16Z"/><circle cx="177" cy="163" r="21" fill="var(--red)"/><circle cx="177" cy="163" r="11"/>
            @endif
          </svg>
          <div class="d-flex MeterInfo flex-column flex-md-row fs-6 gap-3 align-items-center mt-3 justify-content-between">
            <div>
              <span>Your BMI is</span>
              <span class="fs-2 fw-semibold red">{{ $user->bmi }}  kg/m<sup>2</sup></span>
            </div>
            <a href="#" class="btn btn-red noicon m-0">{{ getBmiCategory($user->bmi) }}</a>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="border rounded-3 p-3 gap-2 p-xl-4 bg-white border-dark border-opacity-25 h-100 text-center fw-semibold d-flex flex-column justify-content-between align-items-center">
          <h3 class="fs-6 fw-semibold">Your Metabolic Age</h3>
          <span class="d-inline-block bgthm rounded fs-1 p-lg-3 p-2 px-3 px-lg-4 fw-semibold">{{ $metabolicAge }} Years Old</span>
          <div class="fs-6 fw-semibold">
            @if ($percentHigher > 0)
                Higher Than {{ $percentHigher }}% of your Age
            @else
                Lower Than {{ abs($percentHigher) }}% of your Age
            @endif
          </div>
          @if ($bmi > 30)
          <div class="bg-danger bg-opacity-10 red py-2 px-4 rounded">
            <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/warning.svg')}}" alt="warning" width="28" height="28" class="warning"> NB! Your fat burning rate is very Iow
          </div>
          @endif
        </div>
      </div>
      <div class="col-lg-3 col-6">
        <div class="border rounded-3 p-3 p-xl-4 bg-white border-dark border-opacity-25 h-100 text-center fw-semibold d-flex flex-column justify-content-between align-items-center">
          <h3 class="fs-6 fw-semibold">Gender</h3>
          {{-- <h4 class="fs-1 fw-semibold m-0">{{ ucfirst($user->gender) }}</h4> --}}
          <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/gen.svg')}}" alt="gen" width="48" height="48">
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
      <div class="col-12">
        <div class="border rounded-3 p-3 p-xl-4 bg-white border-dark border-opacity-25 h-100 fw-semibold">
          <h3 class="fs-1 fw-semibold text-md-start text-center">{{ $repot_content->title }}</h3>
            {!! $repot_content->content !!}
        </div>
      </div>
      <div class="col-12">
        <h2 class="fs-1 fw-semibold text-md-start text-center">Recomandation for {{ capitalize_words($user->full_name) }}</h2>
        <div class="border rounded-3 p-3 p-xl-4 px-xxl-5 bg-white border-dark border-opacity-25 fw-semibold">
          <div class="row row-gap-4 justify-content-between align-items-center">
            <div class="col-md-6 col-xl-5 text-md-start text-center">
              <h3 class="h3 fw-bold lh-sm mb-4">Drop <span class="thm1"> {{ $weightLossDisplay }} {{ $weightUnit }} {{-- $absWeightLossKg --}} </span> in <span class="thm1">12 week</span> with <span class="thm1 fs-1">{{ $product->title }}!</span></h3>
              <div class="fs-6">18000+ Users with similar BMI see 4–6 lbs lost in week one.</div>
            </div>
            <div class="col-md-6 position-relative">
              <div class="d-flex justify-content-between fw-semibold">
                <span style="">{{ $user->weight }}</span>
                <span class="thm1" style="margin-top:29%;position:absolute;right:0">With {{ $product->title }}</span>
              </div>
              <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/graph3.svg')}}" alt="graph3" width="400" height="150" class="w-100">
              <div class="d-flex justify-content-between fw-semibold pe-sm-4" style="padding-right:4%">
                <span>Week 1</span>
                <span>Week 4</span>
                <span>Week 8</span>
                <span>Week 12</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="Sec1 SecBg pb-5">
    <div class="container">
      <h2 class="h1 fw-bold lh-sm text-center">{{ $user->full_name }}, Tailored Plan Based on Your BMI</h2>
      <h3 class="fs-6 fw-semibold text-center">We decoded your BMI to unlock exactly what’s slowing your fat loss — and how to fix it.</h3>
      <div class="row px-xl-4 px-xxl-5 row-gap-4 justify-content-center mt-4">
        <div class="col-lg-6 col-xl-5">
          <div class="border rounded-3 p-3 p-xl-4 bg-white border-dark border-opacity-25 h-100 d-flex flex-column justify-content-between text-center">
            {{-- <picture>
              <source srcset="{{ asset('bmi/img/pro-img1.webp')}}" type="image/webp">
              <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/pro-img1.png')}}" alt="proimg" width="300" height="300" class="proimg">
            </picture> --}}
            {!! productview($product->thumbnail, 300, 300) !!}

            <div class="fs-3 mt-3 text-u fw-semibold">{{ $product->title }} <span class="bgthm d-inline-block rounded-2 px-2">
              {{priceicon()}}{{ $product->price }}</span></div>
          </div>
        </div>
        <div class="col-lg-6 col-xl-5">
          <div class="border rounded-3 p-2 bg-white border-dark border-opacity-25 h-100 d-flex flex-column gap-3">
            <div class="rounded-2 bgthm p-2 d-flex gap-xl-5 align-items-center fw-semibold">
              <div class="lh-sm ps-xxl-2">Your Special offer about to expire in</div>
              <div class="bg-white p-2 px-xl-4 px-lg-2 rounded-2 fs-3 text-nowrap lh-sm"><span id="countdown1">00 : 00</span></div>
            </div>
            <div class="d-flex gap-2 text-center fw-semibold">
              <div class="w-100 border rounded-2 p-2 p-lg-3 px-lg-2">
                <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/1.svg')}}" alt="icon1" width="36" height="36">
                <div class="lh-sm small mt-2">DOCTOR FORMULATED</div>
              </div>
              <div class="w-100 border rounded-2 p-2 p-lg-3 px-lg-2">
                <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/2.svg')}}" alt="icon2" width="36" height="36">
                <div class="lh-sm small mt-2">SCIENCE BASED</div>
              </div>
              <div class="w-100 border rounded-2 p-2 p-lg-3 px-lg-2">
                <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/3.svg')}}" alt="icon3" width="36" height="36">
                <div class="lh-sm small mt-2">100% PLANT BASED</div>
              </div>
            </div>
            <div class="d-flex flex-column gap-3 my-2 px-md-3 px-2 fw-semibold">
                {{ $product->short_description }}
            </div>
          </div>
        </div>
        <div class="col-xl-10">
          <a href="{{ $product->slug }}" target="_blank" class="btn btn-thm btn-lg noicon bg-warning text-black w-100 rounded-3"><img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/cart.svg')}}" alt="cart" width="42" height="42">
            Start Losing Weight Today
          </a>
          <div class="text-center fs-6 mt-3 fw-semibold d-flex justify-content-center align-items-center gap-2">
            <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/icon4.svg')}}" alt="icon4" class="h-auto" width="42" height="42"> Free Shipping</div>
        </div>
      </div>
    </div>
  </section>

  <section class="py-5">
    <div class="container">
      <h2 class="h1 fw-bold lh-sm text-center mb-4">Before vs After: Fat Demolished</h2>
      <div class="TestisBvA swiper mt-md-5 mt-4">
        <div class="swiper-wrapper">
          <div class="swiper-slide border rounded-3 p-3 p-xl-4 bg-white border-dark border-opacity-25 h-100 d-flex flex-column justify-content-between text-center">
            <div class="row row-gap-3 align-items-center">
              <div class="col-lg-6 order-lg-last">
                <picture>
                  <source srcset="{{ asset('bmi/img/review-img1.webp')}}" type="image/webp">
                  <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/review-img1.jpg')}}" alt="review-img1" width="500" height="450" class="w-100 rounded-3">
                </picture>
              </div>
              <div class="col-lg-6 text-center fw-semibold">
                <div class="d-flex flex-column gap-3 align-items-center px-xl-4 px-3">
                  <h3 class="fw-semibold">Olivia J., 28 – San Diego, CA</h3>
                  <div>
                    <div class="fs-6"><img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/check.svg')}}" alt="check" width="22" height="22"> Verified Review</div>
                    <div class="text-warning fs-2 text">&#9733; &#9733; &#9733; &#9733; &#9733;</div>
                  </div>
                  <div class="fs-6">"VeeloSlim gave me the boost I needed. I dropped 68 pounds and I’m finally off the energy rollercoaster. No crashes, just results."</div>
                  <div class="rounded-3 py-3 px-4 d-flex justify-content-center fw-bold fs-1 my-lg-3 gap-3 align-items-center lh-sm bgthm">
                    <span>200lbs</span>
                    <svg viewBox="0 0 24 10" width="45" height="25"><path d="M1,5H23M19,1l4,4L19,9" fill="none" stroke="black"></path></svg>
                    <span>132lbs</span>
                  </div>
                  <span class="fs-5">In Just 3 Months</span>
                </div>
              </div>
            </div>
          </div>
          <div class="swiper-slide border rounded-3 p-3 p-xl-4 bg-white border-dark border-opacity-25 h-100 d-flex flex-column justify-content-between text-center">
            <div class="row row-gap-3 align-items-center">
              <div class="col-lg-6 order-lg-last">
                <picture>
                  <source srcset="{{ asset('bmi/img/review-img2.webp')}}" type="image/webp">
                  <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/review-img2.jpg')}}" alt="review-img2" width="500" height="450" class="w-100 rounded-3">
                </picture>
              </div>
              <div class="col-lg-6 text-center fw-semibold">
                <div class="d-flex flex-column gap-3 align-items-center px-xl-4 px-3">
                  <h3 class="fw-semibold">Evelyn S. , 47 – Atlanta, GA</h3>
                  <div>
                    <div class="fs-6"><img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/check.svg')}}" alt="check" width="22" height="22"> Verified Review</div>
                    <div class="text-warning fs-2 text">&#9733; &#9733; &#9733; &#9733; &#9733;</div>
                  </div>
                  <div class="fs-6">"With Supra Keto BHB + ACV Gummies, I finally stuck to a routine. I lost 88 lbs, but more importantly, I stopped snacking out of habit."</div>
                  <div class="rounded-3 py-3 px-4 d-flex justify-content-center fw-bold fs-1 my-lg-3 gap-3 align-items-center lh-sm bgthm">
                    <span>286lbs</span>
                    <svg viewBox="0 0 24 10" width="45" height="25"><path d="M1,5H23M19,1l4,4L19,9" fill="none" stroke="black"></path></svg>
                    <span>198lbs</span>
                  </div>
                  <span class="fs-5">In Just 3 Months</span>
                </div>
              </div>
            </div>
          </div>
          <div class="swiper-slide border rounded-3 p-3 p-xl-4 bg-white border-dark border-opacity-25 h-100 d-flex flex-column justify-content-between text-center">
            <div class="row row-gap-3 align-items-center">
              <div class="col-lg-6 order-lg-last">
                <picture>
                  <source srcset="{{ asset('bmi/img/review-img3.webp')}}" type="image/webp">
                  <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/review-img3.jpg')}}" alt="review-img3" width="500" height="450" class="w-100 rounded-3">
                </picture>
              </div>
              <div class="col-lg-6 text-center fw-semibold">
                <div class="d-flex flex-column gap-3 align-items-center px-xl-4 px-3">
                  <h3 class="fw-semibold">Melissa G., 31 – Miami, Florida</h3>
                  <div>
                    <div class="fs-6"><img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/check.svg')}}" alt="check" width="22" height="22"> Verified Review</div>
                    <div class="text-warning fs-2 text">&#9733; &#9733; &#9733; &#9733; &#9733;</div>
                  </div>
                  <div class="fs-6">"With Supra Keto BHB + ACV Gummies, I finally stuck to a routine. I lost 119lbs, but more importantly, I stopped snacking out of habit."</div>
                  <div class="rounded-3 py-3 px-4 d-flex justify-content-center fw-bold fs-1 my-lg-3 gap-3 align-items-center lh-sm bgthm">
                    <span>295lbs</span>
                    <svg viewBox="0 0 24 10" width="45" height="25"><path d="M1,5H23M19,1l4,4L19,9" fill="none" stroke="black"></path></svg>
                    <span>176lbs</span>
                  </div>
                  <span class="fs-5">In Just 3 Months</span>
                </div>
              </div>
            </div>
          </div>
          <div class="swiper-slide border rounded-3 p-3 p-xl-4 bg-white border-dark border-opacity-25 h-100 d-flex flex-column justify-content-between text-center">
            <div class="row row-gap-3 align-items-center">
              <div class="col-lg-6 order-lg-last">
                <picture>
                  <source srcset="{{ asset('bmi/img/review-img4.webp')}}" type="image/webp">
                  <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/review-img4.jpg')}}" alt="review-img4" width="500" height="450" class="w-100 rounded-3">
                </picture>
              </div>
              <div class="col-lg-6 text-center fw-semibold">
                <div class="d-flex flex-column gap-3 align-items-center px-xl-4 px-3">
                  <h3 class="fw-semibold">Steven M., 29 – Tampa, FL</h3>
                  <div>
                    <div class="fs-6"><img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/check.svg')}}" alt="check" width="22" height="22"> Verified Review</div>
                    <div class="text-warning fs-2 text">&#9733; &#9733; &#9733; &#9733; &#9733;</div>
                  </div>
                  <div class="fs-6">"I noticed less bloating in the first week. Down 78 pounds and finally feel in control of my cravings again thanks to HepatoBurn SS"</div>
                  <div class="rounded-3 py-3 px-4 d-flex justify-content-center fw-bold fs-1 my-lg-3 gap-3 align-items-center lh-sm bgthm">
                    <span>263lbs</span>
                    <svg viewBox="0 0 24 10" width="45" height="25"><path d="M1,5H23M19,1l4,4L19,9" fill="none" stroke="black"></path></svg>
                    <span>185lbs</span>
                  </div>
                  <span class="fs-5">In Just 3 Months</span>
                </div>
              </div>
            </div>
          </div>
          <div class="swiper-slide border rounded-3 p-3 p-xl-4 bg-white border-dark border-opacity-25 h-100 d-flex flex-column justify-content-between text-center">
            <div class="row row-gap-3 align-items-center">
              <div class="col-lg-6 order-lg-last">
                <picture>
                  <source srcset="{{ asset('bmi/img/review-img5.webp')}}" type="image/webp">
                  <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/review-img5.jpg')}}" alt="review-img5" width="500" height="450" class="w-100 rounded-3">
                </picture>
              </div>
              <div class="col-lg-6 text-center fw-semibold">
                <div class="d-flex flex-column gap-3 align-items-center px-xl-4 px-3">
                  <h3 class="fw-semibold"> Jessica M., 34 – Chicago, IL</h3>
                  <div>
                    <div class="fs-6"><img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/check.svg')}}" alt="check" width="22" height="22"> Verified Review</div>
                    <div class="text-warning fs-2 text">&#9733; &#9733; &#9733; &#9733; &#9733;</div>
                  </div>
                  <div class="fs-6">"I dropped 75 pounds in 3 Months  with OceansMD Weight Loss Compounded Semaglutide—no crazy dieting, just consistency. I feel so much lighter Now."</div>
                  <div class="rounded-3 py-3 px-4 d-flex justify-content-center fw-bold fs-1 my-lg-3 gap-3 align-items-center lh-sm bgthm">
                    <span>320Lbs</span>
                    <svg viewBox="0 0 24 10" width="45" height="25"><path d="M1,5H23M19,1l4,4L19,9" fill="none" stroke="black"></path></svg>
                    <span>245Lbs</span>
                  </div>
                  <span class="fs-5">In Just 3 Months</span>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="swiper-pagination"></div>
      </div>
    </div>
  </section>

  <section class="Sec1 SecBg pt-5">
    <div class="container">
      <h2 class="h1 fw-bold lh-sm text-center">Top Rated. Results Driven.</h2>
      <h3 class="fs-6 fw-semibold text-center d-flex gap-2 justify-content-center flex-md-nowrap flex-wrap align-items-center"><img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/5-star.svg')}}" alt="5-star" width="130" height="22" class="h-auto"> Rating 5/5 based on 1 Million+ satisfied Customers <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/trustpiot.svg')}}" alt="trustpiot" width="115" height="26" class="h-auto"></h3>
      <div class="row mt-5 row-gap-4">
        <div class="col-lg-8 d-flex flex-column gap-4">
          <div class="d-flex gap-lg-3 gap-md-2 gap-1 UserS">
            <div class="User">
              <div class="img">
                <picture>
                  <source srcset="{{ asset('bmi/img/user-img1.webp')}}" type="image/webp">
                  <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/user-img1.jpg')}}" alt="user-img1" width="300" height="300">
                </picture>
              </div>
              <div class="text">Verified Customers</div>
            </div>
            <div class="User">
              <div class="img">
                <picture>
                  <source srcset="{{ asset('bmi/img/user-img2.webp')}}" type="image/webp">
                  <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/user-img2.jpg')}}" alt="user-img2" width="300" height="300">
                </picture>
              </div>
              <div class="text">Verified Customers</div>
            </div>
            <div class="User">
              <div class="img">
                <picture>
                  <source srcset="{{ asset('bmi/img/user-img3.webp')}}" type="image/webp">
                  <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/user-img3.jpg')}}" alt="user-img3" width="300" height="300">
                </picture>
              </div>
              <div class="text">Verified Customers</div>
            </div>
            <div class="User">
              <div class="img">
                <picture>
                  <source srcset="{{ asset('bmi/img/user-img4.webp')}}" type="image/webp">
                  <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/user-img4.jpg')}}" alt="user-img4" width="300" height="300">
                </picture>
              </div>
              <div class="text">Verified Customers</div>
            </div>
            <div class="User">
              <div class="img">
                <picture>
                  <source srcset="{{ asset('bmi/img/user-img5.webp')}}" type="image/webp">
                  <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/user-img5.jpg')}}" alt="user-img5" width="300" height="300">
                </picture>
              </div>
              <div class="text">Verified Customers</div>
            </div>
          </div>
          <div class="TopRated swiper w-100">
            <div class="swiper-wrapper">
              <div class="swiper-slide TestiBox2 text-start border border-dark border-opacity-25 rounded-3 p-3 p-lg-4 d-flex flex-md-row flex-column gap-3 align-items-center">
                <div class="ImgName d-flex flex-column justify-content-center gap-2 align-items-center">
                  <div class="img">
                    <picture>
                      <source srcset="{{ asset('bmi/img/user-img3.webp')}}" type="image/webp">
                      <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/user-img3.jpg')}}" alt="User" width="105" height="105" class="rounded-circle object-fit-cover">
                    </picture>
                    <div class="star">&#9733;</div>
                  </div>
                  <div class="text-center fw-semibold lh-sm">
                    <span class="fs-6 d-block">Ava Mitchell, 38</span>
                    Dallas, TX
                  </div>
                </div>
                <div class="text">
                  <svg viewBox="0 0 19 15" height="26" width="26"><path d="M4.2,15c-6,0-6-12,3-15l2,3a10,10,0,0,0-4,4C9,6,10,15,4,15Zm10,0c-6,0-6-12,3-15l2,3a10,10,0,0,0-4,4C19,7,20,15,14,15Z" fill="var(--thm)"/></svg>
                  <strong class="d-block mt-3">“Desk Job to Beach Body”</strong>
                  <div class="fw-medium m-0">“Stuck at my computer all day, I felt sluggish and bloated. I started Hepta Burn and committed to taking it before breakfast. Over 8 Weeks, I lost 32 lbs and finally have the toned stomach I dreamed of. Last month, I surprised myself by confidently rocking a bikini on our family vacation!”</div>
                  <div class="d-flex fw-semibold gap-2 mt-3 justify-content-center justify-content-lg-start">
                    Verified Review
                    <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/5-star.svg')}}" alt="5-star" width="136" height="23" class="w-auto">
                  </div>
                </div>
              </div>
              <div class="swiper-slide TestiBox2 text-start border border-dark border-opacity-25 rounded-3 p-3 p-lg-4 d-flex flex-md-row flex-column gap-3 align-items-center">
                <div class="ImgName d-flex flex-column justify-content-center gap-2 align-items-center">
                  <div class="img">
                    <picture>
                      <source srcset="{{ asset('bmi/img/user-img2.webp')}}" type="image/webp">
                      <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/user-img2.jpg')}}" alt="User" width="105" height="105" class="rounded-circle object-fit-cover">
                    </picture>
                    <div class="star">&#9733;</div>
                  </div>
                  <div class="text-center fw-semibold lh-sm">
                    <span class="fs-6 d-block">Olivia Clark, 27</span>
                    Nashville, TN
                  </div>
                </div>
                <div class="text">
                  <svg viewBox="0 0 19 15" height="26" width="26"><path d="M4.2,15c-6,0-6-12,3-15l2,3a10,10,0,0,0-4,4C9,6,10,15,4,15Zm10,0c-6,0-6-12,3-15l2,3a10,10,0,0,0-4,4C19,7,20,15,14,15Z" fill="var(--thm)"/></svg>
                  <strong class="d-block mt-3">“Wedding-Ready in Record Time”</strong>
                  <div class="fw-medium m-0">“With only 10 weeks until my big day, I needed a boost. Hepta Burn was a game-changer. I dropped 38 lbs in 8 weeks without strict dieting—just smarter meal choices and regular evening walks. On my wedding morning, I slid into my dress with the perfect fit. My bridesmaids kept asking, ‘What’s your secret?’”</div>
                  <div class="d-flex fw-semibold gap-2 mt-3 justify-content-center justify-content-lg-start">
                    Verified Review
                    <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/5-star.svg')}}" alt="5-star" width="136" height="23" class="w-auto">
                  </div>
                </div>
              </div>
              <div class="swiper-slide TestiBox2 text-start border border-dark border-opacity-25 rounded-3 p-3 p-lg-4 d-flex flex-md-row flex-column gap-3 align-items-center">
                <div class="ImgName d-flex flex-column justify-content-center gap-2 align-items-center">
                  <div class="img">
                    <picture>
                      <source srcset="{{ asset('bmi/img/user-img4.webp')}}" type="image/webp">
                      <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/user-img4.jpg')}}" alt="User" width="105" height="105" class="rounded-circle object-fit-cover">
                    </picture>
                    <div class="star">&#9733;</div>
                  </div>
                  <div class="text-center fw-semibold lh-sm">
                    <span class="fs-6 d-block">Natalie Foster, 24</span>
                    Miami, FL
                  </div>
                </div>
                <div class="text">
                  <svg viewBox="0 0 19 15" height="26" width="26"><path d="M4.2,15c-6,0-6-12,3-15l2,3a10,10,0,0,0-4,4C9,6,10,15,4,15Zm10,0c-6,0-6-12,3-15l2,3a10,10,0,0,0-4,4C19,7,20,15,14,15Z" fill="var(--thm)"/></svg>
                  <strong class="d-block mt-3">“Postpartum Power-Up”</strong>
                  <div class="fw-medium m-0">“After having my daughter, I felt disconnected from my body. Hepta Burn helped me lose 20 lbs in 8 Weeks—gradual, sustainable, and safe while breastfeeding. I felt stronger during stroller jogs in the park and finally enjoyed looking in the mirror again.”</div>
                  <div class="d-flex fw-semibold gap-2 mt-3 justify-content-center justify-content-lg-start">
                    Verified Review
                    <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/5-star.svg')}}" alt="5-star" width="136" height="23" class="w-auto">
                  </div>
                </div>
              </div>
              <div class="swiper-slide TestiBox2 text-start border border-dark border-opacity-25 rounded-3 p-3 p-lg-4 d-flex flex-md-row flex-column gap-3 align-items-center">
                <div class="ImgName d-flex flex-column justify-content-center gap-2 align-items-center">
                  <div class="img">
                    <picture>
                      <source srcset="{{ asset('bmi/img/user-img5.webp')}}" type="image/webp">
                      <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/user-img5.jpg')}}" alt="User" width="105" height="105" class="rounded-circle object-fit-cover">
                    </picture>
                    <div class="star">&#9733;</div>
                  </div>
                  <div class="text-center fw-semibold lh-sm">
                    <span class="fs-6 d-block">Noah Hayes, 41</span>
                    Denver, CO
                  </div>
                </div>
                <div class="text">
                  <svg viewBox="0 0 19 15" height="26" width="26"><path d="M4.2,15c-6,0-6-12,3-15l2,3a10,10,0,0,0-4,4C9,6,10,15,4,15Zm10,0c-6,0-6-12,3-15l2,3a10,10,0,0,0-4,4C19,7,20,15,14,15Z" fill="var(--thm)"/></svg>
                  <strong class="d-block mt-3">“Midlife Makeover”</strong>
                  <div class="fw-medium m-0">“Turning 41 brought stubborn belly fat I couldn’t shake. I added Hepta Burn to my morning routine—no crash diets involved. In 10 weeks, I lost 45 lbs, reclaimed my waistline, and even started Pilates classes. My friends can’t believe this is ‘second act’ me!”</div>
                  <div class="d-flex fw-semibold gap-2 mt-3 justify-content-center justify-content-lg-start">
                    Verified Review
                    <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/5-star.svg')}}" alt="5-star" width="136" height="23" class="w-auto">
                  </div>
                </div>
              </div>
              <div class="swiper-slide TestiBox2 text-start border border-dark border-opacity-25 rounded-3 p-3 p-lg-4 d-flex flex-md-row flex-column gap-3 align-items-center">
                <div class="ImgName d-flex flex-column justify-content-center gap-2 align-items-center">
                  <div class="img">
                    <picture>
                      <source srcset="{{ asset('bmi/img/user-img1.webp')}}" type="image/webp">
                      <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/user-img1.jpg')}}" alt="User" width="105" height="105" class="rounded-circle object-fit-cover">
                    </picture>
                    <div class="star">&#9733;</div>
                  </div>
                  <div class="text-center fw-semibold lh-sm">
                    <span class="fs-6 d-block">Ella Simmons, 46</span>
                    Minneapolis, MN
                  </div>
                </div>
                <div class="text">
                  <svg viewBox="0 0 19 15" height="26" width="26"><path d="M4.2,15c-6,0-6-12,3-15l2,3a10,10,0,0,0-4,4C9,6,10,15,4,15Zm10,0c-6,0-6-12,3-15l2,3a10,10,0,0,0-4,4C19,7,20,15,14,15Z" fill="var(--thm)"/></svg>
                  <strong class="d-block mt-3">“Finally Fitting into My Pre-Baby Jeans!”</strong>
                  <div class="fw-medium m-0">“As a busy mom of two, I barely had time for myself. After trying Hepta Burn for 8 weeks, I lost 25 lbs! I was skeptical at first, but between juggling school runs and work deadlines, I noticed my energy levels soared. One morning, I squeezed into my pre-pregnancy jeans—something I hadn’t done in over three years. Hepta Burn didn’t just help me shed weight; it gave me back my confidence.”</div>
                  <div class="d-flex fw-semibold gap-2 mt-3 justify-content-center justify-content-lg-start">
                    Verified Review
                    <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/5-star.svg')}}" alt="5-star" width="136" height="23" class="w-auto">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-lg-4">
          <div class="border rounded-3 p-2 pb-3 shadow bg-white border-dark border-opacity-25 d-flex flex-column gap-3 position-sticky top-0">
            <div class="rounded-2 bgthm p-2 d-flex gap-xl-4 align-items-center fw-semibold">
              <div class="lh-sm ps-xxl-2">Your Special offer about to expire in</div>
              <div class="bg-white p-2 px-xl-4 px-lg-2 rounded-2 fs-3 text-nowrap lh-sm"><span id="countdown2">00 : 00</span></div>
            </div>
            {{-- <picture>
              <source srcset="{{ asset('bmi/img/proimg1.webp')}}" type="image/webp">
              <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/proimg1.png')}}" alt="proimg" width="300" height="300" class="proimg">
            </picture> --}}
            {!! productview($product->thumbnail, 300, 300) !!}

            <div class="text-center fs-6 fw-semibold">
              <div><span class="text-warning">100%</span> Moneyback Guaranty</div>
              <div class="d-flex justify-content-center align-items-center gap-2 mt-1"><img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/icon4.svg')}}" alt="icon4" class="h-auto" width="42" height="42"> Free Shipping</div>
              <a target="_blank" href="{{$product->slug}}" class="btn btn-thm btn-lg fs-4 noicon bg-warning text-black px-5 rounded-3">Buy Now <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/click-b.svg')}}" alt="click" width="40" height="40"></a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <div class="py-4">
    <div class="container">
      <h2 class="h1 fw-bold lh-sm text-center mb-4">Scientific Research on BMI & Weight Loss</h2>
      <div class="swiper Clients text-center">
        <div class="swiper-wrapper">
          <div class="swiper-slide">
            <picture>
              <source srcset="{{ asset('bmi/img/client1.webp')}}" type="image/webp">
              <img loading="lazy" fetchpriority="low" src="{{ asset('img/client1.png')}}" alt="client1" width="280" height="80">
            </picture>
          </div>
          <div class="swiper-slide">
            <picture>
              <source srcset="{{ asset('bmi/img/client2.webp')}}" type="image/webp">
              <img loading="lazy" fetchpriority="low" src="{{ asset('img/client2.png')}}" alt="client2" width="280" height="80">
            </picture>
          </div>
          <div class="swiper-slide">
            <picture>
              <source srcset="{{ asset('bmi/img/client3.webp')}}" type="image/webp">
              <img loading="lazy" fetchpriority="low" src="{{ asset('img/client3.png')}}" alt="client3" width="280" height="80">
            </picture>
          </div>
          <div class="swiper-slide">
            <picture>
              <source srcset="{{ asset('bmi/img/client4.webp')}}" type="image/webp">
              <img loading="lazy" fetchpriority="low" src="{{ asset('img/client4.png')}}" alt="client4" width="280" height="80">
            </picture>
          </div>
        </div>
      </div>
      <div class="row justify-content-center my-5">
        <div class="col-xl-9 col-lg-11">
          <ol class="col2">
            <li>Jastreboff AM, Aronne LJ, Ahmad NN, et al. Tirzepatide Once Weekly for the Treatment of Obesity. New England Journal of Medicine. 2022;387(3):205-216.</li>
            <li>Fiorillo A, Viegi G, Mazzarella G, et al. The Influence of Body Mass Index and Weight Loss on Outcome of Elderly Patients Undergoing Lung Cancer Resection. uropean Journal of Cardio-Thoracic Surgery. 2014;46(5):e92-e98.</li>
            <li>Lorenzini A. How Much Should We Weigh for a Long and Healthy Life Span? The Need to Reconcile Caloric Restriction versus Longevity with Body Mass Index versus Mortality Data. Frontiers in Endocrinology. 2014;5:121.</li>
            <li>Martin L, Birdsell L, Macdonald N, et al. Cancer Cachexia in the Age of Obesity: Skeletal Muscle Depletion Is a Powerful Prognostic Factor, Independent of Body Mass Index. Journal of Clinical Oncology. 2013;31(12):1539-1547.</li>
            <li>Nuttall FQ. Body Mass Index: Obesity, BMI, and Health: A Critical Review. Nutrition Today. 2015;50(3):117-128.</li>
            <li>Novosad S, Khan S, Wolfe BN, et al. Role of Obesity in Asthma Control, the Obesity-Asthma Phenotype. Current Opinion in Pulmonary Medicine. 2013;19(1):56-62.</li>
            <li>Lesiewska N, Borkowska A, Junik R, et al. The Association Between Affective Temperament Traits and Dopamine Genes in Obese Population. Journal of Physiology and Pharmacology. 2019;70(2):253-261.</li>
            <li>Gonzales GF, Gasco M, Lozada-Requena I. Role of Maca (Lepidium meyenii) Consumption on Serum Interleukin-6 Levels and Health Status in Populations Living in the Peruvian Central Andes Over 4000 m of Altitude. Plant Foods for Human Nutrition. 2013;68(4):347-351.</li>
            <li>Gonzales-Arimborgo C, Yupanqui I, Montero E, et al. Acceptability, Safety, and Efficacy of Oral Administration of Extracts of Black or Red Maca (Lepidium meyenii) in Adult Human Subjects: A Randomized, Double-Blind, Placebo-Controlled Study. Pharmaceuticals. 2016;9(3):49.</li>
            <li>Christakis NA, Fowler JH. The Spread of Obesity in a Large Social Network Over 32 Years. New England Journal of Medicine. 2007;357(4):370-379.</li>
          </ol>
        </div>
      </div>
    </div>
  </div>
</main>

<footer>
  <div class="container">
    <div class="row justify-content-between row-gap-4 border-bottom pb-4 align-items-center">
      <div class="col-md-auto text-md-start text-center">
        <img loading="lazy" fetchpriority="low" src="{{ asset('bmi/img/logo-w.svg')}}" alt="{{ProName()}}" width="320" height="66" class="h-auto flogo">
      </div>
      <div class="col-md-auto text-center">&copy; 2025 Bmi Calculator. All rights reserved.</div>
    </div>
  </div>
</footer>
<script>
const ctx = document.getElementById('weightLossChart').getContext('2d');

const weightLossChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: [
            'Today',
            '{{ now()->addDays(10)->format("d M") }}',
            '{{ now()->addDays(30)->format("d M") }}',
            '{{ now()->addDays(50)->format("d M") }}',
            '{{ now()->addDays(70)->format("d M") }}',
            '{{ \Carbon\Carbon::parse($goalDategrahp)->format("d M") }}',
        ],
        datasets: [{
            label: 'Weight (lbs)',
            data: [
                {{ $currentWeightLbs }},
                {{ $currentWeightLbs - ($weightLossLbs * 0.2) }},
                {{ $currentWeightLbs - ($weightLossLbs * 0.4) }},
                {{ $currentWeightLbs - ($weightLossLbs * 0.6) }},
                {{ $currentWeightLbs - ($weightLossLbs * 0.8) }},
                {{ $targetWeightLbs }}
            ],
            backgroundColor: 'rgba(0, 255, 0, 0.1)',
            borderColor: '#00b87a',
            pointBackgroundColor: '#00b87a',
            borderWidth: 3,
            tension: 0.4,
            fill: true,
          }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: false,
                suggestedMin: {{ $targetWeightLbs - 10 }},
                suggestedMax: {{ $currentWeightLbs + 10 }}
            }
        },
        plugins: {
            legend: { display: false }
        }
    }
});
</script>

<script>
    const COUNTDOWN_KEY = 'countdown_end_time';

    // Try to get saved end date from localStorage
    let endDate;
    const saved = localStorage.getItem(COUNTDOWN_KEY);

    if (saved) {
        endDate = new Date(saved);
    } else {
        // If not saved, set to 15 mins from now and save
        endDate = new Date(Date.now() + 15 * 60 * 1000);
        localStorage.setItem(COUNTDOWN_KEY, endDate.toISOString());
    }

    function updateCountdowns() {
        const now = new Date();
        const diff = endDate - now;

        if (diff <= 0) {
            document.getElementById('countdown1').textContent = '00 : 00';
            document.getElementById('countdown2').textContent = '00 : 00';
            return;
        }

        const minutes = Math.floor((diff / (1000 * 60)) % 60);
        const seconds = Math.floor((diff / 1000) % 60);

        const formatted = 
            String(minutes).padStart(2, '0') + ' : ' +
            String(seconds).padStart(2, '0');

        document.getElementById('countdown1').textContent = formatted;
        document.getElementById('countdown2').textContent = formatted;
    }

    updateCountdowns();
    setInterval(updateCountdowns, 1000);
</script>

@include('inc.footer')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Swiper/11.0.5/swiper-bundle.min.js" integrity="sha512-Ysw1DcK1P+uYLqprEAzNQJP+J4hTx4t/3X2nbVwszao8wD+9afLjBQYjz7Uk4ADP+Er++mJoScI42ueGtQOzEA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script defer src="{{ asset('bmi/js/custom.js')}}"></script>
</body>
</html>