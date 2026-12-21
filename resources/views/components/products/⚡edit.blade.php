
<?php

use Livewire\Component;
use App\Models\Product;

new class extends Component
{
    public Product $product;

    public $nombre = '';
    public $descripcion = '';
    public $precio = '';
    public $activo = true;

    // Cargar producto
    public function mount(Product $product): void
    {
        $this->product = $product;

        $this->nombre = $product->nombre;
        $this->descripcion = $product->descripcion ?? '';
        $this->precio = $product->precio;
        $this->activo = (bool) $product->activo;
    }

    // Actualizar producto
    public function actualizar()
    {
        $datos = $this->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'precio' => 'required|numeric|min:0',
            'activo' => 'required|boolean',
        ]);

        $this->product->update($datos);

        session()->flash('mensaje', 'Producto actualizado correctamente.');

        return $this->redirectRoute(
            'products.index',
            navigate: true
        );
    }
};

?>

<div class="p-6">

    <h1 class="text-2xl font-bold mb-4">
        Editar producto
    </h1>

    <form wire:submit="actualizar">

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
            class="bg-blue-600 text-white px-4 py-2 rounded"
        >
            <span wire:loading.remove wire:target="actualizar">
                Actualizar
            </span>

            <span wire:loading wire:target="actualizar">
                Actualizando...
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
