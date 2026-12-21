
<?php

use Livewire\Component;
use App\Models\Product;

new class extends Component
{
    public $nombre = '';
    public $descripcion = '';
    public $precio = '';
    public $activo = true;

    public function guardar()
    {
        $datos = $this->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
            'activo' => 'required|boolean',
        ]);

        Product::create($datos);

        session()->flash('mensaje', 'Producto creado correctamente.');

        return $this->redirectRoute(
            'products.index',
            navigate: true
        );
    }
};

?>

<div class="p-6">

    <h1 class="text-2xl font-bold mb-4">
        Crear producto
    </h1>

    <form wire:submit="guardar">

        {{-- Nombre --}}
        <div class="mb-4">
            <label>Nombre</label>

            <input
                type="text"
                wire:model="nombre"
                class="border p-2 w-full"
            >

            @error('nombre')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        {{-- Descripción --}}
        <div class="mb-4">
            <label>Descripción</label>

            <textarea
                wire:model="descripcion"
                class="border p-2 w-full"
            ></textarea>

            @error('descripcion')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        {{-- Precio --}}
        <div class="mb-4">
            <label>Precio</label>

            <input
                type="number"
                step="0.01"
                wire:model="precio"
                class="border p-2 w-full"
            >

            @error('precio')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        {{-- Activo --}}
        <div class="mb-4">
            <label>
                <input
                    type="checkbox"
                    wire:model="activo"
                >
                Activo
            </label>

            @error('activo')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        {{-- Botones --}}
        <button
            type="submit"
            wire:loading.attr="disabled"
            class="bg-green-600 text-white px-4 py-2 rounded"
        >
            <span wire:loading.remove wire:target="guardar">
                Guardar
            </span>

            <span wire:loading wire:target="guardar">
                Guardando...
            </span>
        </button>

        <a
            href="{{ route('products.index') }}"
            wire:navigate
            class="bg-gray-500 text-white px-4 py-2 rounded"
        >
            Cancelar
        </a>

    </form>

</div>
