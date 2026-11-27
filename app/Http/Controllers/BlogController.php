<?php
namespace App\Http\Controllers;

class BlogController extends Controller
{
    private function articulos(): array
    {
        return [
            1 => ['titulo'=>'Alimentación según su edad','categoria'=>'Nutrición felina','emoji'=>'🥣','resumen'=>'Cómo elegir alimentos para cada etapa de su vida.','contenido'=>['Elige un alimento completo indicado para la etapa de vida de tu gato. Revisa la etiqueta y sigue las porciones recomendadas, teniendo en cuenta su condición corporal.','Mantén agua fresca disponible. Si necesitas cambiar su alimentación, hazlo gradualmente y consulta al veterinario si tiene necesidades especiales.']],
            2 => ['titulo'=>'Cómo elegir la arena ideal','categoria'=>'Higiene en casa','emoji'=>'🐾','resumen'=>'Una zona de higiene cómoda para tu michi.','contenido'=>['Considera las preferencias de tu gato, el polvo, la facilidad de limpieza y el espacio donde colocas el arenero. La arena aglomerante facilita retirar las zonas usadas.','Retira los residuos con frecuencia y conserva el arenero en un lugar tranquilo. Si cambias el tipo de arena, observa cómo se adapta tu gato.']],
            3 => ['titulo'=>'Juegos para un gato activo','categoria'=>'Comportamiento','emoji'=>'🧶','resumen'=>'Ideas para enriquecer su rutina diaria.','contenido'=>['Reserva momentos de juego con juguetes que permitan perseguir y explorar. Alterna cañas, pelotas y túneles, y deja que el gato descanse cuando quiera.','Supervisa los juguetes con cuerdas o piezas pequeñas y guárdalos cuando no los uses. Los rascadores y escondites también pueden enriquecer su entorno.']],
            4 => ['titulo'=>'Prevención contra pulgas','categoria'=>'Salud y cuidado','emoji'=>'🩺','resumen'=>'Cuidados cotidianos y consulta profesional.','contenido'=>['Revisa el pelaje y las zonas donde descansa tu gato. Mantén limpios sus textiles y consulta a un veterinario sobre prevención antiparasitaria adecuada.','No uses tratamientos para perros en gatos sin indicación veterinaria. Si notas picazón persistente, heridas o cambios de comportamiento, busca atención profesional.']],
            5 => ['titulo'=>'Viajes tranquilos en transportador','categoria'=>'Paseos seguros','emoji'=>'🧳','resumen'=>'Ayuda a tu gato a familiarizarse con su transportador.','contenido'=>['Deja el transportador abierto en casa con una manta familiar. Permite que el gato lo explore voluntariamente y premia sus acercamientos tranquilos.','Durante el viaje mantenlo cerrado y asegurado, con ventilación. Consulta al veterinario si tu gato se estresa mucho al viajar.']],
        ];
    }
    public function index() { return view('blog.index', ['articulos'=>$this->articulos()]); }
    public function show(int $articulo) {
        $articulos = $this->articulos();
        abort_unless(isset($articulos[$articulo]), 404);
        return view('blog.show', ['articulo'=>$articulos[$articulo], 'articuloId'=>$articulo]);
    }
}
