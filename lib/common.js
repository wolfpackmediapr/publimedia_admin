
function over(element,estilo){
	element.addClassName(estilo);
}
function out(element,estilo){
	element.removeClassName(estilo);
}

function confirmar(msg,url) {
 self.rValue = false;
 if (confirm(msg) == true) {
  window.location.href = url;
 }
}

function acentos(str){
 str=str.toUpperCase();
 str=str.replace(/Á/,"A");
 str=str.replace(/É/,"E");
 str=str.replace(/Í/,"I");
 str=str.replace(/Ó/,"O");
 str=str.replace(/Ú/,"U");
 return str
}

function jumpMenu(targ,selObj,restore){ 
  eval(targ+".location='"+selObj.options[selObj.selectedIndex].value+"'");
  if (restore) selObj.selectedIndex=0;
}

function jumpShopper(targ,selObj,restore){ 
  eval(targ+".location='shoppers.php?nombre="+selObj.options[selObj.selectedIndex].value+"'");
  if (restore) selObj.selectedIndex=0;
}

function muestra_pag(pag){
	switch (pag){
		case '1':
			$('pag2', 'pag3', 'pag4', 'pag5', 'pag6', 'pag7', 'pag8', 'pag9', 'pag10').invoke('hide');
			break
		case '2':
			$('pag3', 'pag4', 'pag5', 'pag6', 'pag7', 'pag8', 'pag9', 'pag10').invoke('hide');
			$('pag2').show();
			break
		case '3':
			$('pag4', 'pag5', 'pag6', 'pag7', 'pag8', 'pag9', 'pag10').invoke('hide');
			$('pag2', 'pag3').invoke('show');
			break
		case '4':
			$('pag5', 'pag6', 'pag7', 'pag8', 'pag9', 'pag10').invoke('hide');
			$('pag2', 'pag3', 'pag4').invoke('show');
			break
		case '5':
			$('pag6', 'pag7', 'pag8', 'pag9', 'pag10').invoke('hide');
			$('pag2', 'pag3', 'pag4', 'pag5').invoke('show');
			break
		case '6':
			$('pag7', 'pag8', 'pag9', 'pag10').invoke('hide');
			$('pag2', 'pag3', 'pag4', 'pag5', 'pag6').invoke('show');
			break
		case '7':
			$('pag8', 'pag9', 'pag10').invoke('hide');
			$('pag2', 'pag3', 'pag4', 'pag5', 'pag6', 'pag7').invoke('show');
			break
		case '8':
			$('pag9', 'pag10').invoke('hide');
			$('pag2', 'pag3', 'pag4', 'pag5', 'pag6', 'pag7', 'pag8').invoke('show');
			break
		case '9':
			$('pag10').hide();
			$('pag2', 'pag3', 'pag4', 'pag5', 'pag6', 'pag7', 'pag8', 'pag9').invoke('show');
			break
		case '10':
			$('pag2', 'pag3', 'pag4', 'pag5', 'pag6', 'pag7', 'pag8', 'pag9', 'pag10').invoke('show');
			break
	}
}

