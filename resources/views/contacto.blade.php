@extends('layouts.app')

@section('title', 'Contáctanos - Lácteos Sion')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/contacto.css') }}">
@endpush

@section('content')

    <!-- Hero -->
    <section class="hero">
        <h1>Contáctanos</h1>
        <p>Inicia la conversación con la frescura tradicional.</p>
    </section>

    <!-- Contact Section -->
    <section class="contact-section">

        <!-- Form -->
        <div class="contact-form">
            <h2>Envíanos un mensaje</h2>
            <form>
                <div class="form-row">
                    <div class="form-group">
                        <label>Nombre completo</label>
                        <input type="text" placeholder="Nombre completo">
                    </div>
                    <div class="form-group">
                        <label>Correo electrónico</label>
                        <input type="email" placeholder="Correcto@lacteossion.com">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Teléfono</label>
                        <input type="tel" placeholder="Teléfono">
                    </div>
                    <div class="form-group">
                        <label>Asunto</label>
                        <select>
                            <option>Pedido</option>
                            <option>Pregunta</option>
                            <option>Distribución</option>
                            <option>Otro</option>
                        </select>
                    </div>
                </div>
                <div class="form-group full-width">
                    <label>Mensaje</label>
                    <textarea placeholder="Mensaje"></textarea>
                </div>
                <button type="submit" class="btn-submit">Enviar Mensaje</button>
            </form>
        </div>

        <!-- Sidebar -->
        <div class="sidebar">

            <!-- Datos de contacto -->
            <div class="info-card">
                <h3>Datos de contacto</h3>
                <ul class="contact-info-list">
                    <li>📞 313 544 2034</li>
                    <li>📍 Vereda Puente de Boyacá, Km 106 vía Bogotá–Tunja, sector Tierranegra, Ventaquemada, Boyacá</li>
                </ul>
            </div>

            <!-- Ubicación -->
            <div class="info-card location">
                <h3>Ubicación</h3>
                <div class="map-placeholder">
                    <div class="pin">📍</div>
                    <span>Mapa de Lácteos Sion (Tunja)</span>
                </div>
            </div>

            <!-- Redes sociales -->
            <div class="info-card social">
                <h3>Síguenos en redes</h3>
                <div class="social-buttons">
                    <a href="#" class="social-btn facebook">f</a>
                    <a href="#" class="social-btn instagram">📷</a>
                    <a href="#" class="social-btn whatsapp">💬</a>
                </div>
                <div class="social-labels">
                    <span>Facebook</span>
                    <span>Instagram</span>
                    <span>WhatsApp</span>
                </div>
            </div>

        </div>

    </section>

@endsection