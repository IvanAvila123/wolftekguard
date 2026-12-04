<?php

use App\Models\User;
use App\Models\Venta;
use App\Models\VentaBot;
use App\Models\VentaDocumento;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;

beforeEach(function () {
    $this->vendedor = User::factory()->create();
    $this->otro = User::factory()->create();
});

test('each user only sees their own sales and clients', function () {
    $mia = Venta::factory()->for($this->vendedor)->create(['cuenta' => '507766765']);
    Venta::factory()->for($this->otro)->create(['cuenta' => '508899001']);

    $this->actingAs($this->vendedor)
        ->get(route('dashboard'))
        ->assertInertia(fn (Assert $page) => $page
            ->has('ventas', 1)
            ->where('ventas.0.id', $mia->id)
            ->has('clientes', 1)
            ->where('clientes.0.cuenta', '507766765'));
});

test('a user cannot open or change another user\'s sale', function (string $method, Closure $url) {
    Storage::fake(VentaDocumento::DISK);
    $ajena = Venta::factory()->for($this->otro)->status('Captura')->create();
    $documento = $ajena->documentos()->create(['tipo' => 'ine', 'nombre' => 'INE.pdf', 'path' => 'expedientes/x/INE.pdf']);

    $this->actingAs($this->vendedor)
        ->call($method, $url($ajena, $documento), ['status' => 'Terminado', 'texto' => 'Hola'])
        ->assertForbidden();

    expect($ajena->refresh()->status)->toBe('Captura');
})->with([
    'open it' => ['GET', fn (Venta $venta) => route('ventas.show', $venta)],
    'open its edit form' => ['GET', fn (Venta $venta) => route('ventas.edit', $venta)],
    'edit it' => ['PUT', fn (Venta $venta) => route('ventas.update', $venta)],
    'change its status' => ['PATCH', fn (Venta $venta) => route('ventas.status', $venta)],
    'add a note' => ['POST', fn (Venta $venta) => route('ventas.notas.store', $venta)],
    'archive it' => ['DELETE', fn (Venta $venta) => route('ventas.destroy', $venta)],
    'restore it' => ['POST', fn (Venta $venta) => route('ventas.restore', $venta)],
    'download a document' => ['GET', fn (Venta $venta, VentaDocumento $documento) => route('ventas.documentos.show', [$venta, $documento])],
]);

test('a dn in another user\'s open sale still blocks it without showing their client', function () {
    $ajena = Venta::factory()->for($this->otro)->status('Captura')->create(['razon' => 'TACOS EL GÜERO']);
    VentaBot::factory()->for($ajena)->withDns(['4771112222'])->create();

    $this->actingAs($this->vendedor)
        ->get(route('ventas.create'))
        ->assertInertia(fn (Assert $page) => $page
            ->where('dnsAbiertos', [['dn' => '4771112222', 'id' => null, 'cliente' => Venta::CLIENTE_DE_OTRO_USUARIO, 'status' => 'Captura', 'propia' => false]]));

    $mia = Venta::factory()->for($this->vendedor)->status('Cancelada')->create();
    VentaBot::factory()->for($mia)->withDns(['4771112222'])->create();

    $this->actingAs($this->vendedor)
        ->patch(route('ventas.status', $mia), ['status' => 'Captura'])
        ->assertSessionHasErrors(['status' => 'No se puede reabrir: el DN 4771112222 ya está en otra venta abierta: Venta de otro usuario (Captura).']);
});
