<x-app-layout>
    <x-slot name="header">
        ✏️ Editar Artesano
    </x-slot>

    <div style="max-width: 900px; margin: 0 auto; padding: 1rem;">
        <div style="background: white; border-radius: 16px; padding: 2rem; box-shadow: 0 10px 25px rgba(0,0,0,0.05); border: 1px solid #E2E8F0;">
            
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem;">
                <h2 style="font-size: 1.5rem; font-weight: 800; color: #1B2559; margin: 0;">
                    Editando a: {{ $artesano->nombres }} {{ $artesano->apellidos }}
                </h2>
                <a href="{{ route('artesanos.index') }}" style="color: #4F46E5; font-weight: 600; text-decoration: none; font-size: 0.9rem;">
                    &larr; Volver a la lista
                </a>
            </div>

            <form action="{{ route('artesanos.update', $artesano->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                    <!-- DNI -->
                    <div>
                        <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #4A5568; margin-bottom: 0.5rem;">DNI</label>
                        <input type="text" name="dni" value="{{ old('dni', $artesano->dni) }}" maxlength="8" required
                            style="width: 100%; padding: 0.75rem; border: 1px solid #CBD5E1; border-radius: 10px; font-size: 0.95rem; outline: none; transition: border 0.2s;"
                            onfocus="this.style.borderColor='#4F46E5'; this.style.boxShadow='0 0 0 3px rgba(79,70,229,0.1)';"
                            onblur="this.style.borderColor='#CBD5E1'; this.style.boxShadow='none';">
                        @error('dni') <span style="color: #EF4444; font-size: 0.75rem;">{{ $message }}</span> @enderror
                    </div>

                    <!-- Nombres -->
                    <div>
                        <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #4A5568; margin-bottom: 0.5rem;">Nombres</label>
                        <input type="text" name="nombres" value="{{ old('nombres', $artesano->nombres) }}" required
                            style="width: 100%; padding: 0.75rem; border: 1px solid #CBD5E1; border-radius: 10px; font-size: 0.95rem; outline: none; transition: border 0.2s;"
                            onfocus="this.style.borderColor='#4F46E5'; this.style.boxShadow='0 0 0 3px rgba(79,70,229,0.1)';"
                            onblur="this.style.borderColor='#CBD5E1'; this.style.boxShadow='none';">
                        @error('nombres') <span style="color: #EF4444; font-size: 0.75rem;">{{ $message }}</span> @enderror
                    </div>

                    <!-- Apellidos -->
                    <div>
                        <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #4A5568; margin-bottom: 0.5rem;">Apellidos</label>
                        <input type="text" name="apellidos" value="{{ old('apellidos', $artesano->apellidos) }}" required
                            style="width: 100%; padding: 0.75rem; border: 1px solid #CBD5E1; border-radius: 10px; font-size: 0.95rem; outline: none; transition: border 0.2s;"
                            onfocus="this.style.borderColor='#4F46E5'; this.style.boxShadow='0 0 0 3px rgba(79,70,229,0.1)';"
                            onblur="this.style.borderColor='#CBD5E1'; this.style.boxShadow='none';">
                        @error('apellidos') <span style="color: #EF4444; font-size: 0.75rem;">{{ $message }}</span> @enderror
                    </div>

                    <!-- Teléfono -->
                    <div>
                        <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #4A5568; margin-bottom: 0.5rem;">Teléfono</label>
                        <input type="text" name="telefono" value="{{ old('telefono', $artesano->telefono) }}"
                            style="width: 100%; padding: 0.75rem; border: 1px solid #CBD5E1; border-radius: 10px; font-size: 0.95rem; outline: none; transition: border 0.2s;"
                            onfocus="this.style.borderColor='#4F46E5'; this.style.boxShadow='0 0 0 3px rgba(79,70,229,0.1)';"
                            onblur="this.style.borderColor='#CBD5E1'; this.style.boxShadow='none';">
                        @error('telefono') <span style="color: #EF4444; font-size: 0.75rem;">{{ $message }}</span> @enderror
                    </div>

                    <!-- Dirección -->
                    <div style="grid-column: span 2;">
                        <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #4A5568; margin-bottom: 0.5rem;">Dirección</label>
                        <input type="text" name="direccion" value="{{ old('direccion', $artesano->direccion) }}"
                            style="width: 100%; padding: 0.75rem; border: 1px solid #CBD5E1; border-radius: 10px; font-size: 0.95rem; outline: none; transition: border 0.2s;"
                            onfocus="this.style.borderColor='#4F46E5'; this.style.boxShadow='0 0 0 3px rgba(79,70,229,0.1)';"
                            onblur="this.style.borderColor='#CBD5E1'; this.style.boxShadow='none';">
                        @error('direccion') <span style="color: #EF4444; font-size: 0.75rem;">{{ $message }}</span> @enderror
                    </div>

                    <!-- Especialidad -->
                    <div style="grid-column: span 2;">
                        <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #4A5568; margin-bottom: 0.5rem;">Especialidad</label>
                        <input type="text" name="especialidad" value="{{ old('especialidad', $artesano->especialidad) }}"
                            style="width: 100%; padding: 0.75rem; border: 1px solid #CBD5E1; border-radius: 10px; font-size: 0.95rem; outline: none; transition: border 0.2s;"
                            onfocus="this.style.borderColor='#4F46E5'; this.style.boxShadow='0 0 0 3px rgba(79,70,229,0.1)';"
                            onblur="this.style.borderColor='#CBD5E1'; this.style.boxShadow='none';">
                        @error('especialidad') <span style="color: #EF4444; font-size: 0.75rem;">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div style="margin-top: 2rem; display: flex; justify-content: flex-end; gap: 0.75rem;">
                    <a href="{{ route('artesanos.index') }}" style="padding: 0.7rem 1.5rem; background: #F1F5F9; color: #475569; font-weight: 600; border-radius: 10px; text-decoration: none; font-size: 0.9rem; transition: all 0.2s;">
                        Cancelar
                    </a>
                    <button type="submit" style="padding: 0.7rem 1.5rem; background: linear-gradient(135deg, #4F46E5, #7C3AED); color: white; font-weight: 600; border-radius: 10px; border: none; font-size: 0.9rem; cursor: pointer; box-shadow: 0 8px 20px rgba(79,70,229,0.3); transition: all 0.2s;">
                        Actualizar Artesano
                    </button>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>