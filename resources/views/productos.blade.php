@extends('layouts.app')

@section('title', 'Productos - Lácteos Sion')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/productos.css') }}">
@endpush

@section('content')

    <!-- HERO -->
    <section class="hero-productos">
        <div class="container">
            <h1>Nuestros Productos</h1>
        </div>
    </section>

    <!-- PRODUCTOS + COTIZACIÓN -->
    <section class="productos-section">
        <div class="container">
            <div class="row g-4">
                
                <!-- Columna Productos -->
                <div class="col-lg-7">
                    <div class="row g-4">
                        
                        <!-- Huevos -->
                        <div class="col-md-6">
                            <div class="producto-card">
                                <div class="producto-header">
                                    <div class="producto-icon"><i class="bi bi-basket"></i></div>
                                    <h5 class="producto-title">Huevos de Campo</h5>
                                </div>
                                <img src="{{ asset('img/huevos.jpeg') }}" alt="Huevos de Campo" class="producto-img">
                                <p class="producto-desc">Huevos frescos de gallinas criadas al aire libre, con yemas de color intenso y sabor tradicional.</p>
                                <div class="producto-price">$8.00 - $12.00</div>
                                <div class="producto-unit">Cartón/Box</div>
                            </div>
                        </div>

                        <!-- Leche -->
                        <div class="col-md-6">
                            <div class="producto-card">
                                <div class="producto-header">
                                    <div class="producto-icon"><i class="bi bi-cup-hot"></i></div>
                                    <h5 class="producto-title">Leche Fresca</h5>
                                </div>
                                <img src="{{ asset('img/leche.jpg') }}" alt="Leche Fresca" class="producto-img">
                                <p class="producto-desc">Leche de vaca fresca y pura, pasteurizada para mantener su sabor natural y nutrientes.</p>
                                <div class="producto-price">$2.50 - $3.50</div>
                                <div class="producto-unit">Litros</div>
                            </div>
                        </div>

                        <!-- Queso -->
                        <div class="col-md-6">
                            <div class="producto-card">
                                <div class="producto-header">
                                    <div class="producto-icon"><i class="bi bi-grid-3x3-gap"></i></div>
                                    <h5 class="producto-title">Queso Artesanal</h5>
                                </div>
                                <img src="{{ asset('img/queso.jpg') }}" alt="Queso Artesanal" class="producto-img">
                                <p class="producto-desc">Variedad de quesos hechos con pasión, desde frescos hasta madurados, con sabor auténtico.</p>
                                <div class="producto-price">$10.00 - $18.00</div>
                                <div class="producto-unit">Variedad/Tamaño</div>
                            </div>
                        </div>

                        <!-- Yogurt -->
                        <div class="col-md-6">
                            <div class="producto-card">
                                <div class="producto-header">
                                    <div class="producto-icon"><i class="bi bi-cup-straw"></i></div>
                                    <h5 class="producto-title">Yogurt Natural</h5>
                                </div>
                                <img src="{{ asset('img/yogurt.jpg') }}" alt="Yogurt Natural" class="producto-img">
                                <p class="producto-desc">Yogurt cremoso y sin aditivos, elaborado con leche fresca y cultivos naturales.</p>
                                <div class="producto-price">$4.00 - $7.00</div>
                                <div class="producto-unit">Flavors/Tamaño</div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Columna Formulario -->
                <div class="col-lg-5">
                    <div class="cotizacion-card">
                        <h2>Solicitar Cotización</h2>
                        <form>
                            <div class="form-group">
                                <label>Nombre/Empresa</label>
                                <input type="text" placeholder="">
                            </div>
                            <div class="form-group">
                                <label>Teléfono</label>
                                <input type="tel" placeholder="">
                            </div>
                            <div class="form-group">
                                <label>Producto de interés</label>
                                <div class="checkbox-group">
                                    <div class="checkbox-item">
                                        <input type="checkbox" id="huevos">
                                        <label for="huevos">🥚 Huevos</label>
                                    </div>
                                    <div class="checkbox-item">
                                        <input type="checkbox" id="leche">
                                        <label for="leche">🥛 Leche</label>
                                    </div>
                                    <div class="checkbox-item">
                                        <input type="checkbox" id="queso">
                                        <label for="queso">🧀 Queso</label>
                                    </div>
                                    <div class="checkbox-item">
                                        <input type="checkbox" id="yogurt">
                                        <label for="yogurt">🍶 Yogurt</label>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Cantidad aproximada</label>
                                <input type="text" placeholder="">
                            </div>
                            <div class="form-group">
                                <label>Dirección de entrega</label>
                                <input type="text" placeholder="">
                            </div>
                            <button type="submit" class="btn-cotizar">Solicitar Cotización</button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </section>

@endsection