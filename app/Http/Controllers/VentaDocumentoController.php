<?php

namespace App\Http\Controllers;

use App\Http\Requests\VentaDocumentoRequest;
use App\Models\Venta;
use App\Models\VentaDocumento;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class VentaDocumentoController extends Controller
{
    /**
     * Upload one required document, or several "otros" attachments, to a sale's expediente.
     */
    public function store(VentaDocumentoRequest $request, Venta $venta): RedirectResponse
    {
        $tipo = $request->validated('tipo');
        $archivos = $request->file('archivos');

        foreach ($archivos as $archivo) {
            $venta->adjuntar($archivo, $tipo, $request->user());
        }

        $label = Venta::DOCUMENTOS[$tipo] ?? (count($archivos) === 1 ? $archivos[0]->getClientOriginalName() : count($archivos).' archivos adicionales');
        $venta->registrar('Se subió '.$label, $request->user());

        return back();
    }

    /**
     * Show an expediente file inline, or save it to the device with ?descargar=1.
     */
    public function show(Request $request, Venta $venta, VentaDocumento $documento): StreamedResponse
    {
        $disk = Storage::disk(VentaDocumento::DISK);

        abort_unless($documento->path && $disk->exists($documento->path), 404);

        if ($request->boolean('descargar')) {
            return $disk->download($documento->path, $documento->nombre);
        }

        return $disk->response($documento->path, $documento->nombre);
    }

    /**
     * Remove a file from the expediente.
     */
    public function destroy(Request $request, Venta $venta, VentaDocumento $documento): RedirectResponse
    {
        $documento->delete();
        $venta->registrar('Se quitó '.$documento->etiqueta(), $request->user());

        return back();
    }
}
