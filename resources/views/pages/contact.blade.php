@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-primary text-white text-center py-5 position-relative overflow-hidden">
    <div class="container position-relative z-2">
        <h1 class="fw-bold display-4 mb-3" data-aos="fade-down">اتصل بنا</h1>
        <p class="lead mb-0" data-aos="fade-up" data-aos-delay="200">
            نحن هنا للرد على استفساراتك وأسئلتك. تواصل معنا وسنعود إليك فوراً.
        </p>
    </div>
    <!-- Decorative shapes -->
    <div class="position-absolute top-0 start-0 w-100 h-100 opacity-25" style="background: radial-gradient(circle at 20% 30%, #ffffff33, transparent 60%), radial-gradient(circle at 80% 70%, #ffffff22, transparent 70%);"></div>
</section>

<!-- Contact Section -->
<section class="py-5">
    <div class="container">
        <div class="row g-5 align-items-center">
            <!-- Contact Form -->
            <div class="col-lg-6" data-aos="fade-right">
                <div class="card shadow-lg border-0 rounded-4 p-4">
                    <h2 class="mb-4 fw-bold text-primary">📩 أرسل رسالة</h2>
                    <form action="{{ route('contact.send') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">الاسم</label>
                            <input type="text" class="form-control rounded-3 shadow-sm" id="name" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">البريد الإلكتروني</label>
                            <input type="email" class="form-control rounded-3 shadow-sm" id="email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label fw-semibold">رسالتك</label>
                            <textarea class="form-control rounded-3 shadow-sm" id="message" name="message" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg w-100 rounded-3 shadow-sm hover-scale">
                            إرسال الآن
                        </button>
                    </form>
                </div>
            </div>

            <!-- Contact Info -->
            <div class="col-lg-6" data-aos="fade-left">
                <div class="p-4 bg-light shadow-lg rounded-4">
                    <h2 class="mb-4 fw-bold text-primary">📍 معلومات الاتصال</h2>
                    <p class="fs-5"><i class="bi bi-geo-alt-fill text-danger me-2"></i> القاهرة، مصر</p>
                    <p class="fs-5"><i class="bi bi-envelope-fill text-success me-2"></i> info@example.com</p>
                    <p class="fs-5"><i class="bi bi-telephone-fill text-primary me-2"></i> +20 123 456 789</p>
                    <div class="ratio ratio-16x9 rounded overflow-hidden shadow-sm mt-4">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3456.123456789!2d31.235712!3d30.044420!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x145847ab1a1b1a1b%3A0xabcdef123456789!2z2KfZhNi52KzZhNin2YXYtNin2Kkg2YTZhNin2YQg2KfZhNin2YTYsNmF2YbYp9mE2KfZhNmG2Kkg2YjZitix2KfZhNmI2YUg2KfZhNmB2KjYqNin2Kkg2KfZhNin2YfZhNmE2Ykg2KfZhNin2YTZhNmB2Kkg2YjYp9mE2KfZhNiv2Kkg2KfZhNi12KjYqNmK!5e0!3m2!1sar!2seg!4v1695270000000!5m2!1sar!2seg" allowfullscreen="" loading="lazy"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="bg-gradient-primary text-white py-5 text-center position-relative overflow-hidden">
    <div class="container position-relative z-2">
        <h2 class="fw-bold mb-3" data-aos="zoom-in">جاهز للتواصل معنا؟</h2>
        <p class="mb-4 fs-5" data-aos="zoom-in" data-aos-delay="200">فريقنا في انتظارك دائمًا لدعمك والإجابة على استفساراتك</p>
        <a href="{{ route('home') }}" class="btn btn-light btn-lg rounded-pill shadow-sm hover-scale" data-aos="fade-up" data-aos-delay="400">
            🚀 ابدأ الآن
        </a>
    </div>
    <div class="position-absolute top-0 start-0 w-100 h-100 opacity-25" style="background: radial-gradient(circle at 30% 40%, #ffffff33, transparent 60%), radial-gradient(circle at 70% 80%, #ffffff22, transparent 70%);"></div>
</section>

<!-- Extra Styles -->
<style>
    .bg-gradient-primary {
        background: linear-gradient(135deg, #0d6efd, #6610f2);
    }
    .hover-scale {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .hover-scale:hover {
        transform: translateY(-5px) scale(1.03);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    }
</style>

<!-- AOS Init -->
<script>
    AOS.init({
        duration: 1000,
        once: true,
        offset: 100,
    });
</script>
@endsection
