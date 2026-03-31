<?php
namespace App\Http\Controllers;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Producto;
use App\Mail\StockBajoMail; // Para poder usar el "cartero" que creamos
use Illuminate\Support\Facades\Mail; // Para tener permiso de enviar correos
use App\Http\Requests\ProductoRequest; // 1. CAMBIO: Importar el nuevo Request
use Illuminate\Http\Request;
use App\Models\Categoria;
use App\Exports\ProductosExport; // La clase que creamos en el paso 5
use Maatwebsite\Excel\Facades\Excel; // El motor de Excel
use App\Models\User;
use App\Notifications\ProductoCreado;
use App\Notifications\StockBajoDB;
use App\Events\ProductoGuardado;
use App\Jobs\GenerarReporteCsv;
class ProductoController extends Controller
{
   // Así queda el uso en el controlador:

public function index(Request $request) 
{
    $search = $request->input('search');

    // Llamamos al scope "search" definido en el modelo
    $productos = Producto::search($search)->paginate(10);

    return view('productos.index', compact('productos', 'search'));
}
    public function create() {
        $categorias = Categoria::all(); // <--- Obtener las categorías
        return view('productos.create', compact('categorias'));
    }
   public function store(Request $request) {
    $request->validate([
        'nombre' => 'required|string|max:100',
        'precio' => 'required|numeric|min:0',
        'stock'  => 'required|integer|min:0', 
        'imagen' => 'nullable|image|mimes:jpg,png,webp|max:2048',
    ]);

    $data = $request->except('imagen');

    if ($request->hasFile('imagen')) {
        $data['imagen'] = $request->file('imagen')->store('productos', 'public');
    }

    $producto = Producto::create($data);

    event(new ProductoGuardado($producto, 'creado', auth()->user()));

    $admins = User::where('rol', 'admin')->get();
    
    foreach ($admins as $admin) {
        $admin->notify(new ProductoCreado($producto));
    }

    return redirect()->route('productos.index')
                     ->with('success', 'Producto creado y administradores notificados.');
}
    public function edit(Producto $producto) {
        return view('productos.edit', compact('producto'));
    }
    // No olvides importar la fachada Storage al principio del archivo si no está:
// use Illuminate\Support\Facades\Storage;

public function update(Request $request, Producto $producto) {
    $request->validate([
        'nombre'  => 'required|string|max:100',
        'precio'  => 'required|numeric|min:0',
        'stock'   => 'required|integer|min:0',
        'imagen'  => 'nullable|image|mimes:jpg,png,webp|max:2048',
    ]);

    $data = $request->except('imagen');

    if ($request->hasFile('imagen')) {
        if ($producto->imagen) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($producto->imagen);
        }
        $data['imagen'] = $request->file('imagen')->store('productos', 'public');
    }

    $producto->update($data);

    event(new ProductoGuardado($producto, 'actualizado', auth()->user()));

    if ($producto->fresh()->stock < 5) {
        Mail::to('231650281@alumno.uptex.edu.mx')->send(new StockBajoMail($producto));

        $admins = User::where('rol', 'admin')->get();
        foreach ($admins as $admin) {
            $admin->notify(new StockBajoDB($producto));
        }
    }

    return redirect()->route('productos.index')
                     ->with('success', 'Producto actualizado y alertas enviadas.');
}
   
    public function destroy(Producto $producto) {
        $producto->delete();
        return redirect()->route('productos.index')->with('success', 'Producto eliminado.');
    }
    public function exportPdf() {
    $productos = Producto::with('categoria')->orderBy('nombre')->get();

    $pdf = Pdf::loadView('reportes.productos-pdf', compact('productos'));

    $pdf->setPaper('letter', 'portrait');

    return $pdf->download('productos-' . now()->format('Ymd') . '.pdf');
}
public function exportExcel() 
{
    $nombreArchivo = 'reporte-productos-' . now()->format('Ymd') . '.xlsx';

    return Excel::download(new ProductosExport(), $nombreArchivo);
}
public function show(Producto $producto)
{
    return redirect()->route('productos.index');
}
public function exportarCsv(Request $request) 
{
    // Usamos el segundo parámetro de input() para asegurar que sea un string vacío si es null
    $filtro = $request->input('search', ''); 

    // Forzamos que sea string por si acaso
    $filtro = (string) $filtro;

    GenerarReporteCsv::dispatch(auth()->user(), $filtro)
        ->onQueue('reportes');

    return back()->with('success', 'El reporte se está generando...');
}
}
