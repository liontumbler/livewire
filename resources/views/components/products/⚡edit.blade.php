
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

            <flux:input
                name="nombre"
                :label="__('Nombre')"
                wire:model="nombre"
                type="text"
                required
                autofocus
            />

            @error('nombre')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        {{-- Descripción --}}
        <div class="mb-4">

            <flux:textarea
                wire:model="descripcion"
                label="Descripción"
                placeholder="Ingrese la descripción..."
                rows="4"
            />

            @error('descripcion')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        {{-- Precio --}}
        <div class="mb-4">
            <flux:input
                name="precio"
                :label="__('Precio')"
                wire:model="precio"
                type="number"
                step="0.01"
                required
                autofocus
            />

            @error('precio')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        {{-- Activo --}}
        <div class="mb-4">
            <flux:checkbox
                wire:model="activo"
                label="Activo"
            />

            @error('activo')
                <span class="text-red-500">{{ $message }}</span>
            @enderror
        </div>

        {{-- Botones --}}

        <flux:button
            type="submit"
            variant="primary"
            wire:loading.attr="disabled"
            wire:target="actualizar"
        >
            <span wire:loading.remove wire:target="actualizar">
                Actualizar
            </span>

            <span wire:loading wire:target="actualizar">
                Actualizando...
            </span>
        </flux:button>

        <flux:button
            href="{{ route('products.index') }}"
            wire:navigate
            variant="danger"
        >
            Cancelar
        </flux:button>

    </form>

</div>
