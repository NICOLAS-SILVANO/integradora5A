@extends('layouts.app')

@section('title', 'Registrar Mascota - ' . config('app.name'))

@section('content')
<div class="auth-shell">
    <div class="container">
        
        <div class="row justify-content-center">
            <div class="col-md-8">
                
                {{-- Card de registro de mascota --}}
                <div class="auth-card">
                    <div class="auth-card__header">
                        <h1 class="auth-card__title">Registra tu Mascota</h1>
                    </div>

                    {{-- Mostrar errores de validación --}}
                    @if($errors->any())
                        <div class="perfil-alert perfil-alert--danger">
                            <strong>Por favor corrige los siguientes errores:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Formulario de registro --}}
                    <form action="{{ route('mascotas.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        {{-- Foto de la mascota --}}
                        <div class="mb-4">
                            <label class="form-label text-center d-block">Foto de tu mascota <span class="text-danger">*</span></label>
                            <div class="d-flex flex-column align-items-center gap-3 mb-3">
                                <img id="fotoPreview" 
                                     src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='400' height='200' viewBox='0 0 400 200'%3E%3Crect fill='%23f6ede3' width='400' height='200'/%3E%3Cpath fill='%238c5b3d' d='M200 70c-11 0-20 9-20 20s9 20 20 20 20-9 20-20-9-20-20-20zm0 70c-27.6 0-50 22.4-50 50h100c0-27.6-22.4-50-50-50z'/%3E%3C/svg%3E" 
                                     alt="Vista previa"
                                     class="rounded"
                                     style="width: 100%; max-width: 400px; height: 200px; object-fit: cover; border: 4px solid var(--pp-primary);">
                            </div>
                            <input 
                                type="file" 
                                class="form-control @error('foto_principal') is-invalid @enderror" 
                                id="foto_principal" 
                                name="foto_principal"
                                accept="image/jpeg,image/png,image/webp"
                                required
                                onchange="previewImage(this)">
                            <small class="text-muted">JPG, PNG o WEBP. Máximo 5MB</small>
                            @error('foto_principal')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Nombre --}}
                        <div class="mb-3">
                            <label for="nombre" class="form-label">
                                Nombre de la mascota <span class="text-danger">*</span>
                            </label>
                            <input 
                                type="text" 
                                class="form-control @error('nombre') is-invalid @enderror" 
                                id="nombre" 
                                name="nombre" 
                                value="{{ old('nombre') }}"
                                required
                                placeholder="Ej: Max, Luna, Rocky">
                            @error('nombre')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Tipo --}}
                        <div class="mb-3">
                            <label for="especie" class="form-label">
                                Tipo de mascota <span class="text-danger">*</span>
                            </label>
                            <select 
                                class="form-control @error('especie') is-invalid @enderror" 
                                id="especie" 
                                name="especie"
                                required>
                                <option value="">Selecciona el tipo</option>
                                <option value="perro" {{ old('especie') == 'perro' ? 'selected' : '' }}>Perro</option>
                                <option value="gato" {{ old('especie') == 'gato' ? 'selected' : '' }}>Gato</option>
                                <option value="otro" {{ old('especie') == 'otro' ? 'selected' : '' }}>Otro</option>
                            </select>
                            @error('especie')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Raza --}}
                        <div class="mb-3">
                            <label for="raza" class="form-label">Raza</label>
                            <input 
                                type="text" 
                                class="form-control @error('raza') is-invalid @enderror" 
                                id="raza" 
                                name="raza" 
                                value="{{ old('raza') }}"
                                placeholder="Ej: Labrador, Siamés, Mestizo">
                            @error('raza')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Colores --}}
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="color_primario" class="form-label">
                                        Color primario <span class="text-danger">*</span>
                                    </label>
                                    <input 
                                        type="text" 
                                        class="form-control @error('color_primario') is-invalid @enderror" 
                                        id="color_primario" 
                                        name="color_primario" 
                                        value="{{ old('color_primario') }}"
                                        required
                                        placeholder="Ej: Negro, Café">
                                    @error('color_primario')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="color_secundario" class="form-label">Color secundario</label>
                                    <input 
                                        type="text" 
                                        class="form-control @error('color_secundario') is-invalid @enderror" 
                                        id="color_secundario" 
                                        name="color_secundario" 
                                        value="{{ old('color_secundario') }}"
                                        placeholder="Ej: Blanco, Dorado">
                                    @error('color_secundario')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Sexo y Tamaño --}}
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="sexo" class="form-label">
                                        Sexo <span class="text-danger">*</span>
                                    </label>
                                    <select 
                                        class="form-control @error('sexo') is-invalid @enderror" 
                                        id="sexo" 
                                        name="sexo"
                                        required>
                                        <option value="desconocido" {{ old('sexo', 'desconocido') == 'desconocido' ? 'selected' : '' }}>Desconocido</option>
                                        <option value="macho" {{ old('sexo') == 'macho' ? 'selected' : '' }}>Macho</option>
                                        <option value="hembra" {{ old('sexo') == 'hembra' ? 'selected' : '' }}>Hembra</option>
                                    </select>
                                    @error('sexo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="tamaño" class="form-label">Tamaño</label>
                                    <select 
                                        class="form-control @error('tamaño') is-invalid @enderror" 
                                        id="tamaño" 
                                        name="tamaño">
                                        <option value="">Sin especificar</option>
                                        <option value="pequeno" {{ old('tamaño') == 'pequeno' ? 'selected' : '' }}>Pequeño</option>
                                        <option value="mediano" {{ old('tamaño') == 'mediano' ? 'selected' : '' }}>Mediano</option>
                                        <option value="grande" {{ old('tamaño') == 'grande' ? 'selected' : '' }}>Grande</option>
                                    </select>
                                    @error('tamaño')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Edad aproximada --}}
                        <div class="mb-3">
                            <label for="edad" class="form-label">Edad aproximada</label>
                            <select 
                                class="form-control @error('edad') is-invalid @enderror" 
                                id="edad" 
                                name="edad">
                                <option value="">Sin especificar</option>
                                <option value="cachorro" {{ old('edad') == 'cachorro' ? 'selected' : '' }}>Cachorro (0-1 año)</option>
                                <option value="joven" {{ old('edad') == 'joven' ? 'selected' : '' }}>Joven (1-3 años)</option>
                                <option value="adulto" {{ old('edad') == 'adulto' ? 'selected' : '' }}>Adulto (3-7 años)</option>
                                <option value="senior" {{ old('edad') == 'senior' ? 'selected' : '' }}>Senior (7+ años)</option>
                            </select>
                            @error('edad')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Estado inicial: perdida con visible=false (privada hasta que se publique) --}}
                        <input type="hidden" name="estado" value="perdida">
                        <input type="hidden" name="visible" value="0">

                        {{-- Descripción breve --}}
                        <div class="mb-4">
                            <label for="descripcion" class="form-label">Descripción breve</label>
                            <textarea 
                                class="form-control @error('descripcion') is-invalid @enderror" 
                                id="descripcion" 
                                name="descripcion" 
                                rows="4"
                                maxlength="500"
                                placeholder="Describe brevemente a tu mascota (personalidad, señas particulares...)">{{ old('descripcion') }}</textarea>
                            <small class="text-muted">Máximo 500 caracteres</small>
                            @error('descripcion')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Botón de submit --}}
                        <button type="submit" class="auth-primary-btn w-100">
                            Registrar Mascota
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Scripts --}}
<script>
// Preview de imagen
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('fotoPreview').src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endsection
