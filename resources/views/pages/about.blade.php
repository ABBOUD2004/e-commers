@extends('layouts.app')

@section('content')
<!-- ====== Include fonts & libs (can be moved to main layout) ====== -->
<link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&family=Tajawal:wght@300;400;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet"> -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<main dir="rtl" class="bg-body-secondary" style="font-family: 'Cairo', 'Tajawal', sans-serif;">

  <!-- HERO -->
  <header class="position-relative overflow-hidden" style="min-height:70vh;">
    <div class="w-100 h-100 position-absolute" style="inset:0;
                background:
                  linear-gradient(180deg, rgba(13,110,253,0.75) 0%, rgba(111,66,193,0.75) 100%),
                  url('{{ asset('images/about-hero.jpg') }}') center/cover no-repeat;">
    </div>

    <div class="container position-relative text-white py-5">
      <div class="row align-items-center">
        <div class="col-lg-7" data-aos="fade-right">
          <h1 class="display-5 fw-bold mb-3 animate__animated animate__fadeInDown">من نحن — شغف، جودة، وابتكار</h1>
          <p class="lead mb-4 opacity-85 animate__animated animate__fadeInUp">
            فريق ملتزم بتقديم حلول رقمية وتجارية متكاملة. نركّز على تجربة المستخدم، الأداء، ورضا العميل.
          </p>

          <div class="d-flex gap-2 flex-wrap">
            <a class="btn btn-light btn-lg rounded-pill shadow-sm" href="{{ route('home') }}">استعرض منتجاتنا</a>
            <a class="btn btn-outline-light btn-lg rounded-pill shadow-sm" href="#contact">تواصل معنا</a>
          </div>
        </div>

        <div class="col-lg-5 d-none d-lg-block" data-aos="zoom-in">
          <div class="card bg-white bg-opacity-10 border-0 text-white shadow-lg p-4 rounded-4">
            <div class="row text-center gx-2">
              <div class="col">
                <div class="h5 mb-1 fw-bold">10+</div>
                <small class="text-white-75">سنوات خبرة</small>
              </div>
              <div class="col">
                <div class="h5 mb-1 fw-bold">500+</div>
                <small class="text-white-75">عميل سعيد</small>
              </div>
              <div class="col">
                <div class="h5 mb-1 fw-bold">95%</div>
                <small class="text-white-75">معدل رضا</small>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- decorative svg -->
    <div class="custom-shape-divider-bottom" style="position:absolute;bottom:0;left:0;width:100%;overflow:hidden;line-height:0;transform:translateY(1px);">
      <svg viewBox="0 0 1200 120" preserveAspectRatio="none" style="width:100%;height:80px;">
        <path d="M0,0V46.29c47.52,22.21,103.74,29.05,158,17.39C280.08,40.41,372.64-9.2,469.76,2.86c54.88,6.9,104.28,35.36,158,49.44,70.12,18.64,144.3,9.22,218-2.46,69.42-11.13,138.88-25.57,208.92-27.25,60.7-1.5,121.16,6.18,181.32,13.62V0Z" opacity=".25" fill="#ffffff"></path>
      </svg>
    </div>
  </header>

  <!-- MISSION & TIMELINE -->
  <section class="py-5 bg-white">
    <div class="container">
      <div class="row g-5 align-items-center">
        <div class="col-lg-6" data-aos="fade-up">
          <h2 class="fw-bold mb-3 text-dark">مهمتنا</h2>
          <p class="mb-4 text-muted">نرسم حلولًا مفيدة وسهلة الاستخدام، تساعد عملائنا على النمو وتحقيق أهدافهم بأسرع وقت وبأعلى جودة.</p>

          <div class="row g-3">
            <div class="col-12 col-md-6">
              <div class="card border-0 shadow-sm p-3 rounded-3">
                <div class="d-flex align-items-start gap-3">
                  <div class="bg-primary bg-opacity-10 rounded p-2">
                    <i class="bi bi-lightning-charge-fill fs-4 text-primary"></i>
                  </div>
                  <div>
                    <h6 class="mb-1 fw-bold">سرعة التنفيذ</h6>
                    <small class="text-muted">عمليات سريعة ومرنة مع احترام الجداول الزمنية.</small>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-12 col-md-6">
              <div class="card border-0 shadow-sm p-3 rounded-3">
                <div class="d-flex align-items-start gap-3">
                  <div class="bg-success bg-opacity-10 rounded p-2">
                    <i class="bi bi-shield-lock-fill fs-4 text-success"></i>
                  </div>
                  <div>
                    <h6 class="mb-1 fw-bold">أمان وخصوصية</h6>
                    <small class="text-muted">التزام بمعايير الحماية والتخزين الآمن للبيانات.</small>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-12 col-md-6">
              <div class="card border-0 shadow-sm p-3 rounded-3">
                <div class="d-flex align-items-start gap-3">
                  <div class="bg-warning bg-opacity-10 rounded p-2">
                    <i class="bi bi-graph-up-arrow fs-4 text-warning"></i>
                  </div>
                  <div>
                    <h6 class="mb-1 fw-bold">نتائج قابلة للقياس</h6>
                    <small class="text-muted">استراتيجيات واضحة تقود لنمو مستدام.</small>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-12 col-md-6">
              <div class="card border-0 shadow-sm p-3 rounded-3">
                <div class="d-flex align-items-start gap-3">
                  <div class="bg-info bg-opacity-10 rounded p-2">
                    <i class="bi bi-people-fill fs-4 text-info"></i>
                  </div>
                  <div>
                    <h6 class="mb-1 fw-bold">شراكات طويلة الأمد</h6>
                    <small class="text-muted">نعمل مع عملائنا كشركاء لتحقيق أهداف مشتركة.</small>
                  </div>
                </div>
              </div>
            </div>
          </div>

        </div>

        <div class="col-lg-6" data-aos="fade-left">
          <h3 class="fw-semibold text-dark mb-3">رحلتنا على مدار السنوات</h3>

          <div class="timeline">
            <div class="timeline-item">
              <div class="timeline-dot bg-primary"></div>
              <div class="timeline-content">
                <h6 class="mb-1 fw-bold">التأسيس</h6>
                <small class="text-muted">بدأنا كمجموعة من المطورين والمسوقين بهدف واحد: حل مشاكل السوق.</small>
              </div>
            </div>

            <div class="timeline-item">
              <div class="timeline-dot bg-success"></div>
              <div class="timeline-content">
                <h6 class="mb-1 fw-bold">النمو</h6>
                <small class="text-muted">توسع الفريق وتقديم حلول متكاملة للشركات الصغيرة والمتوسطة.</small>
              </div>
            </div>

            <div class="timeline-item">
              <div class="timeline-dot bg-warning"></div>
              <div class="timeline-content">
                <h6 class="mb-1 fw-bold">التحول الرقمي</h6>
                <small class="text-muted">مساعدة عملائنا في رقمنة خدماتهم وتحقيق كفاءة أعلى.</small>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </section>

  <!-- TEAM -->
  <section class="py-5">
    <div class="container">
      <div class="text-center mb-5" data-aos="fade-up">
        <h2 class="fw-bold">فريق العمل</h2>
        <p class="text-muted">خبراء في التصميم، التطوير، والتسويق — نجعل الأفكار تتحرك.</p>
      </div>

      @php
        $team = [
          ['id'=>1,'name'=>'أحمد علي','role'=>'مدير المشروع','img'=>'team1.jpg','bio'=>'قائد فريق بخبرة 10 سنوات في إدارة المنتجات الرقمية.','skills'=>[['label'=>'إدارة مشروعات','value'=>90],['label'=>'قيادة فرق','value'=>95]]],
          ['id'=>2,'name'=>'منى حسن','role'=>'رئيسة التسويق','img'=>'team2.jpg','bio'=>'خبيرة تسويق رقمي متخصصة في نمو العلامات التجارية.','skills'=>[['label'=>'استراتيجية محتوى','value'=>92],['label'=>'إعلانات مدفوعة','value'=>88]]],
          ['id'=>3,'name'=>'خالد سمير','role'=>'مهندس برمجيات','img'=>'team3.jpg','bio'=>'مهندس full-stack متخصص في تطبيقات عالية الأداء.','skills'=>[['label'=>'Backend','value'=>93],['label'=>'Frontend','value'=>90]]],
        ];
      @endphp

      <div class="row g-4">
        @foreach($team as $member)
          <div class="col-md-4" data-aos="zoom-in" data-aos-delay="{{ $loop->index * 120 }}">
            <div class="card shadow-sm border-0 rounded-4 overflow-hidden team-card">
              <div class="position-relative text-center p-4 bg-white">
                <img src="{{ asset('images/'.$member['img']) }}" alt="{{ $member['name'] }}" class="rounded-circle mx-auto d-block" style="width:140px;height:140px;object-fit:cover;" loading="lazy">
                <div class="mt-3">
                  <h5 class="mb-1 fw-bold">{{ $member['name'] }}</h5>
                  <small class="text-muted">{{ $member['role'] }}</small>
                </div>

                <!-- hover overlay -->
                <div class="overlay d-flex align-items-center justify-content-center">
                  <div class="text-center px-3">
                    <p class="text-white mb-3 small">{{ $member['bio'] }}</p>
                    <button class="btn btn-sm btn-light rounded-pill" data-bs-toggle="modal" data-bs-target="#teamModal{{ $member['id'] }}">المزيد</button>
                  </div>
                </div>
              </div>

              <div class="card-body bg-white">
                <div class="d-flex gap-2 align-items-center">
                  <div class="flex-grow-1">
                    @foreach($member['skills'] as $skill)
                      <div class="mb-2">
                        <div class="d-flex justify-content-between small mb-1">
                          <span class="text-muted">{{ $skill['label'] }}</span>
                          <span class="fw-bold">{{ $skill['value'] }}%</span>
                        </div>
                        <div class="progress" style="height:8px;">
                          <div class="progress-bar" role="progressbar" style="width:0%" aria-valuenow="{{ $skill['value'] }}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                      </div>
                    @endforeach
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Modal for member -->
          <div class="modal fade" id="teamModal{{ $member['id'] }}" tabindex="-1" aria-labelledby="teamModalLabel{{ $member['id'] }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-md">
              <div class="modal-content rounded-4 overflow-hidden">
                <div class="modal-body p-4">
                  <div class="d-flex align-items-start gap-3">
                    <img src="{{ asset('images/'.$member['img']) }}" alt="{{ $member['name'] }}" style="width:90px;height:90px;object-fit:cover;" class="rounded-circle">
                    <div>
                      <h5 class="fw-bold mb-1">{{ $member['name'] }}</h5>
                      <small class="text-muted">{{ $member['role'] }}</small>
                      <p class="mt-3 text-muted small">{{ $member['bio'] }}</p>
                    </div>
                  </div>

                  <hr>

                  <div>
                    <h6 class="mb-2 fw-bold">المهارات</h6>
                    @foreach($member['skills'] as $skill)
                      <div class="mb-2">
                        <div class="d-flex justify-content-between small mb-1">
                          <span>{{ $skill['label'] }}</span>
                          <span class="fw-bold">{{ $skill['value'] }}%</span>
                        </div>
                        <div class="progress" style="height:8px;">
                          <div class="progress-bar" role="progressbar" style="width:{{ $skill['value'] }}%" aria-valuenow="{{ $skill['value'] }}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                      </div>
                    @endforeach
                  </div>

                  <div class="text-end mt-3">
                    <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">إغلاق</button>
                  </div>
                </div>
              </div>
            </div>
          </div>

        @endforeach
      </div>
    </div>
  </section>

  <!-- TESTIMONIALS -->
  <section class="py-5 bg-white">
    <div class="container">
      <div class="text-center mb-4" data-aos="fade-up">
        <h3 class="fw-bold">ماذا يقول عملاؤنا</h3>
        <p class="text-muted">آراء واقعية من عملاء تعاملوا معنا بالفعل.</p>
      </div>

      <div id="testiCarousel" class="carousel slide" data-bs-ride="carousel" data-aos="fade-up">
        <div class="carousel-inner text-center">
          <div class="carousel-item active">
            <div class="mx-auto" style="max-width:700px;">
              <p class="lead">خدمة ممتازة، التنفيذ كان سريعًا والنتيجة فاقت توقعاتنا.</p>
              <h6 class="fw-bold mt-3">شركة النور</h6>
              <small class="text-muted">مدير العمليات</small>
            </div>
          </div>
          <div class="carousel-item">
            <div class="mx-auto" style="max-width:700px;">
              <p class="lead">التحسين في واجهة المستخدم ضاعف معدل التحويل لدينا.</p>
              <h6 class="fw-bold mt-3">متجر إلكتروني</h6>
              <small class="text-muted">مالك المتجر</small>
            </div>
          </div>
          <div class="carousel-item">
            <div class="mx-auto" style="max-width:700px;">
              <p class="lead">فريق محترف ويسهل التواصل معه طوال المشروع.</p>
              <h6 class="fw-bold mt-3">مؤسسة ألف</h6>
              <small class="text-muted">مدير المشروع</small>
            </div>
          </div>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#testiCarousel" data-bs-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="visually-hidden">السابق</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#testiCarousel" data-bs-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="visually-hidden">التالي</span>
        </button>
      </div>
    </div>
  </section>

  <!-- CTA / CONTACT -->
  <section id="contact" class="py-5 bg-gradient" style="background:linear-gradient(90deg,#6f42c1,#0d6efd);">
    <div class="container text-white">
      <div class="row align-items-center">
        <div class="col-lg-8" data-aos="fade-right">
          <h3 class="fw-bold">هل أنت مستعد للنقاش؟</h3>
          <p class="mb-0 text-white-75">ابدأ مشروعك معنا — استشارة سريعة مجانية لتحديد نطاق العمل.</p>
        </div>
        <div class="col-lg-4 text-lg-end mt-3 mt-lg-0" data-aos="fade-left">
          <a href="{{ route('contact') }}" class="btn btn-light rounded-pill btn-lg">تواصل الآن</a>
        </div>
      </div>
    </div>
  </section>

</main>

<!-- ====== Styles (scoped for this page) ====== -->
<style>
  :root{
    --accent-1: #0d6efd;
    --accent-2: #6f42c1;
    --glass: rgba(255,255,255,0.06);
    --muted: #6c757d;
    --card-radius: 14px;
  }

  main { --bs-body-font-family: 'Cairo', 'Tajawal', sans-serif; }

  .timeline { position:relative; padding-left:0; }
  .timeline-item { display:flex; gap:1rem; margin-bottom:1.25rem; align-items:flex-start; }
  .timeline-dot { width:14px; height:14px; border-radius:50%; margin-top:6px; flex-shrink:0; }
  .timeline-content h6 { margin-bottom:.25rem; }
  .team-card { border-radius:var(--card-radius); overflow:hidden; }
  .team-card .overlay {
    position:absolute; inset:0; border-radius:50%;
    background:linear-gradient(180deg, rgba(0,0,0,0.5), rgba(0,0,0,0.6));
    display:flex; opacity:0; align-items:center; justify-content:center; transition:all .28s ease;
  }
  .team-card .position-relative:hover .overlay { opacity:1; }
  .team-card img { transition:transform .4s ease; }
  .team-card:hover img { transform:translateY(-6px) scale(1.02); }

  .progress { background: rgba(0,0,0,0.06); border-radius:10px; }
  .progress-bar { transition: width 1s ease; }

  .custom-shape-divider-bottom svg path { fill:#fff; }

  /* responsiveness tweaks */
  @media (max-width:767px){
    header { min-height:56vh; }
    .team-card .overlay { border-radius:0; }
  }
</style>

<!-- ====== Scripts (can be placed in layout scripts) ====== -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>

<script>
  // Initialize AOS
  AOS.init({ duration:800, once:true, offset:120 });

  // animate progress bars when in viewport (uses AOS events)
  document.addEventListener('aos:in', ({detail}) => {
    // find progress bars inside the element
    detail.querySelectorAll && detail.querySelectorAll('.progress-bar').forEach(pb => {
      let v = pb.getAttribute('aria-valuenow') || pb.style.width.replace('%','') || 0;
      pb.style.width = v + '%';
    });
  });

  // also set any on-load progress bars (for modals / pre-opened)
  window.addEventListener('load', () => {
    document.querySelectorAll('.progress-bar').forEach(pb => {
      let v = pb.getAttribute('aria-valuenow') || pb.style.width.replace('%','') || 0;
      // small delay for nicer effect
      setTimeout(()=> pb.style.width = v + '%', 300);
    });
  });
</script>
@endsection
