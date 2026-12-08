@extends('layouts.app')

@section('title', 'Lácteos Sion - Inicio')

@section('content')

    <div class="container mt-4">
        <div class="hero-section">
            <div class="hero-content">
                <h1 class="hero-title">Del campo a tu mesa, frescura garantizada</h1>
                <p class="hero-subtitle">Huevos, leche, queso y yogurt producidos con tradición y calidad</p>
                <div class="d-flex gap-3">
                    <a href="#productos" class="btn btn-verde">Ver Productos</a>
                    <a href="#contacto" class="btn btn-amarillo">Hacer Pedido</a>
                </div>
            </div>
        </div>
    </div>

    <div class="container my-5" id="productos">
        <div class="row g-4">
            <div class="col-md-3">
                <div class="card producto-card h-100">
                    <div class="producto-header">
                        <i class="bi bi-cup-hot producto-icon"></i>
                        <h5 class="producto-title">Leche Fresca</h5>
                    </div>
                    <img src="{{ asset('img/leche.jpg') }}" alt="Leche Fresca" class="card-img-top">
                    <div class="card-body">
                        <p class="card-text producto-text">Leche</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card producto-card h-100">
                    <div class="producto-header">
                        <i class="bi bi-grid-3x3-gap producto-icon"></i>
                        <h5 class="producto-title">Queso Artesanal</h5>
                    </div>
                    <img src="{{ asset('img/queso.jpg') }}" alt="Queso" class="card-img-top">
                    <div class="card-body">
                        <p class="card-text producto-text">Queso</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card producto-card h-100">
                    <div class="producto-header">
                        <i class="bi bi-cup-straw producto-icon"></i>
                        <h5 class="producto-title">Yogurt Natural</h5>
                    </div>
                    <img src="{{ asset('img/yogurt.jpg') }}" alt="Yogurt" class="card-img-top">
                    <div class="card-body">
                        <p class="card-text producto-text">Yogurt</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card producto-card h-100">
                    <div class="producto-header">
                        <i class="bi bi-basket producto-icon"></i>
                        <h5 class="producto-title">Huevos de Campo</h5>
                    </div>
                    <img src="{{ asset('img/huevos.jpeg') }}" alt="Huevos" class="card-img-top">
                    <div class="card-body">
                        <p class="card-text producto-text">Huevos de campo frescos y naturales.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container mb-5">
        <div class="row">
            <div class="col-md-4">
                <div class="beneficio-item text-center">
                    <div class="beneficio-icon"><i class="bi bi-sun"></i></div>
                    <h5 class="beneficio-title">100% Natural</h5>
                </div>
            </div>
            <div class="col-md-4">
                <div class="beneficio-item text-center">
                    <div class="beneficio-icon"><i class="bi bi-shield-check"></i></div>
                    <h5 class="beneficio-title">Certificación Sanitaria</h5>
                </div>
            </div>
            <div class="col-md-4">
                <div class="beneficio-item text-center">
                    <div class="beneficio-icon"><i class="bi bi-truck"></i></div>
                    <h5 class="beneficio-title">Entrega a Domicilio</h5>
                </div>
            </div>
        </div>
    </div>

@endsection