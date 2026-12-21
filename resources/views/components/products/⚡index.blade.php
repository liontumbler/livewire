<?php

use Livewire\Component;
use App\Models\Product;

new class extends Component
{
    public function with(): array
    {
        return [
            'products' => Product::orderBy('id', 'desc')->paginate(10),
        ];
    }

    public function eliminar($id)
    {
        $product = Product::findOrFail($id);

        $product->delete();

        session()->flash('mensaje', 'Producto eliminado correctamente.');
    }
};

?>

<div class="p-6">

    <h1 class="text-2xl font-bold mb-4">
        Listado de productos
    </h1>

    @if (session()->has('mensaje'))
        <div class="bg-green-100 text-green-700 p-3 mb-4 rounded">
            {{ session('mensaje') }}
        </div>
    @endif

    <a href="{{ route('products.create') }}"
       wire:navigate
       class="bg-green-600 text-white px-4 py-2 rounded">
        Nuevo producto
    </a>

    <table class="w-full border-collapse border mt-5">
        <thead>
            <tr class="bg-dark-100">
                <th class="border p-2">ID</th>
                <th class="border p-2">Nombre</th>
                <th class="border p-2">Descripción</th>
                <th class="border p-2">Precio</th>
                <th class="border p-2">Activo</th>
                <th class="border p-2">Acciones</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($products as $product)
                <tr wire:key="{{ $product->id }}">
                    <td class="border p-2">{{ $product->id }}</td>
                    <td class="border p-2">{{ $product->nombre }}</td>
                    <td class="border p-2">{{ $product->descripcion }}</td>
                    <td class="border p-2">{{ $product->precio }}</td>
                    <td class="border p-2">
                        {{ $product->activo ? 'Sí' : 'No' }}
                    </td>

                    <td class="border p-2">
                        <a href="{{ route('products.edit', $product->id) }}"
                           wire:navigate
                           class="bg-blue-600 text-white px-3 py-1 rounded">
                            Editar
                        </a>

                        <button
                            type="button"
                            wire:click="eliminar({{ $product->id }})"
                            wire:confirm="¿Estás seguro de eliminar este producto?"
                            wire:loading.attr="disabled"
                            class="bg-red-600 text-white px-3 py-1 rounded">
                            Eliminar
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center p-4">
                        No hay productos registrados.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Paginación de 10 registros --}}
    <div class="mt-5">
        {{ $products->links() }}
    </div>

</div>