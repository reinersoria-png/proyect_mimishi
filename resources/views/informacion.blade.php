@extends('layouts.app')
@section('title','Información de compra')
@section('content')
<h1>Información y ayuda</h1>
<section class="panel" id="preguntas-frecuentes"><h2>Preguntas frecuentes</h2><p>Consulta el catálogo, agrega productos al carrito y completa la dirección. Podrás elegir el horario disponible y el medio de pago.</p><a href="{{ route('productos.index') }}">Ir al catálogo</a></section>
<section class="panel" id="politica-envio"><h2>Envíos</h2><p>El costo y la fecha se muestran antes de pagar, según las zonas y los horarios habilitados. El seguimiento está disponible en Mis pedidos.</p></section>
<section class="panel" id="politica-devoluciones"><h2>Cancelaciones y devoluciones</h2><p>Desde el detalle del pedido se permite solicitar la cancelación antes del despacho. Si existe un pago, se registra una solicitud de reembolso. Para otras incidencias, consulta Atención de reclamos.</p></section>
<section class="panel" id="politica-privacidad"><h2>Datos de la cuenta</h2><p>La tienda guarda los datos de perfil, dirección y pedidos necesarios para su funcionamiento. No introduzcas datos bancarios reales en el entorno actual. La política legal de privacidad para producción está pendiente de aprobación.</p></section>
<section class="panel" id="terminos-condiciones"><h2>Condiciones de compra</h2><p>El importe y la disponibilidad se verifican al confirmar el pedido. Los pagos actuales se realizan en entorno de pruebas y los documentos son internos. Las condiciones legales comerciales definitivas están pendientes de aprobación.</p></section>
<section class="panel" id="terminos-promociones"><h2>Promociones</h2><p>Las ofertas vigentes se aplican según el precio publicado y su período de validez. No se ofrecen cuotas financiadas en el entorno actual.</p></section>
<a class="btn outline" href="{{ route('contacto') }}">Más ayuda</a>
@endsection
