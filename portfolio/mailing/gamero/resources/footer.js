$('.menuIndv').mouseenter(function(event){$(this).find('.selector').css('opacity', '1');}); 
$('.menuIndv').mouseleave(function(event){$(this).find('.selector').css('opacity', '0.5');});

Array.prototype.removeItem = function(a) {
    for (var i = 0; i < this.length; i++) {
        if (this[i] == a) {
            for (var i2 = i; i2 < this.length - 1; i2++) { this[i2] = this[i2 + 1]; }
            this.length = this.length - 1;
            return;
        }
    }
};

var menuVal = "ON";

$('.menu').click(function(event){
	if(menuVal == "ON"){
		menuVal = "ESPERA";
		$('.miMenu').animate({'left': '0px'}, 300,function(){menuVal = "OFF"; });
    $('.fondo').fadeIn();
	}else if(menuVal == "OFF"){
		menuVal = "ESPERA";
		$('.miMenu').animate({'left': '-231px'}, 300,function(){menuVal = "ON";});
    $('.fondo').fadeOut();
	}
});

$('html').click(function(){if(menuVal == "OFF"){menuVal = "ESPERA";$('.fondo').fadeOut(); $('.miMenu').animate({'left': '-231px'}, 500,function(){menuVal = "ON";});}});

$('.selector').click(function(){      
	var elect = $(this).attr('name');

	var pag = (elect == "carritoCompra") ? 'entrega.php' : 
            (elect == "buscador") ? 'buscador.php' : 
            (elect == "compra") ? 'compra.php' : 
            (elect == "venta") ? 'venta.php' : 
            (elect == "intercambio") ? 'intercambio.php' : 
            (elect == "digitales") ? 'digitales.php' : 
            (elect == "compras") ? 'misCompras.php' : 
            (elect == "cuenta") ? 'cuenta.php' : 'cerrarSesion.php';
  
  location.href=pag;
  //compra venta
	//if(pag == 'cerrarSesion' ){ cerrarSesion() }else{ location.href=pag; }
});


//MIALERT

function miAlert( texto , estado = true , multiple = false , onclick = false ){

  var tim = 400;var fn = '.fondoNotif'; var f2 = '.fondo2';

  if( onclick ){ $('p#aceptar').attr( 'onclick', onclick ) }else{ $('p#aceptar').removeAttr('onclick') };

  if( estado ){
    $(fn+','+f2).fadeIn('fast', function(){
    $(fn).animate({'opacity': '0.8'},tim);
    $(f2).animate({'opacity': '1'},tim);
    $('.aviso').animate({'opacity':'1','margin-right': '0px','margin-left': '0px'},tim);
    });
    $('.texto').html(texto);

  }else{

    $('.aviso').animate({'opacity':'0','margin-right': '0px','margin-left': '-500px'},tim);
    $(fn).animate({'opacity': '0'},tim);
    $(f2).animate({'opacity': '0'},tim,function(){$('.aviso').css({'margin-right': '-1000px','opacity': '0'});
    $(fn+','+f2).fadeOut()});
  }

  if( multiple ){ $('.multipleOpcion').css('display', 'block'); }else{ $('.multipleOpcion').css('display', 'none'); }

}

function miAlertPregunta( texto , estado = true , multiple = false ){

  var tim = 400;var fn = '.fondoNotif'; var f2 = '.fondo2';

  if( estado ){
    $(fn+','+f2).fadeIn('fast', function(){
    $(fn).animate({'opacity': '0.8'},tim);
    $(f2).animate({'opacity': '1'},tim);
    $('.aviso').animate({'opacity':'1','margin-right': '0px','margin-left': '0px'},tim);
    });
    $('.texto').text(texto);

  }else{

    $('.aviso').animate({'opacity':'0','margin-right': '0px','margin-left': '-500px'},tim);
    $(fn).animate({'opacity': '0'},tim);
    $(f2).animate({'opacity': '0'},tim,function(){$('.aviso').css({'margin-right': '-1000px','opacity': '0'});
    $(fn+','+f2).fadeOut()});
  }

  if( multiple ){ $('.multipleOpcion').css('display', 'block'); }else{ $('.multipleOpcion').css('display', 'none'); }

}


$('.fondoNotif,.fondo2').fadeOut();
$('.aviso').css({'margin-right': '-500px','opacity': '0'});

/*$('.acept,.cancel').click(function(){
   miAlert("",false);
});*/

$('html').on('click', '.acept , .cancel', function(event){
  
  let gashapon = $('p#aceptar').attr('onclick');
  console.log( gashapon );
  if( gashapon !== '' ){ eval(gashapon); }
  miAlert("",false);

});



$('.fondoNotif').click(function() {
	miAlert("",false);
});


function recuperaConsola(va) {

    var db = (va == 'NS') ? 'nintendoswitch' : (va == 'XBO') ? 'xboxone' : 'playstation4';
    var titulo = (va == 'NS') ? 'Nintendo Switch' : (va == 'XBO') ? 'XBOX One' : 'Play Station 4';
    var formato = (va == 'NS') ? '.jpg' : '.png' ;
    var respuesta = { db , titulo , formato };
    return respuesta;
    
}


class Usr{

  constructor( id ){

    this.id = id;

  }

  nom( nombre , valor ){

      $.post('actualiza.php', { nombre , valor , id : this.id }, function(data) {
        console.log( data );
      });
  }

}


if( usuario == '1'){

  $('.perfil').html(`
    <a href="login.php">
      <table border="0" style="margin-right:10px;cursor:pointer;text-align:center;"><tbody>
        <tr>
          <td> <img width="50" src="resources/i_crearCuenta.svg" style="width: 45px;"> </td>
          <td class="menuEscritorio"><div style="color:white;">Acceder / Registrarse</div></td>
        </tr>
        <tr class="menuMobil">
          <td><div style="color:white;font-size:10px;">Acceso / Registro </div></td>
        </tr>
      </tbody></table>
    </a>`);

}

$('.perfil').animate({opacity: 1}, 500);


$('.miAvatar').attr('onclick', 'miAvatar()');

function miAvatar( estatus = true ){

  if( estatus ){

    $('.miCuenta').prepend(`<div class="miListado" style="position: absolute;background-color: rgb(107, 22, 24);border-radius: 0px 0px 8px 8px;padding: 5px;z-index: 9;margin: 149px 12px 0px 12px;display:none;">${ listaImagenes(10) }</div>`); $('.miListado').fadeIn( '500' , function(){ $('.miAvatar').attr('onclick', 'miAvatar(false)'); } );

  }else{

    $('.miListado').fadeOut( '500' , function(){ $('.miListado').remove(); $('.miAvatar').attr('onclick', 'miAvatar()'); });

  }

}


$('html').on('click', '.miSeleccion', function(event){

  let seleccionado = $(this).attr('name');
  let url = $(this).attr('src');
  $('.miAvatar, .miniAvatar').attr('src', url);
  cambiaAvatarDB( seleccionado );
  miAvatar( false );

});

function listaImagenes( totales ){ let paquete = ''; for (var i = 2; i < totales ; i++){ paquete += `<img class="miSeleccion" name="${ i }" src="resources/avatars/${ i }.png" style="border-radius: 6px;cursor:pointer;margin:5px;">` } return paquete; }


function cambiaAvatarDB( avatar ){

  fetch("webServices/index.php/Usuarios/cambiaAvatar", {
                method: "POST",
                headers: { "X-API-KEY": "57530624", "Content-Type": "application/json" },
                body: JSON.stringify( { avatar , usuario } )
                })
            .then( resp => { return resp.json() })
            .then( inf => {

                  console.log( inf );

            })
            .catch( console.log );

}
























