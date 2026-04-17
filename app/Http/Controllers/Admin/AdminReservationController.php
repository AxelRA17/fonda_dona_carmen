<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;

class AdminReservationController extends Controller
{
    public function index(Request $request)
    {
        $today = today()->toDateString();

        $query = Reservation::with(['user', 'table'])->orderByDesc('date')->orderByDesc('time');

        // Filtro por estado
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filtro por fecha
        if ($request->filled('fecha')) {
            $query->where('date', $request->fecha);
        }

        // Filtro por búsqueda (nombre o email del cliente)
        if ($request->filled('q')) {
            $q = $request->q;
            $query->whereHas('user', fn($u) => $u->where('name', 'like', "%$q%")->orWhere('email', 'like', "%$q%"));
        }

        $reservations = $query->paginate(15)->withQueryString();

        // Totales globales (sin filtros) para las tarjetas del dashboard
        $allToday = Reservation::where('date', $today)->get();
        $stats = [
            'total'           => Reservation::count(),
            'pendientes'      => Reservation::where('status', 'pendiente')->count(),
            'confirmadas'     => Reservation::where('status', 'confirmada')->count(),
            'hoy_total'       => $allToday->count(),
            'hoy_pendientes'  => $allToday->where('status', 'pendiente')->count(),
            'hoy_confirmadas' => $allToday->where('status', 'confirmada')->count(),
        ];

        return view('admin.reservaciones.index', compact('reservations', 'stats', 'today'));
    }

    public function updateStatus($id, Request $request)
    {
        $request->validate(['status' => ['required', 'in:pendiente,confirmada,cancelada']]);

        $reservation = Reservation::findOrFail($id);
        $reservation->update(['status' => $request->status]);

        return back()->with('success', 'Estado de la reservación actualizado.');
    }
}