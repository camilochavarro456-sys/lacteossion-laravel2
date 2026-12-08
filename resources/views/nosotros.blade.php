@extends('layouts.app')

@section('title', 'Nosotros - Lácteos Sion')

@push('styles')
<style>
<style>
    :root {
        --mint-primary: #48C9B0;
        --mint-secondary: #76D7C4;
        --mint-light: #A3E4D7;
        --mint-pale: #E8F8F5;
        --mint-dark: #1ABC9C;
        --white: #FFFFFF;
        --text-dark: #2C3E50;
        --text-gray: #5D6D7E;
        --shadow-soft: 0 8px 24px rgba(72, 201, 176, 0.15);
        --shadow-hover: 0 12px 32px rgba(72, 201, 176, 0.25);
    }

    /* HERO */
    .hero-nosotros {
        position: relative;
        padding: 80px 0 100px;
        background:
            linear-gradient(135deg, rgba(72, 201, 176, 0.85) 0%, rgba(26, 188, 156, 0.75) 100%),
            url('{{ asset('img/campo.jpg') }}') center/cover no-repeat;
    }
    .hero-nosotros::before { display: none; }
    .hero-nosotros .container { position: relative; z-index: 2; }

    .hero-nosotros h1 {
        color: var(--white);
        font-size: 2.8rem;
        font-weight: 800;
        margin-bottom: 0.4rem;
        display: inline-block;
        position: relative;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }
    .hero-nosotros h1::after {
        content: '';
        position: absolute;
        bottom: -12px;
        left: 0;
        width: 60px;
        height: 4px;
        border-radius: 50px;
        background: var(--white);
    }

    .hero-sub {
        color: rgba(255, 255, 255, 0.95);
        font-size: 1.2rem;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
    }

    /* MISIÓN / VISIÓN */
    .mission-card {
        background: var(--white);
        border-radius: 20px;
        padding: 24px 28px;
        margin-top: 24px;
        box-shadow: var(--shadow-soft);
        max-width: 560px;
    }
    .mission-card p {
        margin: 0 0 12px;
        color: var(--text-gray);
        line-height: 1.6;
    }
    .mission-card strong { color: var(--mint-dark); }

    .team-img {
        width: 100%;
        max-width: 420px;
        border-radius: 20px;
        object-fit: cover;
        box-shadow: var(--shadow-hover);
        display: block;
        margin-left: auto;
    }

    /* TIMELINE */
    .timeline-section { padding: 60px 0 30px; }

    .timeline {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 20px;
    }

    .timeline-item {
        flex: 1 1 180px;
        text-align: center;
        position: relative;
    }
    .timeline-item:not(:last-child)::after {
        content: '';
        position: absolute;
        top: 27px;
        left: calc(50% + 30px);
        width: calc(100% - 60px);
        height: 2px;
        background: var(--mint-light);
    }

    .timeline-icon {
        width: 54px;
        height: 54px;
        border-radius: 50%;
        margin: 0 auto 12px;
        background: var(--white);
        border: 2px solid var(--mint-primary);
        color: var(--mint-dark);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        position: relative;
        z-index: 2;
        transition: all 0.3s ease;
    }
    .timeline-item:hover .timeline-icon {
        background: linear-gradient(135deg, var(--mint-primary) 0%, var(--mint-dark) 100%);
        color: var(--white);
        transform: translateY(-4px);
        box-shadow: 0 5px 15px rgba(72, 201, 176, 0.3);
    }

    .timeline-year {
        font-size: 1.5rem;
        font-weight: 800;
        color: var(--text-dark);
    }
    .timeline-label { color: var(--text-gray); font-size: 0.92rem; margin-top: 4px; }

    /* VALORES */
    .values-section { padding: 40px 0; }

    .value-card {
        background: var(--white);
        border-radius: 20px;
        padding: 24px 18px;
        height: 100%;
        box-shadow: var(--shadow-soft);
        text-align: center;
        transition: all 0.4s ease;
    }
    .value-card:hover {
        transform: translateY(-8px);
        box-shadow: var(--shadow-hover);
    }

    .value-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        margin: 0 auto 14px;
        background: linear-gradient(135deg, var(--mint-primary) 0%, var(--mint-secondary) 100%);
        color: var(--white);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        box-shadow: 0 5px 15px rgba(72, 201, 176, 0.3);
    }

    .value-card h5 {
        font-weight: 700;
        color: var(--text-dark);
        margin-bottom: 10px;
    }
    .value-card p {
        color: var(--text-gray);
        font-size: 0.9rem;
        margin: 0;
        line-height: 1.5;
    }

    /* CERTIFICACIONES */
    .cert-bar {
        background: var(--white);
        border-radius: 20px;
        padding: 22px 30px;
        margin: 30px 0 50px;
        box-shadow: var(--shadow-soft);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }

    .cert-item {
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 700;
        color: var(--text-dark);
    }
    .cert-item i {
        color: var(--mint-dark);
        font-size: 22px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .hero-nosotros h1 { font-size: 2rem; }
        .hero-sub { font-size: 1rem; }
        .timeline-item:not(:last-child)::after { display: none; }
        .team-img { margin: 24px auto 0; }
    }
</style>
</style>
@endpush

@section('content')

    <!-- HERO + MISIÓN/VISIÓN -->
    <section class="hero-nosotros">
        <div class="container">
            <div class="row align-items-start">
                <div class="col-lg-7">
                    <h1>Nuestra Historia</h1>
                    <p class="hero-sub">Un legado de frescura, tradición y familia en cada producto.</p>
                    <div class="mission-card">
                        <p><strong>Misión:</strong> Brindar productos lácteos y huevos frescos de la más alta calidad, cultivando la tradición familiar y el compromiso con nuestros clientes en cada producto.</p>
                        <p><strong>Visión:</strong> Ser el referente regional en producción sostenible y nutrición, consolidando una marca comprometida con el campo y las comunidades.</p>
                    </div>
                </div>
                <div class="col-lg-5 d-flex justify-content-lg-end">
                </div>
            </div>
        </div>
    </section>

    <!-- LÍNEA DE TIEMPO -->
    <section class="timeline-section">
        <div class="container">
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-icon"><i class="bi bi-house-door"></i></div>
                    <div class="timeline-year">2010</div>
                    <div class="timeline-label">Fundación</div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-icon"><i class="bi bi-cup-straw"></i></div>
                    <div class="timeline-year">2011</div>
                    <div class="timeline-label">Primeros productos</div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-icon"><i class="bi bi-truck"></i></div>
                    <div class="timeline-year">Hoy</div>
                    <div class="timeline-label">Expansión Regional y Domicilios</div>
                </div>
            </div>
        </div>
    </section>

    <!-- VALORES -->
    <section class="values-section">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-3 col-6">
                    <div class="value-card">
                        <div class="value-icon"><i class="bi bi-house-door"></i></div>
                        <h5>Tradición</h5>
                        <p>Un legado de campo y familia, transmitido de generación en generación sin perder la esencia.</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="value-card">
                        <div class="value-icon"><i class="bi bi-cup"></i></div>
                        <h5>Calidad</h5>
                        <p>Yogurt natural y productos frescos, elaborados con los más altos estándares.</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="value-card">
                        <div class="value-icon"><i class="bi bi-recycle"></i></div>
                        <h5>Sostenibilidad</h5>
                        <p>Prácticas responsables y reciclaje para el cuidado del entorno.</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="value-card">
                        <div class="value-icon"><i class="bi bi-heart"></i></div>
                        <h5>Compromiso</h5>
                        <p>Compromiso con el campo y los productos, con una misión clara: promover la calidad.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CERTIFICACIONES -->
    <section>
        <div class="container">
            <div class="cert-bar">
                <div class="cert-item"><i class="bi bi-check-circle-fill"></i> invima</div>
                <div class="cert-item"><i class="bi bi-check-circle-fill"></i> BPM</div>
                <div class="cert-item"><i class="bi bi-check-circle-fill"></i> Certificado Sanitario</div>
                <div class="cert-item"><i class="bi bi-check-circle-fill"></i> 100% Natural</div>
            </div>
        </div>
    </section>

@endsection