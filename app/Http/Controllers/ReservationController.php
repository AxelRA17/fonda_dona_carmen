<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Table;
use App\Models\Product;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index()
    {
        $reservations = auth()->user()->reservations()
            ->with('table')
            ->orderByDesc('date')
            ->get();

        return view('reservaciones.index', compact('reservations'));
    }

    public function create()
    {
        $products = Product::where('is_available', true)->with('category')->get();
        return view('reservaciones.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date'     => ['required', 'date', 'after_or_equal:today'],
            'time'     => ['required'],
            'guests'   => ['required', 'integer', 'min:1', 'max:20'],
            'notes'    => ['nullable', 'string'],
            'products' => ['nullable', 'array'],
        ]);

        // Buscar mesa disponible con capacidad suficiente
        $table = Table::where('is_active', true)
            ->where('capacity', '>=', $request->guests)
            ->get()
            ->first(fn($t) => $t->isAvailable($request->date, $request->time));

        if (!$table) {
            return back()->withErrors(['table' => 'No hay mesas disponibles para esa fecha, hora y número de personas.'])->withInput();
        }

        $reservation = Reservation::create([
            'user_id'  => auth()->id(),
            'table_id' => $table->id,
            'date'     => $request->date,
            'time'     => $request->time,
            'guests'   => $request->guests,
            'notes'    => $request->notes,
        ]);

        // Guardar productos seleccionados
        if ($request->products) {
            foreach ($request->products as $productId => $quantity) {
                if ($quantity > 0) {
                    $product = Product::find($productId);
                    $reservation->items()->create([
                        'product_id' => $productId,
                        'quantity'   => $quantity,
                        'unit_price' => $product->price,
                    ]);
                }
            }
        }

        return redirect()->route('reservaciones.show', $reservation->id)
            ->with('success', '¡Reservación creada exitosamente!');
    }

    public function show($id)
    {
        $reservation = Reservation::with(['table', 'items.product'])
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        return view('reservaciones.show', compact('reservation'));
    }

    public function cancel($id)
    {
        $reservation = Reservation::where('user_id', auth()->id())->findOrFail($id);

        if ($reservation->status !== 'pendiente') {
            return redirect()->route('reservaciones.index')
                ->with('error', 'Solo puedes cancelar reservaciones en estado pendiente.');
        }

        $reservation->update(['status' => 'cancelada']);

        return redirect()->route('reservaciones.index')
            ->with('success', 'Reservación cancelada correctamente.');
    }
}